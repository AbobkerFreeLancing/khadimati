<?php
require_once '../config.php';

checkRole(['super_admin', 'admin', 'financial']);

$alert = '';

// إضافة/تعديل وسيلة دفع
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $name = clean($_POST['name'] ?? '');
    $account_number = clean($_POST['account_number'] ?? '');
    $account_name = clean($_POST['account_name'] ?? '');
    $instructions = clean($_POST['instructions'] ?? '');
    $status = clean($_POST['status'] ?? 'active');
    
    if ($_POST['action'] === 'add') {
        try {
            $stmt = $pdo->prepare("INSERT INTO payment_methods (name, account_number, account_name, instructions, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $account_number, $account_name, $instructions, $status]);
            $alert = showAlert('تم إضافة وسيلة/حساب الدفع بنجاح', 'success');
        } catch (PDOException $e) {
            $alert = showAlert('حدث خطأ أثناء الإضافة', 'error');
        }
    } elseif ($_POST['action'] === 'edit' && isset($_POST['id'])) {
        try {
            $stmt = $pdo->prepare("UPDATE payment_methods SET name=?, account_number=?, account_name=?, instructions=?, status=? WHERE id=?");
            $stmt->execute([$name, $account_number, $account_name, $instructions, $status, $_POST['id']]);
            $alert = showAlert('تم تحديث وسيلة الدفع بنجاح', 'success');
        } catch (PDOException $e) {
            $alert = showAlert('حدث خطأ أثناء التحديث', 'error');
        }
    }
}

// حذف وسيلة دفع
if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM payment_methods WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        redirect('payment_methods.php');
    } catch (PDOException $e) {}
}

// جلب وسائل الدفع
$methods = [];
try {
    $stmt = $pdo->query("SELECT * FROM payment_methods ORDER BY id ASC");
    $methods = $stmt->fetchAll();
} catch (PDOException $e) {}

// تحديد عنصر للتعديل
$editMethod = null;
if (isset($_GET['edit'])) {
    foreach ($methods as $m) {
        if ($m['id'] == $_GET['edit']) { $editMethod = $m; break; }
    }
}
$pageTitle = 'إدارة حسابات ووسائل الدفع';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>
            <div class="max-w-7xl mx-auto">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-primary">إدارة حسابات ووسائل الدفع</h2>
                    <button onclick="document.getElementById('pmForm').classList.toggle('hidden');" class="bg-primary hover:bg-secondary text-white px-4 py-2 rounded-lg font-bold transition flex items-center gap-2">
                        <i class="fas fa-plus"></i> إضافة حساب دفع جديد
                    </button>
                </div>

                <?php echo $alert; ?>

                <div id="pmForm" class="<?php echo $editMethod ? '' : 'hidden'; ?> bg-white p-6 rounded-xl shadow-sm mb-8 border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800 mb-4"><?php echo $editMethod ? 'تعديل حساب دفع' : 'إضافة حساب/وسيلة دفع جديدة'; ?></h3>
                    <form method="POST" action="payment_methods.php" class="space-y-4">
                        <input type="hidden" name="action" value="<?php echo $editMethod ? 'edit' : 'add'; ?>">
                        <?php if ($editMethod): ?>
                        <input type="hidden" name="id" value="<?php echo $editMethod['id']; ?>">
                        <?php endif; ?>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">اسم وسيلة الدفع (مثال: بنكك - بنك الخرطوم)</label>
                                <input type="text" name="name" value="<?php echo clean($editMethod['name'] ?? ''); ?>" required placeholder="بنكك (بنك الخرطوم)" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">رقم الحساب / المحفظة</label>
                                <input type="text" name="account_number" value="<?php echo clean($editMethod['account_number'] ?? ''); ?>" required placeholder="2548963" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none" dir="ltr">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">اسم صاحب الحساب</label>
                                <input type="text" name="account_name" value="<?php echo clean($editMethod['account_name'] ?? ''); ?>" placeholder="خدماتي للحلول الذكية" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">تعليمات التحويل للعميل</label>
                            <textarea name="instructions" rows="2" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none resize-none" placeholder="يرجى تحويل المبلغ ثم حفظ وإرفاق رقم العملية وإشعار الدفع..."><?php echo clean($editMethod['instructions'] ?? ''); ?></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">الحالة</label>
                            <select name="status" class="w-full md:w-1/3 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                                <option value="active" <?php echo ($editMethod['status'] ?? '') === 'active' ? 'selected' : ''; ?>>مفعلة (تظهر في خيارات الدفع)</option>
                                <option value="hidden" <?php echo ($editMethod['status'] ?? '') === 'hidden' ? 'selected' : ''; ?>>مخفية</option>
                            </select>
                        </div>

                        <div class="flex gap-2 justify-end pt-2">
                            <?php if ($editMethod): ?>
                            <a href="payment_methods.php" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-bold">إلغاء</a>
                            <?php endif; ?>
                            <button type="submit" class="bg-secondary text-white px-6 py-2 rounded-lg font-bold">حفظ الحساب</button>
                        </div>
                    </form>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <table class="w-full text-right border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 text-sm">
                                <th class="p-4">اسم وسيلة الدفع</th>
                                <th class="p-4">رقم الحساب / المحفظة</th>
                                <th class="p-4">اسم صاحب الحساب</th>
                                <th class="p-4">الحالة</th>
                                <th class="p-4 text-center">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php foreach ($methods as $m): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-bold text-gray-800"><?php echo clean($m['name']); ?></td>
                                <td class="p-4 font-mono font-bold text-primary" dir="ltr"><?php echo clean($m['account_number']); ?></td>
                                <td class="p-4 text-gray-700"><?php echo clean($m['account_name']); ?></td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold <?php echo $m['status'] === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600'; ?>">
                                        <?php echo $m['status'] === 'active' ? 'مفعلة' : 'مخفية'; ?>
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="payment_methods.php?edit=<?php echo $m['id']; ?>" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-edit"></i></a>
                                        <a href="payment_methods.php?delete=<?php echo $m['id']; ?>" onclick="return confirm('هل أنت تأكد من الحذف؟')" class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg"><i class="fas fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($methods)): ?>
                            <tr><td colspan="5" class="p-8 text-center text-gray-400">لا توجد وسائل دفع مضافة.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
<?php require_once 'includes/footer.php'; ?>
