<?php
require_once '../config.php';

if (!isAdminLoggedIn()) {
    redirect('login.php');
}

$stats = [];
try {
    $stats['projects'] = $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn();
    $stats['active_projects'] = $pdo->query("SELECT COUNT(*) FROM projects WHERE status = 'active'")->fetchColumn();
    $stats['messages'] = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
    $stats['new_messages'] = $pdo->query("SELECT COUNT(*) FROM contacts WHERE status = 'new'")->fetchColumn();
    $stats['ads'] = $pdo->query("SELECT COUNT(*) FROM ads")->fetchColumn();
    $stats['newsletter'] = $pdo->query("SELECT COUNT(*) FROM newsletter")->fetchColumn();
} catch (PDOException $e) {
    $stats = ['projects' => 0, 'active_projects' => 0, 'messages' => 0, 'new_messages' => 0, 'ads' => 0, 'newsletter' => 0];
}

$latestMessages = [];
try {
    $stmt = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5");
    $latestMessages = $stmt->fetchAll();
} catch (PDOException $e) {}

$typeLabels = ['request' => 'طلب خدمة', 'suggestion' => 'مقترح', 'complaint' => 'شكوى', 'general' => 'استفسار'];
$typeColors = ['request' => 'bg-blue-100 text-blue-700', 'suggestion' => 'bg-green-100 text-green-700', 'complaint' => 'bg-red-100 text-red-700', 'general' => 'bg-gray-100 text-gray-700'];
$statusLabels = ['new' => 'جديد', 'read' => 'مقروء', 'replied' => 'تم الرد', 'closed' => 'مغلق'];
$statusColors = ['new' => 'bg-red-100 text-red-700', 'read' => 'bg-yellow-100 text-yellow-700', 'replied' => 'bg-green-100 text-green-700', 'closed' => 'bg-gray-100 text-gray-700'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم | خدماتي</title>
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
                <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 bg-secondary/20 text-secondary rounded-lg font-medium"><i class="fas fa-chart-pie w-5"></i> الرئيسية</a>
                <a href="projects.php" class="flex items-center gap-3 px-4 py-3 hover:bg-white/10 rounded-lg text-gray-300 hover:text-white transition"><i class="fas fa-briefcase w-5"></i> المشاريع</a>
                <a href="ads.php" class="flex items-center gap-3 px-4 py-3 hover:bg-white/10 rounded-lg text-gray-300 hover:text-white transition"><i class="fas fa-bullhorn w-5"></i> الإعلانات</a>
                <a href="messages.php" class="flex items-center gap-3 px-4 py-3 hover:bg-white/10 rounded-lg text-gray-300 hover:text-white transition relative"><i class="fas fa-envelope w-5"></i> الرسائل <?php if ($stats['new_messages'] > 0): ?><span class="absolute left-3 bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full"><?php echo $stats['new_messages']; ?></span><?php endif; ?></a>
            </nav>
            <div class="p-4 border-t border-gray-800">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center text-white"><i class="fas fa-user"></i></div>
                    <div><p class="font-bold text-sm"><?php echo clean($_SESSION['admin_name'] ?? 'مشرف'); ?></p><p class="text-xs text-gray-400"><?php echo $_SESSION['admin_role'] === 'super_admin' ? 'مدير النظام' : 'مشرف'; ?></p></div>
                </div>
                <a href="logout.php" class="flex items-center gap-2 text-red-400 hover:text-red-300 text-sm transition"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
            </div>
        </aside>

        <main class="flex-1 mr-64 p-8 overflow-y-auto">
            <div class="max-w-7xl mx-auto">
                <div class="flex justify-between items-center mb-8">
                    <div><h2 class="text-2xl font-bold text-primary">مرحباً، <?php echo clean($_SESSION['admin_name'] ?? 'مشرف'); ?> 👋</h2><p class="text-gray-500 mt-1">نظرة عامة على أداء الموقع</p></div>
                    <a href="../../frontend/index.html" target="_blank" class="bg-white text-primary px-4 py-2 rounded-lg shadow hover:shadow-md transition flex items-center gap-2"><i class="fas fa-external-link-alt"></i> عرض الموقع</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                        <div class="flex justify-between items-start mb-4"><div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center text-secondary text-xl"><i class="fas fa-briefcase"></i></div><span class="text-xs font-bold bg-green-100 text-green-700 px-2 py-1 rounded-full"><?php echo $stats['active_projects']; ?> نشط</span></div>
                        <h3 class="text-2xl font-bold text-primary"><?php echo $stats['projects']; ?></h3><p class="text-gray-500 text-sm">إجمالي المشاريع</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                        <div class="flex justify-between items-start mb-4"><div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center text-secondary text-xl"><i class="fas fa-bullhorn"></i></div></div>
                        <h3 class="text-2xl font-bold text-primary"><?php echo $stats['ads']; ?></h3><p class="text-gray-500 text-sm">الإعلانات</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                        <div class="flex justify-between items-start mb-4"><div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center text-secondary text-xl"><i class="fas fa-envelope"></i></div><?php if ($stats['new_messages'] > 0): ?><span class="text-xs font-bold bg-red-100 text-red-700 px-2 py-1 rounded-full"><?php echo $stats['new_messages']; ?> جديد</span><?php endif; ?></div>
                        <h3 class="text-2xl font-bold text-primary"><?php echo $stats['messages']; ?></h3><p class="text-gray-500 text-sm">الرسائل الواردة</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                        <div class="flex justify-between items-start mb-4"><div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center text-secondary text-xl"><i class="fas fa-users"></i></div></div>
                        <h3 class="text-2xl font-bold text-primary"><?php echo $stats['newsletter']; ?></h3><p class="text-gray-500 text-sm">مشتركي النشرة</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center"><h3 class="font-bold text-lg text-primary">آخر الرسائل</h3><a href="messages.php" class="text-secondary text-sm hover:underline">عرض الكل</a></div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm"><thead class="bg-gray-50 text-gray-600"><tr><th class="px-6 py-3 text-right font-semibold">الاسم</th><th class="px-6 py-3 text-right font-semibold">النوع</th><th class="px-6 py-3 text-right font-semibold">الخدمة</th><th class="px-6 py-3 text-right font-semibold">الحالة</th><th class="px-6 py-3 text-right font-semibold">التاريخ</th></tr></thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php if (empty($latestMessages)): ?><tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">لا توجد رسائل بعد</td></tr>
                            <?php else: foreach ($latestMessages as $msg): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900"><?php echo clean($msg['full_name']); ?></td>
                                <td class="px-6 py-4"><span class="px-2 py-1 rounded-full text-xs font-bold <?php echo $typeColors[$msg['type'] ?? 'general']; ?>"><?php echo $typeLabels[$msg['type'] ?? 'general']; ?></span></td>
                                <td class="px-6 py-4 text-gray-600"><?php echo clean($msg['service_type']); ?></td>
                                <td class="px-6 py-4"><span class="px-2 py-1 rounded-full text-xs font-bold <?php echo $statusColors[$msg['status'] ?? 'new']; ?>"><?php echo $statusLabels[$msg['status'] ?? 'new']; ?></span></td>
                                <td class="px-6 py-4 text-gray-400 text-xs"><?php echo date('Y/m/d H:i', strtotime($msg['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
