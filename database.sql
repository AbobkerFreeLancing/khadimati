-- قاعدة بيانات خدماتي للحلول الإلكترونية
-- Khadamati Solutions Database Schema

CREATE DATABASE IF NOT EXISTS khadamati CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE khadamati;

-- ============================================
-- جدول المشرفين (Admins)
-- ============================================
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role ENUM('super_admin', 'admin') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- حساب المشرف الافتراضي (كلمة المرور: admin123)
-- يمكن تغييرها لاحقاً من لوحة التحكم
INSERT INTO admins (username, password, full_name, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'المشرف الرئيسي', 'admin@khadamati.com', 'super_admin');

-- ============================================
-- جدول المشاريع (Projects)
-- ============================================
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(100) NOT NULL,
    image VARCHAR(500) DEFAULT NULL,
    link VARCHAR(500) DEFAULT NULL,
    status ENUM('active', 'hidden') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- بيانات تجريبية للمشاريع
INSERT INTO projects (title, description, category, image, link, status) VALUES
('تطبيق "سوق كوم"', 'متجر إلكتروني متكامل يدعم طرق دفع متعددة وتتبع الشحنات.', 'تطبيق جوال', 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&q=80&w=800', '#', 'active'),
('نظام إدارة الموارد', 'لوحة تحكم شاملة لإدارة شؤون الموظفين، المحاسبة والمخازن.', 'نظام ويب ERP', 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=800', '#', 'active'),
('منصة "أكاديميتي"', 'منصة تعليمية للتعليم عن بعد تحتوي على كورسات، اختبارات وشهادات.', 'موقع ويب', 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&q=80&w=800', '#', 'active');

-- ============================================
-- جدول الإعلانات (Ads)
-- ============================================
CREATE TABLE IF NOT EXISTS ads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(500) DEFAULT NULL,
    button_text VARCHAR(100) DEFAULT 'اعرف المزيد',
    button_link VARCHAR(500) DEFAULT '#',
    position ENUM('hero', 'about', 'services', 'projects', 'contact', 'footer') DEFAULT 'hero',
    status ENUM('active', 'hidden') DEFAULT 'active',
    start_date DATE DEFAULT NULL,
    end_date DATE DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- جدول الرسائل/الطلبات/الشكاوي (Contacts)
-- ============================================
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    service_type VARCHAR(100) DEFAULT 'أخرى',
    message TEXT NOT NULL,
    type ENUM('request', 'suggestion', 'complaint', 'general') DEFAULT 'general',
    status ENUM('new', 'read', 'replied', 'closed') DEFAULT 'new',
    admin_reply TEXT DEFAULT NULL,
    replied_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- جدول النشرة البريدية (Newsletter)
-- ============================================
CREATE TABLE IF NOT EXISTS newsletter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- جدول فئات الاشتراكات (Subscription Categories)
-- ============================================
CREATE TABLE IF NOT EXISTS subscription_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    icon VARCHAR(100) DEFAULT 'fa-box',
    slug VARCHAR(100) NOT NULL UNIQUE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO subscription_categories (id, name, icon, slug, sort_order) VALUES
(1, 'الذكاء الاصطناعي', 'fa-robot', 'ai', 1),
(2, 'دفع وشحن الألعاب', 'fa-gamepad', 'gaming', 2),
(3, 'استضافات وسيرفرات', 'fa-server', 'hosting', 3),
(4, 'بطاقات وحسابات رقمية', 'fa-id-card', 'digital-cards', 4)
ON DUPLICATE KEY UPDATE name=VALUES(name);

-- ============================================
-- جدول الاشتراكات والخدمات الرقمية (Subscriptions)
-- ============================================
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

-- بيانات أولية للاشتراكات والخدمات
INSERT INTO subscriptions (category_id, title, description, price_sdg, price_usd, duration, image, badge, is_available, status, features) VALUES
(1, 'اشتراك ChatGPT Plus (GPT-4o)', 'وصول غير محدود لنماذج GPT-4o والتوليد السريع وسرعة استجابة فائقة مع إمكانية إنشاء مخصصات.', 55000.00, 20.00, 'شهري', 'https://images.unsplash.com/photo-1677442136019-21780efad99a?auto=format&fit=crop&q=80&w=600', 'الأكثر طلباً', 1, 'active', 'وصول لـ GPT-4o,توليد صور DALL-E 3,تحليل البيانات,تسليم فوري'),
(1, 'اشتراك Midjourney Pro', 'توليد أبعاد صور فائقة الدقة بالذكاء الاصطناعي مع إمكانية وضع الوضع السريع للأنيميشن والفن.', 82000.00, 30.00, 'شهري', 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&q=80&w=600', 'احترافي', 1, 'active', 'توليد صور غير محدود,حقوق استغلال تجاري,Fast Generation,وضع التخفي'),
(1, 'اشتراك Claude Pro (Anthropic)', 'تفكير منطقي معقد، تحليل مستندات برمجية وقدرة عالية جداً على كتابة المقالات والأكواد.', 55000.00, 20.00, 'شهري', 'https://images.unsplash.com/photo-1620712943543-bcc4688e7485?auto=format&fit=crop&q=80&w=600', 'مميز', 1, 'active', 'معالجة ملفات ضخمة,Claude 3.5 Sonnet,استجابة فائقة,دعم اللغة العربية'),
(2, 'شحن ببجي PUBG Mobile (660 UC)', 'شحن فوري عن طريق الأيدي (Player ID) لحسابك مباشرة خلال دقائق معدودة.', 32000.00, 11.50, 'تعبئة فورية', 'https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&q=80&w=600', 'شحن فوري', 1, 'active', 'شحن رسمي 100%,تفعيل السيزون,تسليم في 5 دقائق,ضمان كامل'),
(2, 'بطاقة بلايستيشن PlayStation Store ($50)', 'بطاقة شحن رصيد للمتجر الأمريكي أو السعودي لشراء الألعاب والاشتراكات.', 135000.00, 50.00, 'كود رقمي', 'https://images.unsplash.com/photo-1606813907291-d86efa9b94db?auto=format&fit=crop&q=80&w=600', 'بطاقة رقمية', 1, 'active', 'كود رقمي فور الدفع,مقبول في الستور,صالح لجميع الألعاب,تسليم آمن'),
(2, 'شحن جواهر فري فاير Free Fire (1080 Diamond)', 'تزويد حسابك بـ 1080 جوهرة فري فاير مع بونص جوائز إضافية.', 28000.00, 10.00, 'تعبئة فورية', 'https://images.unsplash.com/photo-1538481199705-c710c4e965fc?auto=format&fit=crop&q=80&w=600', 'عرض خاص', 1, 'active', 'شحن عن طريق ID,بونص هدايا,تفعيل فوري,ضمان سلامة الحساب'),
(3, 'استضافة Hostinger Web Premium', 'استضافة مواقع احترافية تتسع لـ 100 موقع مع دومين مجاني وشهادات SSL مدى الحياة.', 160000.00, 60.00, 'سنوي', 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&q=80&w=600', 'توفير 60%', 1, 'active', 'دومين مجاني .com,سعة 100GB NVMe,بريد إلكتروني مجاني,SSL مدى الحياة'),
(3, 'سيرفر VPS سحابي (DigitalOcean / Linode)', 'سيرفر خاص عالي الأداء مع 2 vCPU و 4GB RAM وحركة مرور غير محدودة.', 95000.00, 35.00, 'شهري', 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&q=80&w=600', 'للمطورين', 1, 'active', 'تحكم كامل Root,ذاكرة 4GB RAM,قرص 80GB SSD,دعم جميع أنظمة Linux');

-- ============================================
-- جدول أسعار العملات المشفرة مقابل الجنيه السوداني (Crypto Rates to SDG)
-- ============================================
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

-- بيانات أولية لأسعار العملات المشفرة مقابل الجنيه السوداني
INSERT INTO crypto_rates (symbol, name_ar, buy_rate_sdg, sell_rate_sdg, change_24h, icon, status) VALUES
('USDT', 'تيذر (Tether USDT)', 2720.00, 2760.00, 0.45, 'fa-dollar-sign', 'active'),
('BTC', 'بيتكوين (Bitcoin)', 175000000.00, 178500000.00, 1.82, 'fa-bitcoin', 'active'),
('ETH', 'إيثريوم (Ethereum)', 8900000.00, 9150000.00, -0.65, 'fa-ethereum', 'active'),
('BNB', 'باينانس كوين (BNB)', 1580000.00, 1630000.00, 0.95, 'fa-coins', 'active'),
('TRX', 'ترون (TRON TRX)', 380.00, 395.00, 1.10, 'fa-gem', 'active')
ON DUPLICATE KEY UPDATE buy_rate_sdg=VALUES(buy_rate_sdg), sell_rate_sdg=VALUES(sell_rate_sdg);

-- ============================================
-- جدول طلبات الخدمات والاشتراكات والعملات (Service Orders)
-- ============================================
CREATE TABLE IF NOT EXISTS service_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_type ENUM('subscription', 'crypto_buy', 'crypto_sell') NOT NULL,
    item_name VARCHAR(255) NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    account_email VARCHAR(255) DEFAULT NULL,
    account_password VARCHAR(255) DEFAULT NULL,
    has_2fa ENUM('yes', 'no', 'not_applicable') DEFAULT 'no',
    two_factor_code TEXT DEFAULT NULL,
    amount_sdg DECIMAL(12,2) NOT NULL,
    crypto_amount DECIMAL(18,6) DEFAULT NULL,
    notes TEXT DEFAULT NULL,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

