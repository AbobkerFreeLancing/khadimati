<?php
require_once '../config.php';

checkRole(['super_admin', 'admin', 'executor']);

$alert = '';

// إضافة / تعديل اشتراك
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $category_id = intval($_POST['category_id'] ?? 1);
    $title = clean($_POST['title'] ?? '');
    $description = clean($_POST['description'] ?? '');
    $price_sdg = floatval($_POST['price_sdg'] ?? 0);
    $price_usd = $_POST['price_usd'] !== '' ? floatval($_POST['price_usd']) : null;
    $duration = clean($_POST['duration'] ?? 'شهري');
    $image = clean($_POST['image'] ?? '');
    $badge = clean($_POST['badge'] ?? '');
    $is_available = isset($_POST['is_available']) ? 1 : 0;
    $status = clean($_POST['status'] ?? 'active');
    $features = clean($_POST['features'] ?? '');
    
    $show_usd_price = clean($_POST['show_usd_price'] ?? 'yes');
    $tax_percent = floatval($_POST['tax_percent'] ?? 0);
    
    if ($_POST['action'] === 'add') {
        try {
            $stmt = $pdo->prepare("INSERT INTO subscriptions (category_id, title, description, price_sdg, price_usd, duration, image, badge, is_available, status, features, show_usd_price, tax_percent) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$category_id, $title, $description, $price_sdg, $price_usd, $duration, $image, $badge, $is_available, $status, $features, $show_usd_price, $tax_percent]);
            $alert = showAlert('تم إضافة الخدمة/الاشتراك بنجاح', 'success');
        } catch (PDOException $e) {
            $alert = showAlert('حدث خطأ أثناء الإضافة: ' . $e->getMessage(), 'error');
        }
    } elseif ($_POST['action'] === 'edit' && isset($_POST['id'])) {
        try {
            $stmt = $pdo->prepare("UPDATE subscriptions SET category_id=?, title=?, description=?, price_sdg=?, price_usd=?, duration=?, image=?, badge=?, is_available=?, status=?, features=?, show_usd_price=?, tax_percent=? WHERE id=?");
            $stmt->execute([$category_id, $title, $description, $price_sdg, $price_usd, $duration, $image, $badge, $is_available, $status, $features, $show_usd_price, $tax_percent, $_POST['id']]);
            $alert = showAlert('تم تحديث الاشتراك بنجاح', 'success');
        } catch (PDOException $e) {
            $alert = showAlert('حدث خطأ أثناء التحديث: ' . $e->getMessage(), 'error');
        }
    }
}

// حذف اشتراك
if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM subscriptions WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        redirect('subscriptions.php');
    } catch (PDOException $e) {}
}

// جلب الفئات والاشتراكات
$categories = [];
$subscriptions = [];
try {
    $stmt = $pdo->query("SELECT * FROM subscription_categories ORDER BY sort_order ASC");
    $categories = $stmt->fetchAll();

    $stmt = $pdo->query("SELECT s.*, c.name as category_name FROM subscriptions s JOIN subscription_categories c ON s.category_id = c.id ORDER BY s.id DESC");
    $subscriptions = $stmt->fetchAll();
} catch (PDOException $e) {}

// تحديد عنصر للتعديل
$editSub = null;
if (isset($_GET['edit'])) {
    foreach ($subscriptions as $s) {
        if ($s['id'] == $_GET['edit']) { $editSub = $s; break; }
    }
}
$pageTitle = 'إدارة الاشتراكات والخدمات الرقمية';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>
            <div class="max-w-7xl mx-auto">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-primary">إدارة الاشتراكات والخدمات الرقمية</h2>
                    <button onclick="document.getElementById('subForm').classList.toggle('hidden');" class="bg-primary hover:bg-secondary text-white px-4 py-2 rounded-lg font-bold transition flex items-center gap-2">
                        <i class="fas fa-plus"></i> إضافة اشتراك جديد
                    </button>
                </div>

                <?php echo $alert; ?>

                <!-- نموذج الإضافة / التعديل -->
                <div id="subForm" class="<?php echo $editSub ? '' : 'hidden'; ?> bg-white p-6 rounded-xl shadow-sm mb-8 border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800 mb-4"><?php echo $editSub ? 'تعديل اشتراك رقمي' : 'إضافة اشتراك/خدمة جديدة'; ?></h3>
                    <form method="POST" action="subscriptions.php" class="space-y-4">
                        <input type="hidden" name="action" value="<?php echo $editSub ? 'edit' : 'add'; ?>">
                        <?php if ($editSub): ?>
                        <input type="hidden" name="id" value="<?php echo $editSub['id']; ?>">
                        <?php endif; ?>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">الفئة</label>
                                <select name="category_id" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                                    <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php echo ($editSub['category_id'] ?? '') == $cat['id'] ? 'selected' : ''; ?>><?php echo clean($cat['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">عنوان الخدمة/الاشتراك</label>
                                <input type="text" name="title" value="<?php echo clean($editSub['title'] ?? ''); ?>" required placeholder="اشتراك ChatGPT Plus (GPT-4o)" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">مدة الاشتراك / التعبئة</label>
                                <input type="text" name="duration" value="<?php echo clean($editSub['duration'] ?? 'شهري'); ?>" placeholder="شهري / سنوي / كود رقمي / شحن فوري" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">السعر بالجنيه السوداني (SDG)</label>
                                <input type="number" step="0.01" name="price_sdg" value="<?php echo $editSub['price_sdg'] ?? ''; ?>" required placeholder="55000.00" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">السعر المعادل بالدولار (اختياري)</label>
                                <input type="number" step="0.01" name="price_usd" value="<?php echo $editSub['price_usd'] ?? ''; ?>" placeholder="20.00" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">شارة التمييز (Badge)</label>
                                <input type="text" name="badge" value="<?php echo clean($editSub['badge'] ?? ''); ?>" placeholder="الأكثر طلباً / شحن فوري / توفير 50%" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">رابط صورة الاشتراك (URL)</label>
                            <input type="url" name="image" value="<?php echo clean($editSub['image'] ?? ''); ?>" placeholder="https://images.unsplash.com/..." class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none" dir="ltr">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">الوصف المختصر</label>
                            <textarea name="description" rows="2" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none resize-none"><?php echo clean($editSub['description'] ?? ''); ?></textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">إظهار السعر بالدولار في الموقع؟</label>
                                <select name="show_usd_price" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none font-bold">
                                    <option value="yes" <?php echo ($editSub['show_usd_price'] ?? 'yes') === 'yes' ? 'selected' : ''; ?>>نعم (إظهار السعر بالدولار)</option>
                                    <option value="no" <?php echo ($editSub['show_usd_price'] ?? 'yes') === 'no' ? 'selected' : ''; ?>>لا (إخفاء السعر بالدولار)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">نسبة الضريبة المضافة (%) (أدخل 0 إن لم توجد ضريبة)</label>
                                <input type="number" step="0.01" name="tax_percent" value="<?php echo $editSub['tax_percent'] ?? '0.00'; ?>" placeholder="0.00" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none font-bold">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">الميزات الرئيسية (افصل بينها بفاصلة ,)</label>
                            <input type="text" name="features" value="<?php echo clean($editSub['features'] ?? ''); ?>" placeholder="وصول لـ GPT-4o,توليد صور,تسليم فوري" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                        </div>

                        <div class="flex items-center gap-6 pt-2">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="is_available" value="1" <?php echo ($editSub['is_available'] ?? 1) ? 'checked' : ''; ?> class="w-4 h-4 text-secondary rounded">
                                <span class="text-sm font-semibold text-gray-700">متوفر حالياً للطلب</span>
                            </label>

                            <div class="flex items-center gap-2">
                                <span class="text-sm font-medium text-gray-700">حالة العرض:</span>
                                <select name="status" class="px-3 py-1 border rounded-lg focus:ring-2 focus:ring-secondary outline-none text-sm">
                                    <option value="active" <?php echo ($editSub['status'] ?? '') === 'active' ? 'selected' : ''; ?>>نشط</option>
                                    <option value="hidden" <?php echo ($editSub['status'] ?? '') === 'hidden' ? 'selected' : ''; ?>>مخفي</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex gap-2 justify-end pt-4">
                            <?php if ($editSub): ?>
                            <a href="subscriptions.php" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-bold hover:bg-gray-300 transition">إلغاء</a>
                            <?php endif; ?>
                            <button type="submit" class="bg-secondary text-white px-6 py-2 rounded-lg font-bold hover:bg-primary transition">حفظ البيانات</button>
                        </div>
                    </form>
                </div>

                <!-- جدول عرض الاشتراكات -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <table class="w-full text-right border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 text-sm">
                                <th class="p-4">الخدمة / الاشتراك</th>
                                <th class="p-4">الفئة</th>
                                <th class="p-4">السعر بالجنيه</th>
                                <th class="p-4">السعر بالدولار</th>
                                <th class="p-4">المدة</th>
                                <th class="p-4">التوفر</th>
                                <th class="p-4">الحالة</th>
                                <th class="p-4 text-center">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php foreach ($subscriptions as $sub): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <img src="<?php echo clean($sub['image'] ?? 'https://placehold.co/100x100'); ?>" class="w-12 h-12 rounded-lg object-cover border" alt="">
                                        <div>
                                            <div class="font-bold text-gray-800"><?php echo clean($sub['title']); ?></div>
                                            <?php if (!empty($sub['badge'])): ?>
                                            <span class="inline-block bg-blue-100 text-blue-700 text-[10px] px-2 py-0.5 rounded font-bold"><?php echo clean($sub['badge']); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4"><span class="bg-gray-100 text-gray-700 text-xs px-2.5 py-1 rounded-full font-semibold"><?php echo clean($sub['category_name']); ?></span></td>
                                <td class="p-4 font-bold text-primary"><?php echo number_format($sub['price_sdg'], 2); ?> ج.س</td>
                                <td class="p-4 text-gray-500 font-mono"><?php echo $sub['price_usd'] ? '$' . number_format($sub['price_usd'], 2) : '-'; ?></td>
                                <td class="p-4 text-sm text-gray-600"><?php echo clean($sub['duration']); ?></td>
                                <td class="p-4">
                                    <span class="px-2 py-1 rounded text-xs font-bold <?php echo $sub['is_available'] ? 'text-emerald-700 bg-emerald-50' : 'text-rose-700 bg-rose-50'; ?>">
                                        <?php echo $sub['is_available'] ? 'متوفر' : 'غير متوفر'; ?>
                                    </span>
                                </td>
                                <td class="p-4">
                                    <span class="px-2 py-1 rounded text-xs font-bold <?php echo $sub['status'] === 'active' ? 'text-blue-700 bg-blue-50' : 'text-gray-600 bg-gray-100'; ?>">
                                        <?php echo $sub['status'] === 'active' ? 'نشط' : 'مخفي'; ?>
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="subscriptions.php?edit=<?php echo $sub['id']; ?>" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition"><i class="fas fa-edit"></i></a>
                                        <a href="subscriptions.php?delete=<?php echo $sub['id']; ?>" onclick="return confirm('هل أنت تأكد من حذف هذا الاشتراك؟')" class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition"><i class="fas fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($subscriptions)): ?>
                            <tr>
                                <td colspan="8" class="p-8 text-center text-gray-400">لا توجد اشتراكات مضافة حالياً.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
<?php require_once 'includes/footer.php'; ?>
