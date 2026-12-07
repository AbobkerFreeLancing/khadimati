<?php
session_start();

// ============================================
// ملف إعدادات المشروع والاتصال بقاعدة البيانات
// ============================================

// تعطيل عرض الأخطاء في الإنتاج (قم بتفعيلها أثناء التطوير)
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');        // غيرها إذا كان لديك كلمة مرور لـ MySQL
define('DB_NAME', 'khadamati');

define('SITE_NAME', 'خدماتي للحلول الإلكترونية');
define('SITE_URL', 'http://localhost/khadimati/%D8%AE%D8%AF%D9%85%D8%A7%D8%AA%D9%8A');
define('ADMIN_URL', SITE_URL . '/admin');

// إنشاء مجلدات التخزين والرفع إذا لم تكن موجودة
if (!is_dir(__DIR__ . '/uploads/receipts')) {
    @mkdir(__DIR__ . '/uploads/receipts', 0777, true);
}

// الاتصال بقاعدة البيانات باستخدام PDO
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
    // إنشاء الجداول تلقائياً في حال عدم وجودها
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS subscription_categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            icon VARCHAR(100) DEFAULT 'fa-box',
            slug VARCHAR(100) NOT NULL UNIQUE,
            sort_order INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

        CREATE TABLE IF NOT EXISTS subscriptions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            category_id INT NOT NULL,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            price_sdg DECIMAL(12,2) NOT NULL,
            price_usd DECIMAL(10,2) DEFAULT NULL,
            duration VARCHAR(50) DEFAULT 'شهري',
            image VARCHAR(500) DEFAULT NULL,
            badge VARCHAR(50) DEFAULT NULL,
            is_available TINYINT(1) DEFAULT 1,
            status ENUM('active', 'hidden') DEFAULT 'active',
            features TEXT DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (category_id) REFERENCES subscription_categories(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

        CREATE TABLE IF NOT EXISTS crypto_rates (
            id INT AUTO_INCREMENT PRIMARY KEY,
            symbol VARCHAR(20) NOT NULL UNIQUE,
            name_ar VARCHAR(100) NOT NULL,
            buy_rate_sdg DECIMAL(12,2) NOT NULL,
            sell_rate_sdg DECIMAL(12,2) NOT NULL,
            change_24h DECIMAL(5,2) DEFAULT 0.00,
            icon VARCHAR(100) DEFAULT 'fa-coins',
            status ENUM('active', 'hidden') DEFAULT 'active',
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

        CREATE TABLE IF NOT EXISTS service_orders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            order_number VARCHAR(50) DEFAULT NULL,
            order_type ENUM('subscription', 'crypto_buy', 'crypto_sell') NOT NULL,
            item_name VARCHAR(255) NOT NULL,
            customer_name VARCHAR(100) NOT NULL,
            customer_phone VARCHAR(20) NOT NULL,
            account_email VARCHAR(255) DEFAULT NULL,
            account_password VARCHAR(255) DEFAULT NULL,
            has_2fa ENUM('yes', 'no', 'not_applicable') DEFAULT 'no',
            two_factor_code TEXT DEFAULT NULL,
            payment_method VARCHAR(100) DEFAULT NULL,
            transaction_number VARCHAR(100) DEFAULT NULL,
            payment_receipt VARCHAR(500) DEFAULT NULL,
            rejection_reason TEXT DEFAULT NULL,
            amount_sdg DECIMAL(12,2) NOT NULL,
            crypto_amount DECIMAL(18,6) DEFAULT NULL,
            notes TEXT DEFAULT NULL,
            status ENUM('pending', 'on_hold_2fa', 'completed', 'rejected', 'cancelled') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

        CREATE TABLE IF NOT EXISTS payment_methods (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            account_number VARCHAR(100) NOT NULL,
            account_name VARCHAR(100) DEFAULT NULL,
            instructions TEXT DEFAULT NULL,
            status ENUM('active', 'hidden') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

        CREATE TABLE IF NOT EXISTS subscription_offers (
            id INT AUTO_INCREMENT PRIMARY KEY,
            subscription_id INT NOT NULL,
            title VARCHAR(150) NOT NULL,
            price_sdg DECIMAL(12,2) NOT NULL,
            price_usd DECIMAL(10,2) DEFAULT NULL,
            duration VARCHAR(50) DEFAULT 'شهري',
            badge VARCHAR(50) DEFAULT NULL,
            features TEXT DEFAULT NULL,
            status ENUM('active', 'hidden') DEFAULT 'active',
            FOREIGN KEY (subscription_id) REFERENCES subscriptions(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    // تعديل جدول الطلبات والمنتجات والعروض في حال وجودها مسبقاً
    try { $pdo->exec("ALTER TABLE service_orders ADD COLUMN order_number VARCHAR(50) DEFAULT NULL"); } catch (PDOException $e) {}
    try { $pdo->exec("ALTER TABLE service_orders ADD COLUMN account_email VARCHAR(255) DEFAULT NULL"); } catch (PDOException $e) {}
    try { $pdo->exec("ALTER TABLE service_orders ADD COLUMN account_password VARCHAR(255) DEFAULT NULL"); } catch (PDOException $e) {}
    try { $pdo->exec("ALTER TABLE service_orders ADD COLUMN has_2fa ENUM('yes', 'no', 'not_applicable') DEFAULT 'no'"); } catch (PDOException $e) {}
    try { $pdo->exec("ALTER TABLE service_orders ADD COLUMN two_factor_code TEXT DEFAULT NULL"); } catch (PDOException $e) {}
    try { $pdo->exec("ALTER TABLE service_orders ADD COLUMN payment_method VARCHAR(100) DEFAULT NULL"); } catch (PDOException $e) {}
    try { $pdo->exec("ALTER TABLE service_orders ADD COLUMN transaction_number VARCHAR(100) DEFAULT NULL"); } catch (PDOException $e) {}
    try { $pdo->exec("ALTER TABLE service_orders ADD COLUMN payment_receipt VARCHAR(500) DEFAULT NULL"); } catch (PDOException $e) {}
    try { $pdo->exec("ALTER TABLE service_orders ADD COLUMN rejection_reason TEXT DEFAULT NULL"); } catch (PDOException $e) {}
    try { $pdo->exec("ALTER TABLE service_orders MODIFY COLUMN status ENUM('pending', 'on_hold_2fa', 'completed', 'rejected', 'cancelled') DEFAULT 'pending'"); } catch (PDOException $e) {}

    // أعمدة إخفاء/إظهار سعر الدولار والضريبة المضافة
    try { $pdo->exec("ALTER TABLE subscriptions ADD COLUMN show_usd_price ENUM('yes', 'no') DEFAULT 'yes'"); } catch (PDOException $e) {}
    try { $pdo->exec("ALTER TABLE subscriptions ADD COLUMN tax_percent DECIMAL(5,2) DEFAULT 0.00"); } catch (PDOException $e) {}
    try { $pdo->exec("ALTER TABLE subscription_offers ADD COLUMN show_usd_price ENUM('yes', 'no') DEFAULT 'yes'"); } catch (PDOException $e) {}
    try { $pdo->exec("ALTER TABLE subscription_offers ADD COLUMN tax_percent DECIMAL(5,2) DEFAULT 0.00"); } catch (PDOException $e) {}

    // أعمدة دورة الطلب المالية والتنفيذية والأدوار وحالة الحساب
    try { $pdo->exec("ALTER TABLE admins MODIFY COLUMN role ENUM('super_admin', 'admin', 'support', 'financial', 'executor') DEFAULT 'admin'"); } catch (PDOException $e) {}
    try { $pdo->exec("ALTER TABLE admins ADD COLUMN status ENUM('active', 'suspended') DEFAULT 'active'"); } catch (PDOException $e) {}
    try { $pdo->exec("ALTER TABLE service_orders ADD COLUMN payment_status ENUM('unpaid', 'confirmed', 'rejected') DEFAULT 'unpaid'"); } catch (PDOException $e) {}
    try { $pdo->exec("ALTER TABLE service_orders ADD COLUMN payment_verified_by VARCHAR(100) DEFAULT NULL"); } catch (PDOException $e) {}
    try { $pdo->exec("ALTER TABLE service_orders ADD COLUMN executed_by VARCHAR(100) DEFAULT NULL"); } catch (PDOException $e) {}

    // زرع حسابات الدفع المتاحة افتراضياً إذا كان الجدول فارغاً
    $pmCheck = $pdo->query("SELECT COUNT(*) FROM payment_methods")->fetchColumn();
    if ($pmCheck == 0) {
        $pdo->exec("
            INSERT INTO payment_methods (name, account_number, account_name, instructions, status) VALUES
            ('بنكك (بنك الخرطوم)', '2548963', 'خدماتي للحلول الرقمية', 'يرجى تحويل المبلغ وحفظ رقم العملية وإرفاق الإشعار.', 'active'),
            ('أوكاش (O-Cash)', '0912345678', 'خدماتي ستور', 'تحويل عبر تطبيق أوكاش مع إرفاق رقم العملية.', 'active'),
            ('USDT (TRC20)', 'TYu9xK8...xP2qZ', 'Khadamati Wallet', 'تحويل USDT عبر شبكة TRON TRC20.', 'active');
        ");
    }

    // زرع عروض المنتجات افتراضياً إذا كان الجدول فارغاً
    $offCheck = $pdo->query("SELECT COUNT(*) FROM subscription_offers")->fetchColumn();
    if ($offCheck == 0) {
        // فحص وجود اشتراكات
        $sub1 = $pdo->query("SELECT id FROM subscriptions WHERE title LIKE '%ChatGPT%' LIMIT 1")->fetchColumn();
        if ($sub1) {
            $pdo->exec("
                INSERT INTO subscription_offers (subscription_id, title, price_sdg, price_usd, duration, badge, features) VALUES
                ($sub1, 'حساب عادي (Shared Access)', 35000.00, 13.00, 'شهري', 'توفير ممتاز', 'وصول لـ GPT-4o,توليد صور,دعم فني'),
                ($sub1, 'حساب Plus برو خاص (Private Account)', 55000.00, 20.00, 'شهري', 'الأكثر طلباً', 'حساب خاص بالكامل,GPT-4o غير محدود,DALL-E 3,أولوية السرعة'),
                ($sub1, 'اشتراك المخصص (Custom Business)', 95000.00, 35.00, 'شهري', 'مؤسسات', 'دعم مخصص,فريق عمل كامل,أمان عالي');
            ");
        }

        $sub2 = $pdo->query("SELECT id FROM subscriptions WHERE title LIKE '%ببجي%' OR title LIKE '%PUBG%' LIMIT 1")->fetchColumn();
        if ($sub2) {
            $pdo->exec("
                INSERT INTO subscription_offers (subscription_id, title, price_sdg, price_usd, duration, badge, features) VALUES
                ($sub2, 'باقة 325 UC', 16000.00, 6.00, 'تعبئة فورية', 'اقتصادي', 'شحن رسمي عن طريق ID,تفعيل سريع'),
                ($sub2, 'باقة 660 UC (شحن السيزون)', 32000.00, 11.50, 'تعبئة فورية', 'الأكثر مبيعاً', 'شحن رسمي 100%,تفعيل المود السيزون,تسليم 5 دقائق'),
                ($sub2, 'باقة 1800 UC (باقة المحترفين)', 85000.00, 30.00, 'تعبئة فورية', 'بونص مجاني', 'بونص UC إضافي,تفعيل فوري');
            ");
        }
    }

    // زرع البيانات الإفتراضية للفئات إذا كانت فارغة
    $catCheck = $pdo->query("SELECT COUNT(*) FROM subscription_categories")->fetchColumn();
    if ($catCheck == 0) {
        $pdo->exec("
            INSERT INTO subscription_categories (id, name, icon, slug, sort_order) VALUES
            (1, 'الذكاء الاصطناعي', 'fa-robot', 'ai', 1),
            (2, 'دفع وشحن الألعاب', 'fa-gamepad', 'gaming', 2),
            (3, 'استضافات وسيرفرات', 'fa-server', 'hosting', 3),
            (4, 'بطاقات وحسابات رقمية', 'fa-id-card', 'digital-cards', 4);

            INSERT INTO subscriptions (category_id, title, description, price_sdg, price_usd, duration, image, badge, is_available, status, features) VALUES
            (1, 'اشتراك ChatGPT Plus (GPT-4o)', 'وصول غير محدود لنماذج GPT-4o والتوليد السريع وسرعة استجابة فائقة مع إمكانية إنشاء مخصصات.', 55000.00, 20.00, 'شهري', 'https://images.unsplash.com/photo-1677442136019-21780efad99a?auto=format&fit=crop&q=80&w=600', 'الأكثر طلباً', 1, 'active', 'وصول لـ GPT-4o,توليد صور DALL-E 3,تحليل البيانات,تسليم فوري'),
            (1, 'اشتراك Midjourney Pro', 'توليد أبعاد صور فائقة الدقة بالذكاء الاصطناعي مع إمكانية وضع الوضع السريع للأنيميشن والفن.', 82000.00, 30.00, 'شهري', 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&q=80&w=600', 'احترافي', 1, 'active', 'توليد صور غير محدود,حقوق استغلال تجاري,Fast Generation,وضع التخفي'),
            (1, 'اشتراك Claude Pro (Anthropic)', 'تفكير منطقي معقد، تحليل مستندات برمجية وقدرة عالية جداً على كتابة المقالات والأكواد.', 55000.00, 20.00, 'شهري', 'https://images.unsplash.com/photo-1620712943543-bcc4688e7485?auto=format&fit=crop&q=80&w=600', 'مميز', 1, 'active', 'معالجة ملفات ضخمة,Claude 3.5 Sonnet,استجابة فائقة,دعم اللغة العربية'),
            (2, 'شحن ببجي PUBG Mobile (660 UC)', 'شحن فوري عن طريق الأيدي (Player ID) لحسابك مباشرة خلال دقائق معدودة.', 32000.00, 11.50, 'تعبئة فورية', 'https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&q=80&w=600', 'شحن فوري', 1, 'active', 'شحن رسمي 100%,تفعيل السيزون,تسليم في 5 دقائق,ضمان كامل'),
            (2, 'بطاقة بلايستيشن PlayStation Store ($50)', 'بطاقة شحن رصيد للمتجر الأمريكي أو السعودي لشراء الألعاب والاشتراكات.', 135000.00, 50.00, 'كود رقمي', 'https://images.unsplash.com/photo-1606813907291-d86efa9b94db?auto=format&fit=crop&q=80&w=600', 'بطاقة رقمية', 1, 'active', 'كود رقمي فور الدفع,مقبول في الستور,صالح لجميع الألعاب,تسليم آمن'),
            (2, 'شحن جواهر فري فاير Free Fire (1080 Diamond)', 'تزويد حسابك بـ 1080 جوهرة فري فاير مع بونص جوائز إضافية.', 28000.00, 10.00, 'تعبئة فورية', 'https://images.unsplash.com/photo-1538481199705-c710c4e965fc?auto=format&fit=crop&q=80&w=600', 'عرض خاص', 1, 'active', 'شحن عن طريق ID,بونص هدايا,تفعيل فوري,ضمان سلامة الحساب'),
            (3, 'استضافة Hostinger Web Premium', 'استضافة مواقع احترافية تتسع لـ 100 موقع مع دومين مجاني وشهادات SSL مدى الحياة.', 160000.00, 60.00, 'سنوي', 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&q=80&w=600', 'توفير 60%', 1, 'active', 'دومين مجاني .com,سعة 100GB NVMe,بريد إلكتروني مجاني,SSL مدى الحياة'),
            (3, 'سيرفر VPS سحابي (DigitalOcean / Linode)', 'سيرفر خاص عالي الأداء مع 2 vCPU و 4GB RAM وحركة مرور غير محدودة.', 95000.00, 35.00, 'شهري', 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&q=80&w=600', 'للمطورين', 1, 'active', 'تحكم كامل Root,ذاكرة 4GB RAM,قرص 80GB SSD,دعم جميع أنظمة Linux');
        ");
    }

    $cryptoCheck = $pdo->query("SELECT COUNT(*) FROM crypto_rates")->fetchColumn();
    if ($cryptoCheck == 0) {
        $pdo->exec("
            INSERT INTO crypto_rates (symbol, name_ar, buy_rate_sdg, sell_rate_sdg, change_24h, icon, status) VALUES
            ('USDT', 'تيذر (Tether USDT)', 2720.00, 2760.00, 0.45, 'fa-dollar-sign', 'active'),
            ('BTC', 'بيتكوين (Bitcoin)', 175000000.00, 178500000.00, 1.82, 'fa-bitcoin', 'active'),
            ('ETH', 'إيثريوم (Ethereum)', 8900000.00, 9150000.00, -0.65, 'fa-ethereum', 'active'),
            ('BNB', 'باينانس كوين (BNB)', 1580000.00, 1630000.00, 0.95, 'fa-coins', 'active'),
            ('TRX', 'ترون (TRON TRX)', 380.00, 395.00, 1.10, 'fa-gem', 'active');
        ");
    }
} catch (PDOException $e) {
    die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
}

// دالة مساعدة لتنظيف المدخلات
function clean($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// دالة التحقق من تسجيل دخول المشرف
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_role']);
}

// دالة إعادة التوجيه
function redirect($url) {
    header("Location: $url");
    exit;
}

// دالة عرض رسائل التنبيه
function showAlert($message, $type = 'success') {
    $colors = [
        'success' => 'bg-green-100 text-green-800 border-green-300',
        'error' => 'bg-red-100 text-red-800 border-red-300',
        'warning' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
        'info' => 'bg-blue-100 text-blue-800 border-blue-300',
    ];
    $color = $colors[$type] ?? $colors['info'];
    return '<div class="' . $color . ' px-4 py-3 rounded-lg border mb-4">' . clean($message) . '</div>';
}

// دالة فحص صلاحية المستخدَم للدور
function hasRole($allowedRoles) {
    if (!isAdminLoggedIn()) return false;
    $userRole = $_SESSION['admin_role'] ?? '';
    if ($userRole === 'super_admin') return true; // مدير النظام له كل الصلاحيات
    if (is_array($allowedRoles)) {
        return in_array($userRole, $allowedRoles);
    }
    return $userRole === $allowedRoles;
}

// دالة حماية الصفحة وتوجيه التنبيه إذا كان غير مصرح له
function checkRole($allowedRoles) {
    if (!isAdminLoggedIn()) {
        header("Location: login.php");
        exit;
    }
    if (!hasRole($allowedRoles)) {
        $_SESSION['flash_error'] = 'عذراً، ليس لديك الصلاحية المطلوبة للوصول لهذه الصفحة.';
        header("Location: dashboard.php");
        exit;
    }
}

// دالة الحصول على مسمى الشارة بالعربي للدور
function getRoleBadge($role) {
    $rolesMap = [
        'super_admin' => ['label' => 'مدير النظام', 'color' => 'bg-purple-50 text-purple-700 border-purple-200', 'icon' => 'fa-crown'],
        'admin'       => ['label' => 'مشرف عام', 'color' => 'bg-indigo-50 text-indigo-700 border-indigo-200', 'icon' => 'fa-user-gear'],
        'support'     => ['label' => 'الدعم الفني', 'color' => 'bg-sky-50 text-sky-700 border-sky-200', 'icon' => 'fa-headset'],
        'financial'   => ['label' => 'المسؤول المالي', 'color' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'icon' => 'fa-file-invoice-dollar'],
        'executor'    => ['label' => 'مستخدم التنفيذ', 'color' => 'bg-amber-50 text-amber-700 border-amber-200', 'icon' => 'fa-bolt'],
    ];
    $info = $rolesMap[$role] ?? ['label' => $role, 'color' => 'bg-gray-100 text-gray-700 border-gray-200', 'icon' => 'fa-user'];
    return '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-bold border whitespace-nowrap ' . $info['color'] . '"><i class="fas ' . $info['icon'] . ' text-[10px]"></i> ' . $info['label'] . '</span>';
}

// دالة الحصول على شارة حالة الحساب (نشط / موقوف)
function getAdminStatusBadge($status) {
    if ($status === 'suspended') {
        return '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200 whitespace-nowrap"><i class="fas fa-ban text-[9px]"></i> موقوف</span>';
    }
    return '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap"><i class="fas fa-check-circle text-[9px]"></i> نشط</span>';
}
?>