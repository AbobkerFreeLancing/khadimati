<?php
// admin/includes/sidebar.php
$currentPage = basename($_SERVER['PHP_SELF']);
$userRole = $_SESSION['admin_role'] ?? 'admin';

$allNavItems = [
    [
        'id' => 'dashboard',
        'url' => 'dashboard.php',
        'label' => 'الرئيسية',
        'icon' => 'fas fa-chart-pie',
        'roles' => ['super_admin', 'admin', 'support', 'financial', 'executor'],
    ],
    [
        'id' => 'users',
        'url' => 'users.php',
        'label' => 'إدارة المشرفين والأدوار',
        'icon' => 'fas fa-users-cog',
        'roles' => ['super_admin', 'admin'],
    ],
    [
        'id' => 'orders',
        'url' => 'orders.php',
        'label' => 'طلبات العملاء والمعاملات',
        'icon' => 'fas fa-shopping-bag',
        'badge' => $pendingOrdersCount ?? 0,
        'badgeColor' => 'bg-amber-500 text-white',
        'roles' => ['super_admin', 'admin', 'support', 'financial', 'executor'],
    ],
    [
        'id' => 'payment_methods',
        'url' => 'payment_methods.php',
        'label' => 'حسابات ووسائل الدفع',
        'icon' => 'fas fa-wallet',
        'roles' => ['super_admin', 'admin', 'financial'],
    ],
    [
        'id' => 'subscriptions',
        'url' => 'subscriptions.php',
        'label' => 'المنتجات والاشتراكات',
        'icon' => 'fas fa-box',
        'roles' => ['super_admin', 'admin', 'executor'],
    ],
    [
        'id' => 'subscription_offers',
        'url' => 'subscription_offers.php',
        'label' => 'العروض والخطط',
        'icon' => 'fas fa-tags',
        'roles' => ['super_admin', 'admin', 'executor'],
    ],
    [
        'id' => 'crypto_rates',
        'url' => 'crypto_rates.php',
        'label' => 'أسعار العملات المشفرة',
        'icon' => 'fas fa-coins',
        'roles' => ['super_admin', 'admin', 'executor'],
    ],
    [
        'id' => 'projects',
        'url' => 'projects.php',
        'label' => 'المشاريع والأعمال',
        'icon' => 'fas fa-briefcase',
        'roles' => ['super_admin', 'admin', 'support'],
    ],
    [
        'id' => 'ads',
        'url' => 'ads.php',
        'label' => 'إدارة الإعلانات',
        'icon' => 'fas fa-bullhorn',
        'roles' => ['super_admin', 'admin', 'support'],
    ],
    [
        'id' => 'messages',
        'url' => 'messages.php',
        'label' => 'رسائل اتصل بنا',
        'icon' => 'fas fa-envelope',
        'badge' => $newMessagesCount ?? 0,
        'badgeColor' => 'bg-red-500 text-white',
        'roles' => ['super_admin', 'admin', 'support'],
    ],
];

// تصفية العناصر المسموحة للمستخدم الحالي
$navItems = array_filter($allNavItems, function($item) use ($userRole) {
    if ($userRole === 'super_admin') return true;
    return in_array($userRole, $item['roles']);
});
?>
<!-- Mobile Backdrop Overlay -->
<div id="sidebar-backdrop" onclick="toggleSidebar()" 
     class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 lg:hidden hidden transition-opacity duration-300"></div>

<!-- Sidebar Component -->
<aside id="main-sidebar" 
       class="fixed lg:static top-0 right-0 h-screen lg:h-auto w-64 bg-dark text-gray-200 flex flex-col z-50 sidebar-transition shrink-0 shadow-2xl lg:shadow-none">
    
    <!-- Sidebar Brand & Mobile Close Button -->
    <div class="p-5 border-b border-gray-800/80 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-tr from-secondary to-blue-600 rounded-xl flex items-center justify-center text-white font-black text-xl shadow-lg shadow-secondary/20">K</div>
            <div>
                <h2 class="font-bold text-white text-base leading-tight">خدماتي</h2>
                <p class="text-xs text-gray-400">لوحة التحكم الإدارية</p>
            </div>
        </div>
        <!-- Close button for mobile drawer -->
        <button onclick="toggleSidebar()" class="lg:hidden text-gray-400 hover:text-white p-1.5 rounded-lg hover:bg-gray-800 transition">
            <i class="fas fa-times text-lg"></i>
        </button>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 p-4 space-y-1.5 overflow-y-auto">
        <div class="text-[11px] font-bold text-gray-400 uppercase tracking-wider px-3 mb-2">القائمة الرئيسية</div>
        
        <?php foreach ($navItems as $item): ?>
            <?php 
                $isActive = ($currentPage === $item['url']);
                $activeClasses = $isActive 
                    ? 'bg-secondary/20 text-secondary border-r-4 border-secondary font-bold shadow-sm' 
                    : 'text-gray-300 hover:bg-white/10 hover:text-white transition-all duration-200';
            ?>
            <a href="<?php echo $item['url']; ?>" 
               class="flex items-center justify-between px-3.5 py-3 rounded-xl transition-all duration-200 group <?php echo $activeClasses; ?>">
                <div class="flex items-center gap-3">
                    <i class="<?php echo $item['icon']; ?> text-base w-5 text-center transition-transform group-hover:scale-110"></i>
                    <span class="text-sm font-medium"><?php echo $item['label']; ?></span>
                </div>
                <?php if (!empty($item['badge']) && $item['badge'] > 0): ?>
                    <span class="<?php echo $item['badgeColor']; ?> text-xs font-bold px-2 py-0.5 rounded-full shadow-sm">
                        <?php echo $item['badge']; ?>
                    </span>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <!-- Sidebar Footer User Card -->
    <div class="p-4 border-t border-gray-800/80 bg-slate-900/60">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-9 h-9 bg-gray-800 border border-gray-700 rounded-full flex items-center justify-center text-secondary font-bold shrink-0">
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="overflow-hidden">
                <p class="font-bold text-xs text-white truncate"><?php echo clean($_SESSION['admin_name'] ?? 'مشرف'); ?></p>
                <div class="mt-1"><?php echo getRoleBadge($userRole); ?></div>
            </div>
        </div>
        <div class="flex items-center gap-2 pt-2 border-t border-gray-800/60 text-xs">
            <a href="../index.php" target="_blank" class="flex-1 flex items-center justify-center gap-1.5 py-1.5 bg-gray-800 hover:bg-gray-700 text-gray-300 hover:text-white rounded-lg transition font-medium">
                <i class="fas fa-globe text-xs"></i>
                <span>الموقع</span>
            </a>
            <a href="logout.php" class="flex items-center justify-center gap-1.5 px-3 py-1.5 bg-red-500/10 hover:bg-red-500/20 text-red-400 rounded-lg transition font-medium">
                <i class="fas fa-sign-out-alt text-xs"></i>
                <span>خروج</span>
            </a>
        </div>
    </div>
</aside>

<!-- Main Container Area -->
<main id="main-content" class="flex-1 flex flex-col p-4 sm:p-6 lg:p-8 sidebar-transition overflow-y-auto min-w-0">
