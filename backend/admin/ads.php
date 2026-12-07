<?php
require_once '../config.php';

if (!isAdminLoggedIn()) { redirect('login.php'); }

$alert = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $title = clean($_POST['title'] ?? '');
    $content = clean($_POST['content'] ?? '');
    $image = clean($_POST['image'] ?? '');
    $button_text = clean($_POST['button_text'] ?? 'اعرف المزيد');
    $button_link = clean($_POST['button_link'] ?? '#');
    $position = clean($_POST['position'] ?? 'hero');
    $status = clean($_POST['status'] ?? 'active');
    $start_date = $_POST['start_date'] ?? null;
    $end_date = $_POST['end_date'] ?? null;

    if ($_POST['action'] === 'add') {
        try {
            $stmt = $pdo->prepare("INSERT INTO ads (title, content, image, button_text, button_link, position, status, start_date, end_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $content, $image, $button_text, $button_link, $position, $status, $start_date, $end_date]);
            $alert = showAlert('تم إضافة الإعلان بنجاح', 'success');
        } catch (PDOException $e) {
            $alert = showAlert('حدث خطأ أثناء الإضافة', 'error');
        }
    } elseif ($_POST['action'] === 'edit' && isset($_POST['id'])) {
        try {
            $stmt = $pdo->prepare("UPDATE ads SET title=?, content=?, image=?, button_text=?, button_link=?, position=?, status=?, start_date=?, end_date=? WHERE id=?");
            $stmt->execute([$title, $content, $image, $button_text, $button_link, $position, $status, $start_date, $end_date, $_POST['id']]);
            $alert = showAlert('تم تحديث الإعلان بنجاح', 'success');
        } catch (PDOException $e) {
            $alert = showAlert('حدث خطأ أثناء التحديث', 'error');
        }
    }
}

if (isset($_GET['delete'])) {
    try { $stmt = $pdo->prepare("DELETE FROM ads WHERE id = ?"); $stmt->execute([$_GET['delete']]); redirect('ads.php'); } catch (PDOException $e) {}
}

$ads = [];
try { $stmt = $pdo->query("SELECT * FROM ads ORDER BY created_at DESC"); $ads = $stmt->fetchAll(); } catch (PDOException $e) {}

$editAd = null;
if (isset($_GET['edit'])) { foreach ($ads as $a) { if ($a['id'] == $_GET['edit']) { $editAd = $a; break; } } }
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الإعلانات | خدماتي</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { colors: { primary: '#0A3366', secondary: '#00A9DA', dark: '#0f172a', light: '#f8fafc' }, fontFamily: { sans: ['Cairo', 'sans-serif'] } } } }</script>
    <style>body { font-family: 'Cairo', sans-serif; }</style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <aside class="w-64 bg-dark text-white flex flex-col fixed h-full right-0 top-0 z-20">
            <div class="p-6 border-b border-gray-800">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-secondary rounded-lg flex items-center justify-center text-white font-bold">K</div>
                    <div><h1 class="font-bold text-lg leading-tight">خدماتي</h1><p class="text-xs text-gray-400">لوحة التحكم</p></div>
                </div>
            </div>
            <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
                <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 hover:bg-white/10 rounded-lg text-gray-300 hover:text-white transition"><i class="fas fa-chart-pie w-5"></i> الرئيسية</a>
                <a href="projects.php" class="flex items-center gap-3 px-4 py-3 hover:bg-white/10 rounded-lg text-gray-300 hover:text-white transition"><i class="fas fa-briefcase w-5"></i> المشاريع</a>
                <a href="ads.php" class="flex items-center gap-3 px-4 py-3 bg-secondary/20 text-secondary rounded-lg font-medium"><i class="fas fa-bullhorn w-5"></i> الإعلانات</a>
                <a href="messages.php" class="flex items-center gap-3 px-4 py-3 hover:bg-white/10 rounded-lg text-gray-300 hover:text-white transition"><i class="fas fa-envelope w-5"></i> الرسائل</a>
            </nav>
            <div class="p-4 border-t border-gray-800">
                <a href="logout.php" class="flex items-center gap-2 text-red-400 hover:text-red-300 text-sm transition"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
            </div>
        </aside>

        <main class="flex-1 mr-64 p-8 overflow-y-auto">
            <div class="max-w-7xl mx-auto">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-primary">إدارة الإعلانات</h2>
                    <button onclick="document.getElementById('adForm').classList.toggle('hidden');" class="bg-primary hover:bg-secondary text-white px-4 py-2 rounded-lg font-bold transition flex items-center gap-2">
                        <i class="fas fa-plus"></i> <?php echo $editAd ? 'إخفاء النموذج' : 'إعلان جديد'; ?>
                    </button>
                </div>
                <?php echo $alert; ?>

                <div id="adForm" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8 <?php echo $editAd ? '' : 'hidden'; ?>">
                    <h3 class="font-bold text-lg text-primary mb-4"><?php echo $editAd ? 'تعديل إعلان' : 'إضافة إعلان جديد'; ?></h3>
                    <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <input type="hidden" name="action" value="<?php echo $editAd ? 'edit' : 'add'; ?>">
                        <?php if ($editAd): ?><input type="hidden" name="id" value="<?php echo $editAd['id']; ?>"><?php endif; ?>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">عنوان الإعلان</label>
                            <input type="text" name="title" required value="<?php echo $editAd ? clean($editAd['title']) : ''; ?>" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-secondary outline-none">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">محتوى الإعلان</label>
                            <textarea name="content" required rows="3" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-secondary outline-none resize-none"><?php echo $editAd ? clean($editAd['content']) : ''; ?></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">صورة (رابط)</label>
                            <input type="text" name="image" value="<?php echo $editAd ? clean($editAd['image']) : ''; ?>" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-secondary outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">موقع العرض</label>
                            <select name="position" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-secondary outline-none">
                                <option value="hero" <?php echo ($editAd && $editAd['position'] == 'hero') ? 'selected' : ''; ?>>الصفحة الرئيسية</option>
                                <option value="about" <?php echo ($editAd && $editAd['position'] == 'about') ? 'selected' : ''; ?>>من نحن</option>
                                <option value="services" <?php echo ($editAd && $editAd['position'] == 'services') ? 'selected' : ''; ?>>خدماتنا</option>
                                <option value="contact" <?php echo ($editAd && $editAd['position'] == 'contact') ? 'selected' : ''; ?>>اتصل بنا</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">نص الزر</label>
                            <input type="text" name="button_text" value="<?php echo $editAd ? clean($editAd['button_text']) : 'اعرف المزيد'; ?>" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-secondary outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">رابط الزر</label>
                            <input type="text" name="button_link" value="<?php echo $editAd ? clean($editAd['button_link']) : '#'; ?>" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-secondary outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">تاريخ البداية</label>
                            <input type="date" name="start_date" value="<?php echo $editAd ? $editAd['start_date'] : ''; ?>" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-secondary outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">تاريخ النهاية</label>
                            <input type="date" name="end_date" value="<?php echo $editAd ? $editAd['end_date'] : ''; ?>" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-secondary outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">الحالة</label>
                            <select name="status" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-secondary outline-none">
                                <option value="active" <?php echo ($editAd && $editAd['status'] == 'active') ? 'selected' : ''; ?>>نشط</option>
                                <option value="hidden" <?php echo ($editAd && $editAd['status'] == 'hidden') ? 'selected' : ''; ?>>مخفي</option>
                            </select>
                        </div>
                        <div class="md:col-span-2 flex gap-3">
                            <button type="submit" class="bg-primary hover:bg-secondary text-white px-6 py-2 rounded-lg font-bold transition">حفظ</button>
                            <?php if ($editAd): ?><a href="ads.php" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg font-bold transition">إلغاء</a><?php endif; ?>
                        </div>
                    </form>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr><th class="px-6 py-3 text-right font-semibold">العنوان</th><th class="px-6 py-3 text-right font-semibold">الموقع</th><th class="px-6 py-3 text-right font-semibold">الحالة</th><th class="px-6 py-3 text-right font-semibold">التاريخ</th><th class="px-6 py-3 text-right font-semibold">إجراءات</th></tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php foreach ($ads as $a): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900"><?php echo clean($a['title']); ?></td>
                                <td class="px-6 py-4 text-gray-600"><?php echo $a['position']; ?></td>
                                <td class="px-6 py-4"><span class="px-2 py-1 rounded-full text-xs font-bold <?php echo $a['status'] == 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'; ?>"><?php echo $a['status'] == 'active' ? 'نشط' : 'مخفي'; ?></span></td>
                                <td class="px-6 py-4 text-gray-400 text-xs"><?php echo date('Y/m/d', strtotime($a['created_at'])); ?></td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-2">
                                        <a href="?edit=<?php echo $a['id']; ?>" class="text-blue-600 hover:text-blue-800 transition"><i class="fas fa-edit"></i></a>
                                        <a href="?delete=<?php echo $a['id']; ?>" onclick="return confirm('هل أنت متأكد من الحذف؟');" class="text-red-600 hover:text-red-800 transition"><i class="fas fa-trash-alt"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($ads)): ?><tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">لا توجد إعلانات</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
