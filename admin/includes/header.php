<?php
// admin/includes/header.php
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../../config.php';
}

// حساب الأعداد للشارات في الشريط الجانبي إذا لم تكن موجودة
if (!isset($pendingOrdersCount) && isset($pdo)) {
    try {
        $pendingOrdersCount = (int)$pdo->query("SELECT COUNT(*) FROM service_orders WHERE status = 'pending'")->fetchColumn();
    } catch (Exception $e) {
        $pendingOrdersCount = 0;
    }
}
if (!isset($newMessagesCount) && isset($pdo)) {
    try {
        $newMessagesCount = (int)$pdo->query("SELECT COUNT(*) FROM contacts WHERE status = 'new'")->fetchColumn();
    } catch (Exception $e) {
        $newMessagesCount = 0;
    }
}

$pageTitle = $pageTitle ?? 'لوحة التحكم';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" class="h-full bg-gray-50 overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> | <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { 
                        primary: '#0A3366', 
                        secondary: '#00A9DA', 
                        dark: '#0f172a', 
                        light: '#f8fafc' 
                    },
                    fontFamily: { sans: ['Cairo', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Cairo', sans-serif; }
        .sidebar-transition {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #00A9DA; }
    </style>
</head>
<body class="bg-gray-100 min-h-full font-sans antialiased text-gray-800 flex flex-col">
    <div id="admin-app" class="min-h-screen flex flex-col flex-1">
        <!-- Top Navbar -->
        <header class="bg-white border-b border-gray-200 sticky top-0 z-30 shadow-sm">
            <div class="px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <!-- Toggle Sidebar Button -->
                    <button id="sidebar-toggle-btn" onclick="toggleSidebar()" type="button" 
                        class="p-2.5 rounded-xl bg-gray-100 hover:bg-secondary/10 text-gray-700 hover:text-secondary transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 flex items-center gap-2 font-medium"
                        title="إخفاء/إظهار الشريط الجانبي">
                        <i class="fas fa-bars text-lg" id="toggle-icon"></i>
                        <span class="hidden sm:inline text-xs font-bold">الشريط الجانبي</span>
                    </button>

                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-primary rounded-xl flex items-center justify-center text-white font-black text-lg shadow-md shadow-primary/20">K</div>
                        <div>
                            <h1 class="font-bold text-gray-900 leading-tight text-base sm:text-lg"><?php echo htmlspecialchars($pageTitle); ?></h1>
                            <p class="text-xs text-gray-500 hidden sm:block"><?php echo SITE_NAME; ?> - لوحة الإدارة</p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="../index.php" target="_blank" class="hidden sm:flex items-center gap-2 px-3.5 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-xs font-bold transition">
                        <i class="fas fa-external-link-alt"></i> عرض الموقع
                    </a>
                    
                    <div class="h-6 w-px bg-gray-200 hidden sm:block"></div>

                    <!-- User Profile & Quick Logout -->
                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-secondary/10 text-secondary rounded-full flex items-center justify-center font-bold text-sm">
                                <i class="fas fa-user-shield"></i>
                            </div>
                            <span class="text-xs font-bold text-gray-700 hidden md:inline">
                                <?php echo clean($_SESSION['admin_name'] ?? 'مشرف'); ?>
                            </span>
                        </div>
                        <a href="logout.php" title="تسجيل الخروج" class="p-2 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition text-sm">
                            <i class="fas fa-sign-out-alt"></i>
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Layout Area -->
        <div class="flex-1 flex relative overflow-hidden">
