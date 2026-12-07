<?php
require_once '../config.php';

if (!isAdminLoggedIn()) { redirect('login.php'); }

$alert = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $title = clean($_POST['title'] ?? '');
    $description = clean($_POST['description'] ?? '');
    $category = clean($_POST['category'] ?? '');
    $image = clean($_POST['image'] ?? '');
    $link = clean($_POST['link'] ?? '#');
    $status = clean($_POST['status'] ?? 'active');
    
    if ($_POST['action'] === 'add') {
        try {
            $stmt = $pdo->prepare("INSERT INTO projects (title, description, category, image, link, status) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $description, $category, $image, $link, $status]);
            $alert = showAlert('تم إضافة المشروع بنجاح', 'success');
        } catch (PDOException $e) {
            $alert = showAlert('حدث خطأ أثناء الإضافة', 'error');
        }
    } elseif ($_POST['action'] === 'edit' && isset($_POST['id'])) {
        try {
            $stmt = $pdo->prepare("UPDATE projects SET title=?, description=?, category=?, image=?, link=?, status=? WHERE id=?");
            $stmt->execute([$title, $description, $category, $image, $link, $status, $_POST['id']]);
            $alert = showAlert('تم تحديث المشروع بنجاح', 'success');
        } catch (PDOException $e) {
            $alert = showAlert('حدث خطأ أثناء التحديث', 'error');
        }
    }
}

if (isset($_GET['delete'])) {
    try { $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?"); $stmt->execute([$_GET['delete']]); redirect('projects.php'); } catch (PDOException $e) {}
}

$projects = [];
try { $stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC"); $projects = $stmt->fetchAll(); } catch (PDOException $e) {}

$editProject = null;
if (isset($_GET['edit'])) { foreach ($projects as $p) { if ($p['id'] == $_GET['edit']) { $editProject = $p; break; } } }
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المشاريع | خدماتي</title>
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
                <a href="projects.php" class="flex items-center gap-3 px-4 py-3 bg-secondary/20 text-secondary rounded-lg font-medium"><i class="fas fa-briefcase w-5"></i> المشاريع</a>
                <a href="ads.php" class="flex items-center gap-3 px-4 py-3 hover:bg-white/10 rounded-lg text-gray-300 hover:text-white transition"><i class="fas fa-bullhorn w-5"></i> الإعلانات</a>
                <a href="messages.php" class="flex items-center gap-3 px-4 py-3 hover:bg-white/10 rounded-lg text-gray-300 hover:text-white transition"><i class="fas fa-envelope w-5"></i> الرسائل</a>
            </nav>
            <div class="p-4 border-t border-gray-800">
                <a href="logout.php" class="flex items-center gap-2 text-red-400 hover:text-red-300 text-sm transition"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
            </div>
        </aside>

        <main class="flex-1 mr-64 p-8 overflow-y-auto">
            <div class="max-w-7xl mx-auto">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-primary">إدارة المشاريع</h2>
                    <button onclick="document.getElementById('projectForm').classList.toggle('hidden');" class="bg-primary hover:bg-secondary text-white px-4 py-2 rounded-lg font-bold transition flex items-center gap-2">
                        <i class="fas fa-plus"></i> <?php echo $editProject ? 'إخفاء النموذج' : 'مشروع جديد'; ?>
                    </button>
                </div>

                <?php echo $alert; ?>

                <div id="projectForm" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8 <?php echo $editProject ? '' : 'hidden'; ?>">
                    <h3 class="font-bold text-lg text-primary mb-4"><?php echo $editProject ? 'تعديل مشروع' : 'إضافة مشروع جديد'; ?></h3>
                    <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <input type="hidden" name="action" value="<?php echo $editProject ? 'edit' : 'add'; ?>">
                        <?php if ($editProject): ?><input type="hidden" name="id" value="<?php echo $editProject['id']; ?>"><?php endif; ?>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">عنوان المشروع</label>
                            <input type="text" name="title" required value="<?php echo $editProject ? clean($editProject['title']) : ''; ?>" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-secondary outline-none">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">وصف المشروع</label>
                            <textarea name="description" required rows="3" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-secondary outline-none resize-none"><?php echo $editProject ? clean($editProject['description']) : ''; ?></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">التصنيف</label>
                            <input type="text" name="category" required value="<?php echo $editProject ? clean($editProject['category']) : ''; ?>" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-secondary outline-none" placeholder="مثال: تطبيق جوال">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">صورة المشروع (رابط)</label>
                            <input type="text" name="image" required value="<?php echo $editProject ? clean($editProject['image']) : ''; ?>" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-secondary outline-none" placeholder="https://...">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">رابط المشروع</label>
                            <input type="text" name="link" value="<?php echo $editProject ? clean($editProject['link']) : '#'; ?>" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-secondary outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">الحالة</label>
                            <select name="status" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-secondary outline-none">
                                <option value="active" <?php echo ($editProject && $editProject['status'] == 'active') ? 'selected' : ''; ?>>نشط</option>
                                <option value="hidden" <?php echo ($editProject && $editProject['status'] == 'hidden') ? 'selected' : ''; ?>>مخفي</option>
                            </select>
                        </div>
                        <div class="md:col-span-2 flex gap-3">
                            <button type="submit" class="bg-primary hover:bg-secondary text-white px-6 py-2 rounded-lg font-bold transition">حفظ</button>
                            <?php if ($editProject): ?><a href="projects.php" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg font-bold transition">إلغاء</a><?php endif; ?>
                        </div>
                    </form>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr><th class="px-6 py-3 text-right font-semibold">الصورة</th><th class="px-6 py-3 text-right font-semibold">المشروع</th><th class="px-6 py-3 text-right font-semibold">التصنيف</th><th class="px-6 py-3 text-right font-semibold">الحالة</th><th class="px-6 py-3 text-right font-semibold">التاريخ</th><th class="px-6 py-3 text-right font-semibold">إجراءات</th></tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php foreach ($projects as $p): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4"><img src="<?php echo clean($p['image']); ?>" alt="" class="w-12 h-12 rounded-lg object-cover"></td>
                                <td class="px-6 py-4 font-medium text-gray-900"><?php echo clean($p['title']); ?></td>
                                <td class="px-6 py-4 text-gray-600"><?php echo clean($p['category']); ?></td>
                                <td class="px-6 py-4"><span class="px-2 py-1 rounded-full text-xs font-bold <?php echo $p['status'] == 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'; ?>"><?php echo $p['status'] == 'active' ? 'نشط' : 'مخفي'; ?></span></td>
                                <td class="px-6 py-4 text-gray-400 text-xs"><?php echo date('Y/m/d', strtotime($p['created_at'])); ?></td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-2">
                                        <a href="?edit=<?php echo $p['id']; ?>" class="text-blue-600 hover:text-blue-800 transition"><i class="fas fa-edit"></i></a>
                                        <a href="?delete=<?php echo $p['id']; ?>" onclick="return confirm('هل أنت متأكد من الحذف؟');" class="text-red-600 hover:text-red-800 transition"><i class="fas fa-trash-alt"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($projects)): ?><tr><td colspan="6" class="px-6 py-8 text-center text-gray-400">لا توجد مشاريع</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
