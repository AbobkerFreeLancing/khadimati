<?php
// includes/header.php
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../config.php';
}

$pageTitle = $pageTitle ?? SITE_NAME;
$currentFile = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" class="h-full bg-gray-50 selection:bg-secondary selection:text-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> | خدماتي للحلول الإلكترونية</title>
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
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
                    fontFamily: {
                        sans: ['Cairo', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Cairo', sans-serif; overflow-x: hidden; scroll-behavior: smooth; }
        .text-gradient { background: linear-gradient(90deg, #0A3366, #00A9DA); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .hero-bg { background-color: #f8fafc; background-image: radial-gradient(#00A9DA 1px, transparent 1px), radial-gradient(#00A9DA 1px, transparent 1px); background-size: 40px 40px; background-position: 0 0, 20px 20px; opacity: 0.9; }
        .card-hover { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover { transform: translateY(-8px); box-shadow: 0 20px 25px -5px rgba(0, 169, 218, 0.2), 0 10px 10px -5px rgba(0, 169, 218, 0.1); border-color: #00A9DA; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #00A9DA; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #0A3366; }
        .toast { position: fixed; top: 100px; left: 50%; transform: translateX(-50%) translateY(-20px); z-index: 100; opacity: 0; transition: all 0.4s ease; pointer-events: none; }
        .toast.show { opacity: 1; transform: translateX(-50%) translateY(0); pointer-events: auto; }
    </style>
</head>
<body class="bg-light text-gray-800 antialiased min-h-screen flex flex-col justify-between">

    <!-- Toast Notification Container -->
    <div id="toast" class="toast px-6 py-4 rounded-2xl shadow-2xl text-white font-bold text-base max-w-md text-center"></div>

    <!-- Navigation Header -->
    <header id="navbar" class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-gray-100 shadow-sm transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Brand Logo & Title -->
                <a href="index.php" class="flex-shrink-0 flex items-center gap-3">
                    <img src="1000443927.png" alt="شعار خدماتي" class="h-12 sm:h-14 w-auto object-contain drop-shadow-md" onerror="this.src='https://placehold.co/150x60/0A3366/FFF?text=Khadamati'">
                    <div>
                        <h1 class="text-base sm:text-xl font-black text-primary leading-tight">خدماتي</h1>
                        <p class="text-[10px] sm:text-xs text-secondary font-bold">للحـلـول الإلكتـرونـيـة</p>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden lg:flex items-center gap-6">
                    <a href="index.php" class="text-sm font-bold transition <?php echo $currentFile === 'index.php' ? 'text-secondary font-extrabold' : 'text-gray-700 hover:text-secondary'; ?>">
                        الرئيسية
                    </a>
                    <a href="store.php" class="text-sm font-bold transition flex items-center gap-1.5 <?php echo $currentFile === 'store.php' ? 'text-secondary font-extrabold' : 'text-gray-700 hover:text-secondary'; ?>">
                        <i class="fas fa-store text-secondary text-xs"></i> متجر الاشتراكات
                    </a>
                    <a href="index.php#crypto" class="text-sm font-bold text-gray-700 hover:text-secondary transition flex items-center gap-1.5">
                        <i class="fas fa-coins text-secondary text-xs"></i> أسعار العملات
                    </a>
                    <a href="index.php#projects" class="text-sm font-bold text-gray-700 hover:text-secondary transition">
                        أعمالنا
                    </a>
                    <a href="app.php" class="text-sm font-bold text-gray-700 hover:text-secondary transition flex items-center gap-1 text-blue-900">
                        <i class="fas fa-mobile-alt text-xs text-secondary"></i> تطبيق UOHS
                    </a>
                </nav>

                <!-- Action Buttons -->
                <div class="hidden lg:flex items-center gap-3">
                    <button onclick="openTrackingModal()" type="button" class="text-amber-800 bg-amber-50 hover:bg-amber-100 px-4 py-2 rounded-full font-bold transition text-xs flex items-center gap-2 border border-amber-200 shadow-sm">
                        <i class="fas fa-search text-amber-600"></i> تتبع طلبك
                    </button>
                    <a href="store.php" class="bg-gradient-to-r from-primary to-secondary text-white px-5 py-2.5 rounded-full font-bold hover:shadow-lg hover:scale-105 transition-all text-xs flex items-center gap-2">
                        <i class="fas fa-shopping-bag"></i> تصفح الخدمات
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="lg:hidden flex items-center gap-2">
                    <button onclick="openTrackingModal()" type="button" class="p-2 text-amber-700 bg-amber-50 rounded-xl text-xs font-bold border border-amber-200">
                        <i class="fas fa-search"></i>
                    </button>
                    <button id="mobile-menu-btn" onclick="toggleMobileNavbar()" class="p-2.5 text-primary hover:text-secondary focus:outline-none bg-gray-100 rounded-xl">
                        <i class="fas fa-bars text-xl" id="mobile-menu-icon"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu Dropdown -->
        <div id="mobile-navbar" class="hidden lg:hidden bg-white border-t border-gray-100 shadow-xl transition-all duration-300">
            <div class="px-4 py-4 space-y-2">
                <a href="index.php" class="block px-4 py-2.5 rounded-xl font-bold text-gray-800 hover:bg-gray-50 hover:text-secondary">
                    <i class="fas fa-home ml-2 text-secondary"></i> الرئيسية
                </a>
                <a href="store.php" class="block px-4 py-2.5 rounded-xl font-bold text-gray-800 hover:bg-gray-50 hover:text-secondary">
                    <i class="fas fa-store ml-2 text-secondary"></i> المتجر والخدمات الرقمية
                </a>
                <a href="javascript:void(0)" onclick="openTrackingModal()" class="block px-4 py-2.5 rounded-xl font-bold text-amber-800 bg-amber-50">
                    <i class="fas fa-search ml-2 text-amber-600"></i> تتبع حالة طلبك
                </a>
                <a href="index.php#crypto" class="block px-4 py-2.5 rounded-xl font-bold text-gray-800 hover:bg-gray-50">
                    <i class="fas fa-coins ml-2 text-secondary"></i> أسعار العملات المشفرة
                </a>
                <a href="app.php" class="block px-4 py-2.5 rounded-xl font-bold text-blue-900 bg-blue-50/50">
                    <i class="fas fa-mobile-alt ml-2 text-secondary"></i> تطبيق UOHS
                </a>
                <a href="index.php#contact" class="block text-center mt-2 bg-gradient-to-r from-primary to-secondary text-white py-3 rounded-xl font-bold">
                    تواصل معنا / طلب خاص
                </a>
            </div>
        </div>
    </header>
    <script>
        function toggleMobileNavbar() {
            const menu = document.getElementById('mobile-navbar');
            const icon = document.getElementById('mobile-menu-icon');
            if (menu) {
                menu.classList.toggle('hidden');
                if (icon) {
                    icon.className = menu.classList.contains('hidden') ? 'fas fa-bars text-xl' : 'fas fa-times text-xl';
                }
            }
        }
    </script>
