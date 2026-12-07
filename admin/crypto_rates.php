<?php
require_once '../config.php';

if (!isAdminLoggedIn()) { redirect('login.php'); }

$alert = '';

// إضافة/تعديل سعر عملة مشفرة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $symbol = strtoupper(clean($_POST['symbol'] ?? ''));
    $name_ar = clean($_POST['name_ar'] ?? '');
    $buy_rate_sdg = floatval($_POST['buy_rate_sdg'] ?? 0);
    $sell_rate_sdg = floatval($_POST['sell_rate_sdg'] ?? 0);
    $change_24h = floatval($_POST['change_24h'] ?? 0);
    $icon = clean($_POST['icon'] ?? 'fa-coins');
    $status = clean($_POST['status'] ?? 'active');
    
    if ($_POST['action'] === 'add') {
        try {
            $stmt = $pdo->prepare("INSERT INTO crypto_rates (symbol, name_ar, buy_rate_sdg, sell_rate_sdg, change_24h, icon, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$symbol, $name_ar, $buy_rate_sdg, $sell_rate_sdg, $change_24h, $icon, $status]);
            $alert = showAlert('تم إضافة العملة المشفرة بنجاح', 'success');
        } catch (PDOException $e) {
            $alert = showAlert('حدث خطأ أثناء الإضافة: ' . $e->getMessage(), 'error');
        }
    } elseif ($_POST['action'] === 'edit' && isset($_POST['id'])) {
        try {
            $stmt = $pdo->prepare("UPDATE crypto_rates SET symbol=?, name_ar=?, buy_rate_sdg=?, sell_rate_sdg=?, change_24h=?, icon=?, status=? WHERE id=?");
            $stmt->execute([$symbol, $name_ar, $buy_rate_sdg, $sell_rate_sdg, $change_24h, $icon, $status, $_POST['id']]);
            $alert = showAlert('تم تحديث سعر العملة بنجاح', 'success');
        } catch (PDOException $e) {
            $alert = showAlert('حدث خطأ أثناء التحديث', 'error');
        }
    }
}

// حذف عملة
if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM crypto_rates WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        redirect('crypto_rates.php');
    } catch (PDOException $e) {}
}

// جلب العملات
$cryptoRates = [];
try {
    $stmt = $pdo->query("SELECT * FROM crypto_rates ORDER BY id ASC");
    $cryptoRates = $stmt->fetchAll();
} catch (PDOException $e) {}

// تحديد عملة للتعديل
$editRate = null;
if (isset($_GET['edit'])) {
    foreach ($cryptoRates as $r) {
        if ($r['id'] == $_GET['edit']) { $editRate = $r; break; }
    }
}
$pageTitle = 'إدارة أسعار العملات المشفرة';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>
            <div class="max-w-7xl mx-auto">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-primary">إدارة أسعار العملات المشفرة مقابل الجنيه السوداني (SDG)</h2>
                    <button onclick="document.getElementById('rateForm').classList.toggle('hidden');" class="bg-primary hover:bg-secondary text-white px-4 py-2 rounded-lg font-bold transition flex items-center gap-2">
                        <i class="fas fa-plus"></i> إضافة عملة جديدة
                    </button>
                </div>

                <?php echo $alert; ?>

                <!-- نموذج الإضافة / التعديل -->
                <div id="rateForm" class="<?php echo $editRate ? '' : 'hidden'; ?> bg-white p-6 rounded-xl shadow-sm mb-8 border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800 mb-4"><?php echo $editRate ? 'تعديل سعر عملة' : 'إضافة عملة مشفرة جديدة'; ?></h3>
                    <form method="POST" action="crypto_rates.php" class="space-y-4">
                        <input type="hidden" name="action" value="<?php echo $editRate ? 'edit' : 'add'; ?>">
                        <?php if ($editRate): ?>
                        <input type="hidden" name="id" value="<?php echo $editRate['id']; ?>">
                        <?php endif; ?>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">رمز العملة (مثال: USDT, BTC)</label>
                                <input type="text" name="symbol" value="<?php echo clean($editRate['symbol'] ?? ''); ?>" required placeholder="USDT" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none uppercase">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">الاسم بالعربي</label>
                                <input type="text" name="name_ar" value="<?php echo clean($editRate['name_ar'] ?? ''); ?>" required placeholder="تيذر (Tether USDT)" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">أيقونة FontAwesome</label>
                                <input type="text" name="icon" value="<?php echo clean($editRate['icon'] ?? 'fa-coins'); ?>" placeholder="fa-dollar-sign" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none" dir="ltr">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">سعر الشراء من العميل (ج.س / SDG)</label>
                                <input type="number" step="0.01" name="buy_rate_sdg" value="<?php echo $editRate['buy_rate_sdg'] ?? ''; ?>" required placeholder="2720.00" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">سعر البيع للعميل (ج.س / SDG)</label>
                                <input type="number" step="0.01" name="sell_rate_sdg" value="<?php echo $editRate['sell_rate_sdg'] ?? ''; ?>" required placeholder="2760.00" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">تغير 24 ساعة (%)</label>
                                <input type="number" step="0.01" name="change_24h" value="<?php echo $editRate['change_24h'] ?? '0.00'; ?>" placeholder="0.45" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">حالة العرض في الموقع</label>
                            <select name="status" class="w-full md:w-1/3 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                                <option value="active" <?php echo ($editRate['status'] ?? '') === 'active' ? 'selected' : ''; ?>>نشط (يعرض في الرئيسية)</option>
                                <option value="hidden" <?php echo ($editRate['status'] ?? '') === 'hidden' ? 'selected' : ''; ?>>مخفي</option>
                            </select>
                        </div>

                        <div class="flex gap-2 justify-end pt-4">
                            <?php if ($editRate): ?>
                            <a href="crypto_rates.php" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-bold hover:bg-gray-300 transition">إلغاء</a>
                            <?php endif; ?>
                            <button type="submit" class="bg-secondary text-white px-6 py-2 rounded-lg font-bold hover:bg-primary transition">حفظ العملة والأسعار</button>
                        </div>
                    </form>
                </div>

                <!-- جدول عرض العملات والأسعار -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <table class="w-full text-right border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 text-sm">
                                <th class="p-4">العملة</th>
                                <th class="p-4">سعر الشراء من العميل</th>
                                <th class="p-4">سعر البيع للعميل</th>
                                <th class="p-4">تغير 24 ساعة</th>
                                <th class="p-4">الحالة</th>
                                <th class="p-4">آخر تحديث</th>
                                <th class="p-4 text-center">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php foreach ($cryptoRates as $rate): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-bold text-gray-800 flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-blue-50 text-secondary flex items-center justify-center">
                                        <i class="fas <?php echo clean($rate['icon']); ?>"></i>
                                    </div>
                                    <div>
                                        <div><?php echo clean($rate['name_ar']); ?></div>
                                        <span class="text-xs text-gray-400 font-mono"><?php echo clean($rate['symbol']); ?></span>
                                    </div>
                                </td>
                                <td class="p-4 font-bold text-emerald-600"><?php echo number_format($rate['buy_rate_sdg'], 2); ?> ج.س</td>
                                <td class="p-4 font-bold text-blue-600"><?php echo number_format($rate['sell_rate_sdg'], 2); ?> ج.س</td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold <?php echo $rate['change_24h'] >= 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700'; ?>">
                                        <?php echo $rate['change_24h'] >= 0 ? '+' : ''; ?><?php echo $rate['change_24h']; ?>%
                                    </span>
                                </td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold <?php echo $rate['status'] === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'; ?>">
                                        <?php echo $rate['status'] === 'active' ? 'نشط' : 'مخفي'; ?>
                                    </span>
                                </td>
                                <td class="p-4 text-xs text-gray-500"><?php echo date('Y-m-d H:i', strtotime($rate['updated_at'])); ?></td>
                                <td class="p-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="crypto_rates.php?edit=<?php echo $rate['id']; ?>" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition"><i class="fas fa-edit"></i></a>
                                        <a href="crypto_rates.php?delete=<?php echo $rate['id']; ?>" onclick="return confirm('هل أنت تأكد من حذف هذه العملة؟')" class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition"><i class="fas fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($cryptoRates)): ?>
                            <tr>
                                <td colspan="7" class="p-8 text-center text-gray-400">لا توجد عملات مشفرة مضافة حالياً.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
<?php require_once 'includes/footer.php'; ?>
