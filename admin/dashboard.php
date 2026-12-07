<?php
require_once '../config.php';

// التحقق من تسجيل الدخول
if (!isAdminLoggedIn()) {
    redirect('login.php');
}

// جلب الإحصائيات
$stats = [];
try {
    $stats['projects'] = $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn();
    $stats['active_projects'] = $pdo->query("SELECT COUNT(*) FROM projects WHERE status = 'active'")->fetchColumn();
    $stats['messages'] = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
    $stats['new_messages'] = $pdo->query("SELECT COUNT(*) FROM contacts WHERE status = 'new'")->fetchColumn();
    $stats['ads'] = $pdo->query("SELECT COUNT(*) FROM ads")->fetchColumn();
    $stats['newsletter'] = $pdo->query("SELECT COUNT(*) FROM newsletter")->fetchColumn();
    $stats['subscriptions'] = $pdo->query("SELECT COUNT(*) FROM subscriptions")->fetchColumn();
    $stats['crypto_rates'] = $pdo->query("SELECT COUNT(*) FROM crypto_rates")->fetchColumn();
    $stats['orders'] = $pdo->query("SELECT COUNT(*) FROM service_orders")->fetchColumn();
    $stats['pending_orders'] = $pdo->query("SELECT COUNT(*) FROM service_orders WHERE status = 'pending'")->fetchColumn();
} catch (PDOException $e) {
    $stats = ['projects' => 0, 'active_projects' => 0, 'messages' => 0, 'new_messages' => 0, 'ads' => 0, 'newsletter' => 0, 'subscriptions' => 0, 'crypto_rates' => 0, 'orders' => 0, 'pending_orders' => 0];
}

// جلب آخر الرسائل
$latestMessages = [];
try {
    $stmt = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5");
    $latestMessages = $stmt->fetchAll();
} catch (PDOException $e) {}

// جلب آخر الطلبات
$latestOrders = [];
try {
    $stmt = $pdo->query("SELECT * FROM service_orders ORDER BY created_at DESC LIMIT 5");
    $latestOrders = $stmt->fetchAll();
} catch (PDOException $e) {}
$pageTitle = 'الرئيسية';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>
            <div class="max-w-7xl mx-auto">
                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h2 class="text-2xl font-bold text-primary">مرحباً، <?php echo clean($_SESSION['admin_name'] ?? 'مشرف'); ?> 👋</h2>
                        <p class="text-gray-500 mt-1">نظرة عامة على أداء ومبيعات الموقع</p>
                    </div>
                    <a href="../index.php" target="_blank" class="bg-white text-primary px-4 py-2 rounded-lg shadow hover:shadow-md transition flex items-center gap-2">
                        <i class="fas fa-external-link-alt"></i> عرض الموقع
                    </a>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                        <div class="flex justify-between items-start mb-4">
                            <div class="w-12 h-12 bg-emerald-50 rounded-lg flex items-center justify-center text-emerald-600 text-xl">
                                <i class="fas fa-coins"></i>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold text-primary"><?php echo $stats['crypto_rates']; ?></h3>
                        <p class="text-gray-500 text-sm">العملات المشفرة المسجلة</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                        <div class="flex justify-between items-start mb-4">
                            <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center text-secondary text-xl">
                                <i class="fas fa-box"></i>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold text-primary"><?php echo $stats['subscriptions']; ?></h3>
                        <p class="text-gray-500 text-sm">الاشتراكات والخدمات الرقمية</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                        <div class="flex justify-between items-start mb-4">
                            <div class="w-12 h-12 bg-purple-50 rounded-lg flex items-center justify-center text-purple-600 text-xl">
                                <i class="fas fa-shopping-bag"></i>
                            </div>
                            <?php if ($stats['pending_orders'] > 0): ?>
                            <span class="text-xs font-bold bg-amber-100 text-amber-700 px-2 py-1 rounded-full"><?php echo $stats['pending_orders']; ?> قيد الانتظار</span>
                            <?php endif; ?>
                        </div>
                        <h3 class="text-2xl font-bold text-primary"><?php echo $stats['orders']; ?></h3>
                        <p class="text-gray-500 text-sm">طلبات الخدمات والعملات</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                        <div class="flex justify-between items-start mb-4">
                            <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center text-secondary text-xl">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <?php if ($stats['new_messages'] > 0): ?>
                            <span class="text-xs font-bold bg-red-100 text-red-700 px-2 py-1 rounded-full"><?php echo $stats['new_messages']; ?> جديد</span>
                            <?php endif; ?>
                        </div>
                        <h3 class="text-2xl font-bold text-primary"><?php echo $stats['messages']; ?></h3>
                        <p class="text-gray-500 text-sm">رسائل اتصل بنا</p>
                    </div>

                </div>

                <!-- Latest Messages -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <h3 class="font-bold text-lg text-primary">آخر الرسائل</h3>
                        <a href="messages.php" class="text-secondary text-sm hover:underline">عرض الكل</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 text-gray-600">
                                <tr>
                                    <th class="px-6 py-3 text-right font-semibold">الاسم</th>
                                    <th class="px-6 py-3 text-right font-semibold">النوع</th>
                                    <th class="px-6 py-3 text-right font-semibold">الخدمة</th>
                                    <th class="px-6 py-3 text-right font-semibold">الحالة</th>
                                    <th class="px-6 py-3 text-right font-semibold">التاريخ</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php if (empty($latestMessages)): ?>
                                <tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">لا توجد رسائل بعد</td></tr>
                                <?php else: foreach ($latestMessages as $msg): ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 font-medium text-gray-900"><?php echo clean($msg['full_name']); ?></td>
                                    <td class="px-6 py-4">
                                        <?php 
                                        $typeLabels = ['request' => 'طلب خدمة', 'suggestion' => 'مقترح', 'complaint' => 'شكوى', 'general' => 'استفسار'];
                                        $typeColors = ['request' => 'bg-blue-100 text-blue-700', 'suggestion' => 'bg-green-100 text-green-700', 'complaint' => 'bg-red-100 text-red-700', 'general' => 'bg-gray-100 text-gray-700'];
                                        $t = $msg['type'] ?? 'general';
                                        ?>
                                        <span class="px-2 py-1 rounded-full text-xs font-bold <?php echo $typeColors[$t]; ?>"><?php echo $typeLabels[$t]; ?></span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600"><?php echo clean($msg['service_type']); ?></td>
                                    <td class="px-6 py-4">
                                        <?php 
                                        $statusLabels = ['new' => 'جديد', 'read' => 'مقروء', 'replied' => 'تم الرد', 'closed' => 'مغلق'];
                                        $statusColors = ['new' => 'bg-red-100 text-red-700', 'read' => 'bg-yellow-100 text-yellow-700', 'replied' => 'bg-green-100 text-green-700', 'closed' => 'bg-gray-100 text-gray-700'];
                                        $s = $msg['status'] ?? 'new';
                                        ?>
                                        <span class="px-2 py-1 rounded-full text-xs font-bold <?php echo $statusColors[$s]; ?>"><?php echo $statusLabels[$s]; ?></span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-400 text-xs"><?php echo date('Y/m/d H:i', strtotime($msg['created_at'])); ?></td>
                                </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
<?php require_once 'includes/footer.php'; ?>
