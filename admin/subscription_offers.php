<?php
require_once '../config.php';

checkRole(['super_admin', 'admin', 'executor']);

$alert = '';

// إضافة/تعديل عرض للمنتج
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $subscription_id = intval($_POST['subscription_id'] ?? 0);
    $title = clean($_POST['title'] ?? '');
    $price_sdg = floatval($_POST['price_sdg'] ?? 0);
    $price_usd = $_POST['price_usd'] !== '' ? floatval($_POST['price_usd']) : null;
    $duration = clean($_POST['duration'] ?? 'شهري');
    $badge = clean($_POST['badge'] ?? '');
    $features = clean($_POST['features'] ?? '');
    $status = clean($_POST['status'] ?? 'active');
    
    $show_usd_price = clean($_POST['show_usd_price'] ?? 'yes');
    $tax_percent = floatval($_POST['tax_percent'] ?? 0);
    
    if ($_POST['action'] === 'add') {
        try {
            $stmt = $pdo->prepare("INSERT INTO subscription_offers (subscription_id, title, price_sdg, price_usd, duration, badge, features, status, show_usd_price, tax_percent) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$subscription_id, $title, $price_sdg, $price_usd, $duration, $badge, $features, $status, $show_usd_price, $tax_percent]);
            $alert = showAlert('تم إضافة العرض للمنتج بنجاح', 'success');
        } catch (PDOException $e) {
            $alert = showAlert('حدث خطأ أثناء الإضافة: ' . $e->getMessage(), 'error');
        }
    } elseif ($_POST['action'] === 'edit' && isset($_POST['id'])) {
        try {
            $stmt = $pdo->prepare("UPDATE subscription_offers SET subscription_id=?, title=?, price_sdg=?, price_usd=?, duration=?, badge=?, features=?, status=?, show_usd_price=?, tax_percent=? WHERE id=?");
            $stmt->execute([$subscription_id, $title, $price_sdg, $price_usd, $duration, $badge, $features, $status, $show_usd_price, $tax_percent, $_POST['id']]);
            $alert = showAlert('تم تحديث العرض بنجاح', 'success');
        } catch (PDOException $e) {
            $alert = showAlert('حدث خطأ أثناء التحديث', 'error');
        }
    }
}

// حذف عرض
if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM subscription_offers WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        redirect('subscription_offers.php');
    } catch (PDOException $e) {}
}

// جلب المنتجات والعروض
$subscriptions = [];
$offers = [];
try {
    $stmt = $pdo->query("SELECT * FROM subscriptions WHERE status = 'active' ORDER BY id DESC");
    $subscriptions = $stmt->fetchAll();

    $stmt = $pdo->query("SELECT o.*, s.title as subscription_title FROM subscription_offers o JOIN subscriptions s ON o.subscription_id = s.id ORDER BY o.id DESC");
    $offers = $stmt->fetchAll();
} catch (PDOException $e) {}

// تحديد عنصر للتعديل
$editOffer = null;
if (isset($_GET['edit'])) {
    foreach ($offers as $of) {
        if ($of['id'] == $_GET['edit']) { $editOffer = $of; break; }
    }
}
$pageTitle = 'إدارة عروض وخطط المنتجات';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>
            <div class="max-w-7xl mx-auto">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-primary">إدارة العروض والخطط لكل منتج</h2>
                    <button onclick="document.getElementById('offerForm').classList.toggle('hidden');" class="bg-primary hover:bg-secondary text-white px-4 py-2 rounded-lg font-bold transition flex items-center gap-2">
                        <i class="fas fa-plus"></i> إضافة عرض جديد
                    </button>
                </div>

                <?php echo $alert; ?>

                <div id="offerForm" class="<?php echo $editOffer ? '' : 'hidden'; ?> bg-white p-6 rounded-xl shadow-sm mb-8 border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800 mb-4"><?php echo $editOffer ? 'تعديل عرض' : 'إضافة عرض جديد لمنتج'; ?></h3>
                    <form method="POST" action="subscription_offers.php" class="space-y-4">
                        <input type="hidden" name="action" value="<?php echo $editOffer ? 'edit' : 'add'; ?>">
                        <?php if ($editOffer): ?>
                        <input type="hidden" name="id" value="<?php echo $editOffer['id']; ?>">
                        <?php endif; ?>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">المنتج الرئيسي</label>
                                <select name="subscription_id" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                                    <?php foreach ($subscriptions as $sub): ?>
                                    <option value="<?php echo $sub['id']; ?>" <?php echo ($editOffer['subscription_id'] ?? 0) == $sub['id'] ? 'selected' : ''; ?>><?php echo clean($sub['title']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">اسم العرض / الخطة (مثال: Plus برو، باقة 660 UC)</label>
                                <input type="text" name="title" value="<?php echo clean($editOffer['title'] ?? ''); ?>" required placeholder="اشتراك Plus البرو الخاص" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">المدة</label>
                                <input type="text" name="duration" value="<?php echo clean($editOffer['duration'] ?? 'شهري'); ?>" placeholder="شهري / تعبئة فورية / سنوي" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">السعر بالجنيه السوداني (SDG)</label>
                                <input type="number" step="0.01" name="price_sdg" value="<?php echo $editOffer['price_sdg'] ?? ''; ?>" required placeholder="55000.00" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">السعر المعادل بالدولار</label>
                                <input type="number" step="0.01" name="price_usd" value="<?php echo $editOffer['price_usd'] ?? ''; ?>" placeholder="20.00" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">شارة العرض (Badge)</label>
                                <input type="text" name="badge" value="<?php echo clean($editOffer['badge'] ?? ''); ?>" placeholder="الأكثر طلباً / بونص 20%" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">الميزات الرئيسية للعرض (افصل بفاصلة ,)</label>
                            <input type="text" name="features" value="<?php echo clean($editOffer['features'] ?? ''); ?>" placeholder="GPT-4o غير محدود,حساب خاص,تسليم 5 دقائق" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">إظهار السعر بالدولار لهذا العرض؟</label>
                                <select name="show_usd_price" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none font-bold">
                                    <option value="yes" <?php echo ($editOffer['show_usd_price'] ?? 'yes') === 'yes' ? 'selected' : ''; ?>>نعم (إظهار السعر بالدولار)</option>
                                    <option value="no" <?php echo ($editOffer['show_usd_price'] ?? 'yes') === 'no' ? 'selected' : ''; ?>>لا (إخفاء السعر بالدولار)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">نسبة الضريبة المضافة (%) (أدخل 0 إن لم توجد)</label>
                                <input type="number" step="0.01" name="tax_percent" value="<?php echo $editOffer['tax_percent'] ?? '0.00'; ?>" placeholder="0.00" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none font-bold">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">الحالة</label>
                            <select name="status" class="w-full md:w-1/3 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                                <option value="active" <?php echo ($editOffer['status'] ?? '') === 'active' ? 'selected' : ''; ?>>نشط (يعرض في خيارات المنتج)</option>
                                <option value="hidden" <?php echo ($editOffer['status'] ?? '') === 'hidden' ? 'selected' : ''; ?>>مخفي</option>
                            </select>
                        </div>

                        <div class="flex gap-2 justify-end pt-2">
                            <?php if ($editOffer): ?>
                            <a href="subscription_offers.php" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-bold">إلغاء</a>
                            <?php endif; ?>
                            <button type="submit" class="bg-secondary text-white px-6 py-2 rounded-lg font-bold">حفظ العرض</button>
                        </div>
                    </form>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <table class="w-full text-right border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 text-sm">
                                <th class="p-4">المنتج الرئيسي</th>
                                <th class="p-4">اسم العرض / الخطة</th>
                                <th class="p-4">السعر بالجنيه</th>
                                <th class="p-4">السعر بالدولار</th>
                                <th class="p-4">المدة</th>
                                <th class="p-4">الحالة</th>
                                <th class="p-4 text-center">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php foreach ($offers as $of): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 font-bold text-gray-800"><?php echo clean($of['subscription_title']); ?></td>
                                <td class="p-4 font-bold text-primary">
                                    <?php echo clean($of['title']); ?>
                                    <?php if (!empty($of['badge'])): ?>
                                    <span class="inline-block bg-blue-100 text-blue-800 text-[10px] px-2 py-0.5 rounded font-bold mr-1"><?php echo clean($of['badge']); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="p-4 font-bold text-emerald-600"><?php echo number_format($of['price_sdg'], 2); ?> ج.س</td>
                                <td class="p-4 text-gray-500 font-mono"><?php echo $of['price_usd'] ? '$' . number_format($of['price_usd'], 2) : '-'; ?></td>
                                <td class="p-4 text-xs text-gray-600"><?php echo clean($of['duration']); ?></td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold <?php echo $of['status'] === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600'; ?>">
                                        <?php echo $of['status'] === 'active' ? 'نشط' : 'مخفي'; ?>
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="subscription_offers.php?edit=<?php echo $of['id']; ?>" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-edit"></i></a>
                                        <a href="subscription_offers.php?delete=<?php echo $of['id']; ?>" onclick="return confirm('هل أنت تأكد من الحذف؟')" class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg"><i class="fas fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($offers)): ?>
                            <tr><td colspan="7" class="p-8 text-center text-gray-400">لا توجد عروض مضافة حالياً.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
<?php require_once 'includes/footer.php'; ?>
