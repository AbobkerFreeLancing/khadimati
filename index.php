<?php
require_once 'config.php';

// جلب المشاريع النشطة من قاعدة البيانات
$projects = [];
try {
    $stmt = $pdo->query("SELECT * FROM projects WHERE status = 'active' ORDER BY created_at DESC");
    $projects = $stmt->fetchAll();
} catch (PDOException $e) {
    // سيتم استخدام المشاريع الافتراضية
}

// جلب الإعلانات النشطة
$ads = [];
try {
    $stmt = $pdo->query("SELECT * FROM ads WHERE status = 'active' AND (end_date IS NULL OR end_date >= CURDATE()) ORDER BY created_at DESC");
    $ads = $stmt->fetchAll();
} catch (PDOException $e) {
    // تجاهل الخطأ
}

// جلب أسعار العملات المشفرة النشطة
$cryptoRates = [];
try {
    $stmt = $pdo->query("SELECT * FROM crypto_rates WHERE status = 'active' ORDER BY id ASC");
    $cryptoRates = $stmt->fetchAll();
} catch (PDOException $e) {}

// جلب وسائل وحسابات الدفع المتاحة
$paymentMethods = [];
try {
    $stmt = $pdo->query("SELECT * FROM payment_methods WHERE status = 'active' ORDER BY id ASC");
    $paymentMethods = $stmt->fetchAll();
} catch (PDOException $e) {}

// جلب فئات والاشتراكات النشطة وعروض كل منتج
$categories = [];
$subscriptions = [];
$offersBySub = [];
try {
    $stmt = $pdo->query("SELECT * FROM subscription_categories ORDER BY sort_order ASC");
    $categories = $stmt->fetchAll();

    $stmt = $pdo->query("SELECT s.*, c.name as category_name, c.slug as category_slug FROM subscriptions s JOIN subscription_categories c ON s.category_id = c.id WHERE s.status = 'active' ORDER BY s.id DESC");
    $subscriptions = $stmt->fetchAll();

    $stmt = $pdo->query("SELECT * FROM subscription_offers WHERE status = 'active' ORDER BY price_sdg ASC");
    $allOffers = $stmt->fetchAll();
    foreach ($allOffers as $off) {
        $offersBySub[$off['subscription_id']][] = $off;
    }
} catch (PDOException $e) {}

// إذا لم تكن هناك مشاريع، استخدم المشاريع الافتراضية
$defaultProjects = [
    ['title' => 'تطبيق "سوق كوم"', 'description' => 'متجر إلكتروني متكامل يدعم طرق دفع متعددة وتتبع الشحنات.', 'category' => 'تطبيق جوال', 'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&q=80&w=800', 'link' => '#'],
    ['title' => 'نظام إدارة الموارد', 'description' => 'لوحة تحكم شاملة لإدارة شؤون الموظفين، المحاسبة والمخازن.', 'category' => 'نظام ويب ERP', 'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=800', 'link' => '#'],
    ['title' => 'منصة "أكاديميتي"', 'description' => 'منصة تعليمية للتعليم عن بعد تحتوي على كورسات، اختبارات وشهادات.', 'category' => 'موقع ويب', 'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&q=80&w=800', 'link' => '#'],
];

if (empty($projects)) {
    $projects = $defaultProjects;
}
$pageTitle = 'الرئيسية | متجر والحلول الإلكترونية';
require_once 'includes/header.php';
?>

    <!-- Hero Section -->
    <section id="home" class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden hero-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="text-center lg:text-right reveal active">
                    <span class="inline-block py-1 px-3 rounded-full bg-blue-100 text-primary font-bold text-sm mb-4 border border-blue-200">
                        <i class="fas fa-rocket ml-2 text-secondary"></i> الابتكار يقود المستقبل
                    </span>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight mb-6">
                        نبتكر <span class="text-gradient">حلولاً إلكترونية</span> لنجاح وتطور أعمالك
                    </h1>
                    <p class="text-lg text-gray-600 mb-8 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                        في "<?php echo SITE_NAME; ?>"، نحول أفكارك إلى واقع رقمي من خلال تطوير تطبيقات الويب والجوال بأحدث التقنيات وبأعلى معايير الجودة وتجربة المستخدم.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="#projects" class="bg-primary hover:bg-secondary text-white px-8 py-3 rounded-full font-bold shadow-lg transition-all transform hover:-translate-y-1 text-center">تصفح أعمالنا</a>
                        <a href="#contact" class="bg-white text-primary border-2 border-primary hover:bg-blue-50 px-8 py-3 rounded-full font-bold transition-all text-center">استشارة مجانية</a>
                    </div>
                </div>
                <div class="relative hidden lg:block floating reveal active">
                    <div class="relative w-full aspect-square max-w-md mx-auto">
                        <div class="absolute inset-0 bg-gradient-to-tr from-primary to-secondary rounded-full opacity-20 blur-3xl"></div>
                        <img src="1000443927.png" alt="Khadamati Tech" class="relative z-10 w-full h-full object-contain p-8 drop-shadow-2xl" onerror="this.src='https://placehold.co/500x500/transparent/0A3366?text=Technology+Graphic'">
                        <div class="absolute top-10 right-10 bg-white p-3 rounded-xl shadow-lg flex items-center gap-3 animate-bounce" style="animation-duration: 3s;">
                            <div class="bg-green-100 p-2 rounded-full text-green-600"><i class="fas fa-check"></i></div>
                            <span class="font-bold text-sm text-gray-700">جودة عالية</span>
                        </div>
                        <div class="absolute bottom-20 left-0 bg-white p-3 rounded-xl shadow-lg flex items-center gap-3 animate-bounce" style="animation-duration: 4s;">
                            <div class="bg-blue-100 p-2 rounded-full text-secondary"><i class="fas fa-code"></i></div>
                            <span class="font-bold text-sm text-gray-700">أحدث التقنيات</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Offers & Store Highlights Section -->
    <section id="featured-offers" class="py-16 bg-white border-y border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-10 gap-4">
                <div>
                    <span class="inline-flex items-center gap-2 bg-secondary/10 text-secondary text-xs font-black px-3.5 py-1 rounded-full border border-secondary/20 mb-2">
                        <i class="fas fa-tags"></i> عروض واشتراكات حصرية
                    </span>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-primary">أهم العروض والمنتجات المميزة</h2>
                    <p class="text-gray-600 text-xs sm:text-sm mt-1">تصفح أشهر اشتراكات الذكاء الاصطناعي، الألعاب، والسيرفرات الفورية</p>
                </div>
                <a href="store.php" class="px-6 py-3 bg-gradient-to-r from-primary to-secondary text-white font-extrabold text-xs rounded-2xl shadow-md hover:shadow-lg transition flex items-center gap-2 shrink-0">
                    <span>زيارة متجر الاشتراكات الكامل</span>
                    <i class="fas fa-arrow-left"></i>
                </a>
            </div>

            <!-- Featured Products Grid (Responsive) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php 
                $featuredProducts = array_slice($subscriptions, 0, 4);
                foreach ($featuredProducts as $fProduct): 
                ?>
                    <div class="bg-gray-50/80 rounded-3xl p-5 border border-gray-200 hover:border-secondary transition-all hover:shadow-xl flex flex-col justify-between group">
                        <div>
                            <div class="h-44 rounded-2xl overflow-hidden mb-4 relative bg-gray-200">
                                <img src="<?php echo htmlspecialchars($fProduct['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($fProduct['title']); ?>" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                     onerror="this.src='https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&q=80&w=600'">
                                <?php if (!empty($fProduct['badge'])): ?>
                                    <span class="absolute top-2 right-2 bg-secondary text-white text-[10px] font-black px-2.5 py-1 rounded-full shadow-md">
                                        <?php echo htmlspecialchars($fProduct['badge']); ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <span class="text-[10px] font-bold text-secondary bg-secondary/10 px-2.5 py-0.5 rounded-full inline-block mb-2">
                                <?php echo htmlspecialchars($fProduct['category_name']); ?>
                            </span>
                            <h3 class="font-extrabold text-gray-900 text-sm mb-2 group-hover:text-secondary transition line-clamp-1">
                                <?php echo htmlspecialchars($fProduct['title']); ?>
                            </h3>
                            <p class="text-gray-500 text-xs line-clamp-2 leading-relaxed mb-4">
                                <?php echo htmlspecialchars($fProduct['description']); ?>
                            </p>
                        </div>

                        <div class="pt-3 border-t border-gray-200/80 flex items-center justify-between mt-auto">
                            <div>
                                <span class="text-[10px] text-gray-400 block font-bold">يبدأ من</span>
                                <span class="font-black text-primary text-base"><?php echo number_format($fProduct['price_sdg'], 0); ?> <span class="text-xs text-secondary font-bold">ج.س</span></span>
                            </div>
                            <a href="product.php?id=<?php echo $fProduct['id']; ?>" class="px-4 py-2 bg-primary hover:bg-secondary text-white text-xs font-bold rounded-xl transition shadow">
                                اطلب العرض <i class="fas fa-chevron-left text-[10px] mr-1"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="order-2 lg:order-1 relative reveal">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-blue-50 rounded-2xl p-6 text-center transform translate-y-8">
                            <i class="fas fa-laptop-code text-4xl text-secondary mb-4"></i>
                            <h3 class="font-bold text-xl text-primary mb-2">+50</h3>
                            <p class="text-gray-600 text-sm">مشروع مكتمل</p>
                        </div>
                        <div class="bg-gray-50 border border-gray-100 rounded-2xl p-6 text-center shadow-sm">
                            <i class="fas fa-users text-4xl text-primary mb-4"></i>
                            <h3 class="font-bold text-xl text-primary mb-2">+40</h3>
                            <p class="text-gray-600 text-sm">عميل سعيد</p>
                        </div>
                        <div class="bg-gray-50 border border-gray-100 rounded-2xl p-6 text-center shadow-sm translate-y-8">
                            <i class="fas fa-clock text-4xl text-primary mb-4"></i>
                            <h3 class="font-bold text-xl text-primary mb-2">+5</h3>
                            <p class="text-gray-600 text-sm">سنوات خبرة</p>
                        </div>
                        <div class="bg-blue-50 rounded-2xl p-6 text-center">
                            <i class="fas fa-award text-4xl text-secondary mb-4"></i>
                            <h3 class="font-bold text-xl text-primary mb-2">100%</h3>
                            <p class="text-gray-600 text-sm">ضمان الجودة</p>
                        </div>
                    </div>
                </div>
                <div class="order-1 lg:order-2 reveal">
                    <h4 class="text-secondary font-bold mb-2 tracking-wide text-sm uppercase">تعرف علينا</h4>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-primary mb-6">من هي <span class="text-gradient">خدماتي</span> للحلول الإلكترونية؟</h2>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        نحن مؤسسة رائدة متخصصة في تقديم الحلول البرمجية المتكاملة. نهدف إلى تمكين الشركات والمؤسسات من تحقيق التحول الرقمي من خلال بناء أنظمة، تطبيقات، ومواقع إلكترونية مخصصة تلبي احتياجاتهم بدقة عالية.
                    </p>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full bg-blue-100 text-secondary flex items-center justify-center mt-1"><i class="fas fa-check text-xs"></i></div>
                            <p class="text-gray-700 font-medium">فريق عمل احترافي وشغوف بالتكنولوجيا.</p>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full bg-blue-100 text-secondary flex items-center justify-center mt-1"><i class="fas fa-check text-xs"></i></div>
                            <p class="text-gray-700 font-medium">تصاميم عصرية تركز على تجربة مستخدم (UX) استثنائية.</p>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full bg-blue-100 text-secondary flex items-center justify-center mt-1"><i class="fas fa-check text-xs"></i></div>
                            <p class="text-gray-700 font-medium">دعم فني مستمر لضمان استقرار المشاريع وتطورها.</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 reveal">
                <h4 class="text-secondary font-bold mb-2 tracking-wide">بماذا نتميز</h4>
                <h2 class="text-3xl md:text-4xl font-extrabold text-primary mb-4">خدماتنا الاحترافية</h2>
                <p class="text-gray-600 text-lg">نقدم باقة متكاملة من الخدمات التقنية المصممة خصيصاً لدفع عجلة نمو أعمالك في العصر الرقمي.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-2xl border border-gray-100 card-hover reveal">
                    <div class="w-14 h-14 rounded-xl bg-blue-50 text-secondary flex items-center justify-center text-2xl mb-6"><i class="fas fa-code"></i></div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">تطوير الويب</h3>
                    <p class="text-gray-600 mb-4 leading-relaxed">برمجة وتصميم مواقع تعريفية، منصات تفاعلية، وأنظمة إدارة محتوى (CMS) قوية وسريعة تلائم محركات البحث.</p>
                </div>
                <div class="bg-white p-8 rounded-2xl border border-gray-100 card-hover reveal" style="transition-delay: 100ms;">
                    <div class="w-14 h-14 rounded-xl bg-blue-50 text-secondary flex items-center justify-center text-2xl mb-6"><i class="fas fa-mobile-alt"></i></div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">تطبيقات الجوال</h3>
                    <p class="text-gray-600 mb-4 leading-relaxed">تطوير تطبيقات ذكية لأنظمة iOS و Android باستخدام أحدث بيئات العمل (مثل Flutter و React Native).</p>
                </div>
                <div class="bg-white p-8 rounded-2xl border border-gray-100 card-hover reveal" style="transition-delay: 200ms;">
                    <div class="w-14 h-14 rounded-xl bg-blue-50 text-secondary flex items-center justify-center text-2xl mb-6"><i class="fas fa-shopping-cart"></i></div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">المتاجر الإلكترونية</h3>
                    <p class="text-gray-600 mb-4 leading-relaxed">بناء متاجر إلكترونية متكاملة مع بوابات الدفع، إدارة المخزون، ولوحات تحكم شاملة لزيادة مبيعاتك.</p>
                </div>
                <div class="bg-white p-8 rounded-2xl border border-gray-100 card-hover reveal" style="transition-delay: 300ms;">
                    <div class="w-14 h-14 rounded-xl bg-blue-50 text-secondary flex items-center justify-center text-2xl mb-6"><i class="fas fa-paint-brush"></i></div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">تصميم واجهات UX/UI</h3>
                    <p class="text-gray-600 mb-4 leading-relaxed">تصميم واجهات جذابة وعملية تضمن تجربة مستخدم سلسة ومريحة لزوار موقعك أو تطبيقك.</p>
                </div>
                <div class="bg-white p-8 rounded-2xl border border-gray-100 card-hover reveal" style="transition-delay: 400ms;">
                    <div class="w-14 h-14 rounded-xl bg-blue-50 text-secondary flex items-center justify-center text-2xl mb-6"><i class="fas fa-cogs"></i></div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">الأنظمة الإدارية (ERP)</h3>
                    <p class="text-gray-600 mb-4 leading-relaxed">برمجة أنظمة إدارة الشركات وأتمتة العمليات (الموارد البشرية، المحاسبة، إدارة العملاء CRM).</p>
                </div>
                <div class="bg-white p-8 rounded-2xl border border-gray-100 card-hover reveal" style="transition-delay: 500ms;">
                    <div class="w-14 h-14 rounded-xl bg-blue-50 text-secondary flex items-center justify-center text-2xl mb-6"><i class="fas fa-headset"></i></div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">الاستشارات والدعم</h3>
                    <p class="text-gray-600 mb-4 leading-relaxed">تقديم استشارات تقنية لاختيار الحل الأمثل لعملك، مع توفير دعم فني متواصل وصيانة دورية.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- Crypto Rates & Converter Section (#crypto) -->
    <!-- ============================================ -->
    <section id="crypto" class="py-20 bg-gradient-to-b from-slate-900 to-primary text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#00A9DA_1px,transparent_1px)] [background-size:24px_24px]"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-center mb-12 reveal">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 mb-3">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                        أسعار اليوم المباشرة بالسودان (SDG)
                    </div>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-white">أسعار <span class="text-secondary">العملات المشفرة</span> مقابل الجنيه السوداني</h2>
                    <p class="text-gray-300 text-sm md:text-base mt-2">متابعة دقيقة وتحديثات فورية لأسعار الشراء والبيع للعملات المشفرة مع إمكانية التحويل والتنفيذ المباشر.</p>
                </div>
                <div class="mt-4 md:mt-0 flex items-center gap-3">
                    <span class="text-xs text-gray-400"><i class="fas fa-clock ml-1"></i> آخر تحديث: <?php echo date('Y-m-d H:i'); ?></span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Crypto Rates Table / Cards (7 Cols) -->
                <div class="lg:col-span-7 space-y-4 reveal">
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/10 shadow-2xl">
                        <h3 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                            <i class="fas fa-coins text-secondary"></i> قائمة أسعار التداول والتحويل
                        </h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-right border-collapse">
                                <thead>
                                    <tr class="border-b border-white/10 text-gray-300 text-xs font-semibold uppercase">
                                        <th class="pb-3">العملة</th>
                                        <th class="pb-3">نشتري منك (ج.س)</th>
                                        <th class="pb-3">نبيع لك (ج.س)</th>
                                        <th class="pb-3">التغير (24h)</th>
                                        <th class="pb-3 text-center">طلب تحويل</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-white/10 text-sm">
                                    <?php foreach ($cryptoRates as $rate): ?>
                                    <tr class="hover:bg-white/5 transition-colors">
                                        <td class="py-4 font-bold text-white flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full bg-secondary/20 border border-secondary/40 text-secondary flex items-center justify-center font-bold">
                                                <i class="fas <?php echo clean($rate['icon']); ?>"></i>
                                            </div>
                                            <div>
                                                <div class="font-bold text-base"><?php echo clean($rate['symbol']); ?></div>
                                                <div class="text-xs text-gray-300 font-normal"><?php echo clean($rate['name_ar']); ?></div>
                                            </div>
                                        </td>
                                        <td class="py-4 font-bold text-emerald-400"><?php echo number_format($rate['buy_rate_sdg'], 2); ?></td>
                                        <td class="py-4 font-bold text-sky-400"><?php echo number_format($rate['sell_rate_sdg'], 2); ?></td>
                                        <td class="py-4">
                                            <span class="inline-block px-2 py-0.5 rounded text-xs font-bold <?php echo $rate['change_24h'] >= 0 ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : 'bg-rose-500/20 text-rose-300 border border-rose-500/30'; ?>">
                                                <?php echo $rate['change_24h'] >= 0 ? '+' : ''; ?><?php echo $rate['change_24h']; ?>%
                                            </span>
                                        </td>
                                        <td class="py-4 text-center">
                                            <button onclick="openCryptoOrder('<?php echo clean($rate['symbol']); ?>', <?php echo $rate['buy_rate_sdg']; ?>, <?php echo $rate['sell_rate_sdg']; ?>)" class="bg-secondary/20 hover:bg-secondary text-secondary hover:text-white border border-secondary/50 px-3 py-1.5 rounded-lg text-xs font-bold transition-all">
                                                تحويل <i class="fas fa-exchange-alt mr-1"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Instant Converter Calculator (5 Cols) -->
                <div class="lg:col-span-5 reveal">
                    <div class="bg-white text-gray-800 rounded-2xl p-6 shadow-2xl border border-gray-100 relative">
                        <div class="flex justify-between items-center mb-4 pb-3 border-b border-gray-100">
                            <h3 class="text-lg font-bold text-primary flex items-center gap-2">
                                <i class="fas fa-calculator text-secondary"></i> حاسبة التحويل السريعة
                            </h3>
                            <span class="text-xs bg-blue-50 text-secondary font-bold px-2.5 py-1 rounded-full">حاسبة فورية</span>
                        </div>

                        <!-- Trade Direction Selector -->
                        <div class="grid grid-cols-2 gap-2 p-1 bg-gray-100 rounded-xl mb-4">
                            <button type="button" id="modeBuyBtn" onclick="setCalcMode('buy')" class="py-2 rounded-lg font-bold text-xs transition-all bg-primary text-white shadow">
                                <i class="fas fa-arrow-down ml-1 text-emerald-400"></i> أريد شراء عملة
                            </button>
                            <button type="button" id="modeSellBtn" onclick="setCalcMode('sell')" class="py-2 rounded-lg font-bold text-xs transition-all text-gray-600 hover:text-primary">
                                <i class="fas fa-arrow-up ml-1 text-sky-400"></i> أريد بيع عملة
                            </button>
                        </div>

                        <form id="cryptoCalcForm" class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1">اختر العملة المشفرة</label>
                                <select id="calcSymbol" onchange="calculateCrypto()" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-secondary outline-none font-bold text-gray-800 bg-gray-50">
                                    <?php foreach ($cryptoRates as $rate): ?>
                                    <option value="<?php echo clean($rate['symbol']); ?>" data-buy="<?php echo $rate['buy_rate_sdg']; ?>" data-sell="<?php echo $rate['sell_rate_sdg']; ?>">
                                        <?php echo clean($rate['name_ar']); ?> (<?php echo clean($rate['symbol']); ?>)
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1">المبلغ بالعملة الرقمية (مثال: 100 USDT)</label>
                                <input type="number" id="calcAmount" value="100" min="0.01" step="any" oninput="calculateCrypto()" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-secondary outline-none font-bold text-lg text-primary bg-gray-50" placeholder="100">
                            </div>

                            <!-- Result Display -->
                            <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 text-center">
                                <span class="text-xs text-gray-500 font-medium block mb-1">الإجمالي بالجنيه السوداني (SDG)</span>
                                <div id="calcResultSDG" class="text-2xl font-extrabold text-primary">0.00 ج.س</div>
                                <span id="calcRateNotice" class="text-[11px] text-gray-400 mt-1 block">السعر المعتمد: 0 ج.س</span>
                            </div>

                            <button type="button" onclick="submitCryptoFromCalc()" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3.5 rounded-xl shadow-lg transition-all flex items-center justify-center gap-2 text-sm">
                                <i class="fab fa-whatsapp text-xl"></i>
                                <span>تنفيذ التحويل الآن عبر الواتساب</span>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- Digital Subscriptions Section (#subscriptions) -->
    <!-- ============================================ -->
    <section id="subscriptions" class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12 reveal">
                <span class="inline-block py-1 px-3 rounded-full bg-blue-100 text-primary font-bold text-xs mb-3 border border-blue-200">
                    <i class="fas fa-shopping-cart ml-1 text-secondary"></i> الدفع والتأكيد الفوري
                </span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-primary mb-4">الاشتراكات والخدمات الرقمية</h2>
                <p class="text-gray-600 text-base">شحن الألعاب، اشتراكات الذكاء الاصطناعي، استضافات المواقع، والبطاقات الرقمية بأسعار تنافسية وبالجنيه السوداني.</p>
            </div>

            <!-- Filter Tabs -->
            <div class="flex flex-wrap justify-center gap-2 mb-10 reveal">
                <button onclick="filterSubs('all', this)" class="sub-tab-btn bg-primary text-white px-5 py-2 rounded-full font-bold text-sm shadow transition">الكل</button>
                <?php foreach ($categories as $cat): ?>
                <button onclick="filterSubs('<?php echo clean($cat['slug']); ?>', this)" class="sub-tab-btn bg-white hover:bg-gray-100 text-gray-700 px-5 py-2 rounded-full font-bold text-sm border border-gray-200 transition flex items-center gap-2">
                    <i class="fas <?php echo clean($cat['icon']); ?> text-secondary"></i> <?php echo clean($cat['name']); ?>
                </button>
                <?php endforeach; ?>
            </div>

            <!-- Subscriptions Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($subscriptions as $sub): ?>
                <div class="sub-card bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm card-hover reveal flex flex-col justify-between" data-category="<?php echo clean($sub['category_slug']); ?>">
                    <div>
                        <div class="relative h-48 overflow-hidden">
                            <img src="<?php echo clean($sub['image'] ?? 'https://placehold.co/600x400'); ?>" alt="<?php echo clean($sub['title']); ?>" class="w-full h-full object-cover transform hover:scale-105 transition-transform duration-500">
                            <?php if (!empty($sub['badge'])): ?>
                            <span class="absolute top-4 right-4 bg-gradient-to-r from-primary to-secondary text-white text-xs font-bold px-3 py-1 rounded-full shadow">
                                <?php echo clean($sub['badge']); ?>
                            </span>
                            <?php endif; ?>
                            <span class="absolute bottom-4 left-4 bg-black/70 backdrop-blur-md text-white text-xs font-semibold px-2.5 py-1 rounded-lg">
                                <?php echo clean($sub['duration']); ?>
                            </span>
                        </div>

                        <div class="p-6">
                            <div class="text-xs font-bold text-secondary mb-1 uppercase tracking-wider"><?php echo clean($sub['category_name']); ?></div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2"><?php echo clean($sub['title']); ?></h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2 leading-relaxed"><?php echo clean($sub['description']); ?></p>

                            <?php $subOffers = $offersBySub[$sub['id']] ?? []; ?>
                            <?php if (!empty($subOffers)): ?>
                            <div class="mb-4">
                                <label class="block text-xs font-bold text-gray-700 mb-1"><i class="fas fa-tags text-secondary"></i> اختر العرض المطلوب:</label>
                                <select onchange="updateOfferPrice(this, 'price_<?php echo $sub['id']; ?>', 'usd_<?php echo $sub['id']; ?>', 'btn_<?php echo $sub['id']; ?>', '<?php echo clean($sub['title']); ?>')" class="w-full text-xs font-bold p-2 border border-blue-200 rounded-lg bg-blue-50/50 text-primary outline-none focus:ring-2 focus:ring-secondary">
                                    <option value="<?php echo clean($sub['title']); ?>" data-price="<?php echo $sub['price_sdg']; ?>" data-usd="<?php echo $sub['price_usd']; ?>" data-showusd="<?php echo $sub['show_usd_price'] ?? 'yes'; ?>" data-tax="<?php echo $sub['tax_percent'] ?? 0; ?>">
                                        الباقة الأساسية (<?php echo number_format($sub['price_sdg']); ?> ج.س)
                                        <?php if (($sub['tax_percent'] ?? 0) > 0): ?> + ضريبة <?php echo $sub['tax_percent']; ?>%<?php endif; ?>
                                    </option>
                                    <?php foreach ($subOffers as $off): ?>
                                    <option value="<?php echo clean($sub['title'] . ' - ' . $off['title']); ?>" data-price="<?php echo $off['price_sdg']; ?>" data-usd="<?php echo $off['price_usd']; ?>" data-showusd="<?php echo $off['show_usd_price'] ?? 'yes'; ?>" data-tax="<?php echo $off['tax_percent'] ?? 0; ?>">
                                        <?php echo clean($off['title']); ?> (<?php echo number_format($off['price_sdg']); ?> ج.س)
                                        <?php if (($off['tax_percent'] ?? 0) > 0): ?> + ضريبة <?php echo $off['tax_percent']; ?>%<?php endif; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <?php endif; ?>

                            <?php if (!empty($sub['features'])): ?>
                            <div class="space-y-1.5 mb-6">
                                <?php foreach (explode(',', $sub['features']) as $ft): ?>
                                <div class="flex items-center gap-2 text-xs text-gray-700">
                                    <i class="fas fa-check-circle text-emerald-500 text-sm"></i>
                                    <span><?php echo clean(trim($ft)); ?></span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="px-6 pb-6 pt-4 border-t border-gray-100 flex items-center justify-between">
                        <div>
                            <div class="text-2xl font-extrabold text-primary" id="price_<?php echo $sub['id']; ?>"><?php echo number_format($sub['price_sdg']); ?> <span class="text-xs text-gray-500">ج.س</span></div>
                            <div class="text-xs text-gray-400 font-mono" id="usd_<?php echo $sub['id']; ?>">
                                <?php echo (($sub['show_usd_price'] ?? 'yes') === 'yes' && $sub['price_usd']) ? '≈ $' . number_format($sub['price_usd'], 2) . ' USD' : ''; ?>
                            </div>
                        </div>
                        <a href="product.php?id=<?php echo $sub['id']; ?>" id="btn_<?php echo $sub['id']; ?>" class="bg-primary hover:bg-secondary text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow transition-all flex items-center gap-1.5">
                            <span>طلب الآن</span>
                            <i class="fas fa-arrow-left text-xs"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Modal Form for Ordering -->
    <div id="orderModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 hidden overflow-y-auto">
        <div class="bg-white w-full max-w-xl rounded-2xl shadow-2xl overflow-hidden transform transition-all my-8">
            <div class="bg-gradient-to-r from-primary to-secondary p-6 text-white flex justify-between items-center">
                <div>
                    <h3 class="text-xl font-bold" id="modalTitle">طلب خدمة جديدة</h3>
                    <p class="text-xs text-blue-100 mt-1" id="modalSub">أدخل البيانات وتفاصيل الدفع للحصول على رقم الطلب والتأكيد</p>
                </div>
                <button onclick="closeOrderModal()" class="text-white/80 hover:text-white text-2xl font-bold focus:outline-none">&times;</button>
            </div>

            <form id="modalOrderForm" enctype="multipart/form-data" class="p-6 space-y-4 max-h-[80vh] overflow-y-auto">
                <input type="hidden" id="resubmitOrderNumberInput" name="resubmit_order_number" value="">
                <input type="hidden" id="orderTypeInput" name="order_type" value="subscription">
                <input type="hidden" id="itemTitleInput" name="item_name" value="">
                <input type="hidden" id="amountSdgInput" name="amount_sdg" value="0">
                <input type="hidden" id="cryptoAmountInput" name="crypto_amount" value="">

                <div id="resubmitNoticeBanner" class="hidden bg-amber-50 border border-amber-200 p-3 rounded-xl text-amber-800 text-xs font-semibold">
                    <i class="fas fa-exclamation-circle text-amber-600"></i> جاري تعديل وإعادة إرسال طلب سابق (رقم: <span id="resubmitOrderNumText" class="font-mono font-bold"></span>)
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">العنصر / العرض المختدم</label>
                    <input type="text" id="displayItemTitle" readonly class="w-full px-4 py-2 rounded-xl border border-gray-200 bg-gray-100 text-gray-800 font-bold outline-none text-sm">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">الاسم الكامل *</label>
                        <input type="text" name="customer_name" required placeholder="أدخل اسمك" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-secondary outline-none text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">رقم الهاتف / الواتساب *</label>
                        <input type="tel" name="customer_phone" required placeholder="09xxxxxxx" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-secondary outline-none text-sm" dir="ltr">
                    </div>
                </div>

                <!-- بيانات حساب العميل والمصادقة الثنائية 2FA -->
                <div class="border-t border-gray-100 pt-3">
                    <h4 class="text-xs font-bold text-primary mb-2 flex items-center gap-1.5">
                        <i class="fas fa-user-shield text-secondary"></i> بيانات الحساب والمصادقة الثنائية (اختياري حسب نوع الخدمة)
                    </h4>
                    <div class="grid grid-cols-2 gap-4 mb-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">بريد الحساب / اسم المستخدم</label>
                            <input type="text" name="account_email" placeholder="example@domain.com" class="w-full px-4 py-2 rounded-xl border border-gray-200 focus:ring-2 focus:ring-secondary outline-none text-sm" dir="ltr">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">كلمة مرور الحساب (إن وجد)</label>
                            <input type="password" name="account_password" placeholder="••••••••" class="w-full px-4 py-2 rounded-xl border border-gray-200 focus:ring-2 focus:ring-secondary outline-none text-sm" dir="ltr">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="block text-xs font-bold text-gray-700 mb-1">هل توجد مصادقة ثنائية (2FA) مفعلة على الحساب؟</label>
                        <select name="has_2fa" id="has2faSelect" onchange="toggle2FAField(this.value)" class="w-full px-4 py-2 rounded-xl border border-gray-200 focus:ring-2 focus:ring-secondary outline-none text-sm font-semibold">
                            <option value="no">🔓 غير مفعلة (تسليم سريع)</option>
                            <option value="yes">🔒 مفعلة 2FA (يتطلب إدخال رمز أمان احتياطي)</option>
                            <option value="not_applicable" selected>⚪ لا ينطبق (شحن عن طريق ID / عملات مشفرة)</option>
                        </select>
                    </div>

                    <div id="twoFactorContainer" class="hidden mb-3">
                        <label class="block text-xs font-bold text-amber-700 mb-1"><i class="fas fa-key text-amber-500"></i> رموز الأمان الاحتياطية (2FA Backup Codes)</label>
                        <textarea name="two_factor_code" rows="2" placeholder="أدخل رموز الأمان الاحتياطية (8 أرقام) لضمان الدفع والتفعيل المباشر بدون انتظار..." class="w-full px-4 py-2 rounded-xl border border-amber-200 bg-amber-50/50 focus:ring-2 focus:ring-amber-400 outline-none text-sm resize-none"></textarea>
                    </div>
                </div>

                <!-- قسم تفاصيل وسيلة وحساب الدفع -->
                <div class="border-t border-gray-100 pt-3">
                    <h4 class="text-xs font-bold text-primary mb-2 flex items-center gap-1.5">
                        <i class="fas fa-wallet text-secondary"></i> تفاصيل الدفع والتحويل
                    </h4>
                    <div class="mb-3">
                        <label class="block text-xs font-bold text-gray-700 mb-1">اختر حساب / وسيلة الدفع *</label>
                        <select name="payment_method" id="paymentMethodSelect" onchange="updatePaymentAccountDetails(this)" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-secondary outline-none text-sm font-semibold bg-gray-50">
                            <option value="">-- اختر وسيلة الدفع --</option>
                            <?php foreach ($paymentMethods as $pm): ?>
                            <option value="<?php echo clean($pm['name']); ?>" data-num="<?php echo clean($pm['account_number']); ?>" data-accname="<?php echo clean($pm['account_name']); ?>" data-inst="<?php echo clean($pm['instructions']); ?>">
                                <?php echo clean($pm['name']); ?> (<?php echo clean($pm['account_number']); ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div id="pmDetailsBox" class="hidden bg-blue-50 border border-blue-200 p-3 rounded-xl mb-3">
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-gray-600 font-semibold">رقم الحساب للتحويل:</span>
                            <button type="button" onclick="copyAccountNum()" class="text-xs text-secondary font-bold hover:underline"><i class="fas fa-copy"></i> نسخ الرقم</button>
                        </div>
                        <div id="pmAccountNum" class="text-xl font-extrabold text-primary font-mono my-1" dir="ltr">--</div>
                        <div id="pmAccountName" class="text-xs text-gray-600 font-medium">اسم الحساب: --</div>
                        <div id="pmInstructions" class="text-[11px] text-gray-500 mt-1 italic">--</div>
                    </div>

                    <div class="mb-3">
                        <label class="block text-xs font-bold text-gray-700 mb-1">رقم العملية / المرجع *</label>
                        <input type="text" name="transaction_number" required placeholder="أدخل رقم العملية / الإشعار" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-secondary outline-none text-sm font-mono font-bold">
                    </div>

                    <div class="mb-3">
                        <label class="block text-xs font-bold text-gray-700 mb-1">إرفاق صورة إشعار الدفع (اختياري / يدعم JPG, PNG)</label>
                        <input type="file" name="payment_receipt" accept="image/*,.pdf" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-secondary hover:file:bg-blue-100">
                    </div>
                </div>

                <div class="bg-blue-50 border border-blue-100 p-3 rounded-xl text-center">
                    <span class="text-xs text-gray-500 block mb-1">إجمالي المبلغ المطلوب للدفع</span>
                    <div id="modalDisplayAmount" class="text-2xl font-extrabold text-primary">0 ج.س</div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">ملاحظات إضافية أو معرف الحساب (Player ID)</label>
                    <textarea name="notes" rows="2" placeholder="أدخل ID الحساب للألعاب أو أي ملاحظات إضافية..." class="w-full px-4 py-2 rounded-xl border border-gray-200 focus:ring-2 focus:ring-secondary outline-none text-sm resize-none"></textarea>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <button type="submit" id="modalSubmitBtn" class="flex-1 bg-primary hover:bg-secondary text-white font-bold py-3 rounded-xl shadow transition-all text-sm">
                        تأكيد وإرسال الطلب وحفظ الرقم
                    </button>
                    <button type="button" onclick="sendDirectWhatsApp()" class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl shadow transition-all text-sm flex items-center justify-center gap-1.5">
                        <i class="fab fa-whatsapp text-lg"></i>
                        <span>طلب مباشر عبر الواتساب</span>
                    </button>
                </div>
            </form>

            <!-- Success Order Result View -->
            <div id="orderSuccessResult" class="hidden p-6 text-center space-y-4">
                <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto text-3xl animate-bounce">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900">تم استلام طلبك بنجاح!</h3>
                <p class="text-gray-600 text-xs">يرجى حفظ رقم الطلب أدناه لمتابعة حالة الخدمة والتأكيد من فريق الدعم:</p>
                
                <div class="bg-blue-50 border-2 border-dashed border-secondary p-4 rounded-2xl max-w-sm mx-auto">
                    <span class="text-xs text-gray-500 block mb-1">رقم الطلب الخاص بك (Order Tracking Code)</span>
                    <div id="createdOrderNumDisplay" class="text-3xl font-extrabold text-primary font-mono tracking-wider">KHD-2026-0000</div>
                    <button type="button" onclick="copyOrderNumResult()" class="mt-3 bg-secondary text-white text-xs font-bold px-4 py-1.5 rounded-full hover:bg-primary transition inline-flex items-center gap-1">
                        <i class="fas fa-copy"></i> نسخ رقم الطلب
                    </button>
                </div>

                <div class="flex justify-center gap-3 pt-4">
                    <button type="button" onclick="closeOrderModal(); openTrackingModal();" class="bg-primary text-white text-xs font-bold px-5 py-2.5 rounded-xl shadow">
                        تتبع الطلب الآن 🔍
                    </button>
                    <button type="button" onclick="closeOrderModal();" class="bg-gray-100 text-gray-700 text-xs font-bold px-5 py-2.5 rounded-xl">
                        إغلاق
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Form for Tracking Orders -->
    <div id="trackingModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 hidden overflow-y-auto">
        <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden transform transition-all my-8">
            <div class="bg-gradient-to-r from-primary to-secondary p-6 text-white flex justify-between items-center">
                <div>
                    <h3 class="text-xl font-bold"><i class="fas fa-search ml-1"></i> تتبع حالة طلبك</h3>
                    <p class="text-xs text-blue-100 mt-1">استعلم عن حالة الطلب، تعديل البيانات المرفوضة، وتحديث أفراد 2FA</p>
                </div>
                <button onclick="closeTrackingModal()" class="text-white/80 hover:text-white text-2xl font-bold focus:outline-none">&times;</button>
            </div>

            <div class="p-6 space-y-6 max-h-[85vh] overflow-y-auto">
                <form id="trackForm" onsubmit="handleTrackOrder(event)" class="flex gap-2">
                    <input type="text" id="trackSearchInput" required placeholder="أدخل رقم الطلب (مثل KHD-2026-1234) أو رقم الجوال..." class="flex-1 px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-secondary outline-none font-bold text-sm">
                    <button type="submit" id="trackBtn" class="bg-primary hover:bg-secondary text-white font-bold px-6 py-3 rounded-xl text-sm transition">
                        استعلام 🔍
                    </button>
                </form>

                <div id="trackResultsContainer" class="space-y-4">
                    <div class="text-center py-8 text-gray-400">
                        <i class="fas fa-receipt text-4xl mb-2 text-gray-300"></i>
                        <p class="text-sm">أدخل رقم الطلب أو رقم هاتفك أعلاه لمتابعة الحالة واستكمال أي متطلبات.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Projects Section (Dynamic from DB) -->
    <section id="projects" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 reveal">
                <div class="max-w-2xl">
                    <h4 class="text-secondary font-bold mb-2 tracking-wide">أعمالنا السابقة</h4>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-primary mb-4">نماذج من إبداعاتنا</h2>
                    <p class="text-gray-600 text-lg">ألقِ نظرة على بعض المشاريع التي قمنا بإنجازها بنجاح لعملائنا في مختلف القطاعات.</p>
                </div>
                <div class="mt-6 md:mt-0">
                    <a href="admin/projects.php" class="bg-blue-50 text-primary hover:bg-primary hover:text-white px-6 py-2 rounded-full font-bold transition-colors inline-block">إدارة المشاريع</a>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php $delay = 0; foreach ($projects as $project): ?>
                <div class="group relative rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 reveal" style="transition-delay: <?php echo $delay; ?>ms;">
                    <img src="<?php echo clean($project['image'] ?? 'https://placehold.co/800x400/0A3366/FFF?text=Project'); ?>" alt="<?php echo clean($project['title']); ?>" class="w-full h-64 object-cover transform group-hover:scale-110 transition-transform duration-500">
                    <div class="project-overlay absolute inset-0 flex flex-col justify-end p-6">
                        <span class="text-secondary font-bold text-sm mb-1 bg-white/20 w-max px-2 py-1 rounded backdrop-blur-sm"><?php echo clean($project['category']); ?></span>
                        <h3 class="text-white text-xl font-bold mb-2"><?php echo clean($project['title']); ?></h3>
                        <p class="text-gray-200 text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-300 delay-100"><?php echo clean($project['description']); ?></p>
                        <a href="<?php echo clean($project['link'] ?? '#'); ?>" class="inline-block mt-4 text-secondary hover:text-white font-bold text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-300 delay-200">
                            عرض التفاصيل <i class="fas fa-arrow-left mr-1"></i>
                        </a>
                    </div>
                </div>
                <?php $delay += 100; endforeach; ?>
                <?php if (empty($projects)): ?>
                <div class="col-span-3 text-center py-12 text-gray-500">
                    <i class="fas fa-folder-open text-4xl mb-4 text-gray-300"></i>
                    <p>لا توجد مشاريع معروضة حالياً.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-gradient-to-r from-primary to-blue-900 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full blur-3xl transform translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-secondary opacity-20 rounded-full blur-3xl transform -translate-x-1/2 translate-y-1/2"></div>
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 reveal">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">هل لديك فكرة مشروع تقني تود تنفيذها؟</h2>
            <p class="text-blue-100 text-lg mb-8 max-w-2xl mx-auto">نحن هنا لتحويل أفكارك إلى حلول رقمية فعالة. تواصل معنا اليوم واحصل على استشارة مجانية وعرض سعر مخصص لمشروعك.</p>
            <a href="#contact" class="inline-block bg-secondary hover:bg-white hover:text-primary text-white px-10 py-4 rounded-full font-bold text-lg shadow-xl transition-all transform hover:-translate-y-1">تواصل معنا الآن</a>
        </div>
    </section>

    <!-- Contact Section (Interactive) -->
    <section id="contact" class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                <div class="reveal">
                    <h4 class="text-secondary font-bold mb-2 tracking-wide">تواصل معنا</h4>
                    <h2 class="text-3xl font-extrabold text-primary mb-6">نحن دائماً في خدمتك</h2>
                    <p class="text-gray-600 mb-8">سواء كان لديك استفسار، طلب تسعير، أو ترغب في مناقشة مشروعك الجديد، لا تتردد في مراسلتنا. سيرد عليك فريقنا في أقرب وقت ممكن.</p>
                    <div class="space-y-6">
                        <div class="flex items-center gap-4 p-4 bg-white rounded-xl shadow-sm border border-gray-100">
                            <div class="w-12 h-12 bg-blue-50 text-secondary rounded-full flex items-center justify-center text-xl shrink-0"><i class="fas fa-map-marker-alt"></i></div>
                            <div><h4 class="font-bold text-gray-900">مقرنا</h4><p class="text-gray-600 text-sm">السودان، الخرطوم، أمبدة</p></div>
                        </div>
                        <div class="flex items-center gap-4 p-4 bg-white rounded-xl shadow-sm border border-gray-100">
                            <div class="w-12 h-12 bg-blue-50 text-secondary rounded-full flex items-center justify-center text-xl shrink-0"><i class="fas fa-envelope"></i></div>
                            <div><h4 class="font-bold text-gray-900">البريد الإلكتروني</h4><p class="text-gray-600 text-sm" dir="ltr">info@khadamati-solutions.com</p></div>
                        </div>
                        <div class="flex items-center gap-4 p-4 bg-white rounded-xl shadow-sm border border-gray-100">
                            <div class="w-12 h-12 bg-blue-50 text-secondary rounded-full flex items-center justify-center text-xl shrink-0"><i class="fas fa-phone-alt"></i></div>
                            <div><h4 class="font-bold text-gray-900">رقم الهاتف</h4><p class="text-gray-600 text-sm" dir="ltr">+249 XX XXX XXXX</p></div>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100 reveal">
                    <form id="contactForm" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">الاسم الكامل</label>
                                <input type="text" name="full_name" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-secondary focus:border-secondary transition-colors outline-none bg-gray-50" placeholder="أدخل اسمك هنا">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">رقم الهاتف</label>
                                <input type="tel" name="phone" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-secondary focus:border-secondary transition-colors outline-none bg-gray-50" placeholder="رقم الجوال">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">البريد الإلكتروني</label>
                            <input type="email" name="email" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-secondary focus:border-secondary transition-colors outline-none bg-gray-50" placeholder="example@domain.com">
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">نوع الخدمة</label>
                                <select name="service_type" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-secondary focus:border-secondary transition-colors outline-none bg-gray-50">
                                    <option>تطوير موقع إلكتروني</option>
                                    <option>تطوير تطبيق جوال</option>
                                    <option>متجر إلكتروني</option>
                                    <option>نظام إداري مخصص</option>
                                    <option>أخرى</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">نوع الرسالة</label>
                                <select name="type" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-secondary focus:border-secondary transition-colors outline-none bg-gray-50">
                                    <option value="request">طلب خدمة</option>
                                    <option value="suggestion">مقترح</option>
                                    <option value="complaint">شكوى</option>
                                    <option value="general">استفسار عام</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">تفاصيل المشروع</label>
                            <textarea name="message" rows="4" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-secondary focus:border-secondary transition-colors outline-none bg-gray-50 resize-none" placeholder="اكتب تفاصيل مشروعك أو رسالتك هنا..."></textarea>
                        </div>
                        <button type="submit" id="submitBtn" class="w-full bg-primary hover:bg-secondary text-white font-bold py-4 rounded-lg transition-colors flex justify-center items-center gap-2">
                            <span>إرسال الرسالة</span>
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <script>
        function updateOfferPrice(selectElem, priceElemId, usdElemId, btnElemId, baseTitle) {
            const selectedOpt = selectElem.options[selectElem.selectedIndex];
            const priceSdg = parseFloat(selectedOpt.getAttribute('data-price')) || 0;
            const priceUsd = parseFloat(selectedOpt.getAttribute('data-usd')) || 0;
            const showUsd = selectedOpt.getAttribute('data-showusd') || 'yes';

            const priceElem = document.getElementById(priceElemId);
            if (priceElem) priceElem.innerHTML = priceSdg.toLocaleString('en-US') + ' <span class="text-xs text-gray-500">ج.س</span>';

            const usdElem = document.getElementById(usdElemId);
            if (usdElem) {
                usdElem.textContent = (showUsd === 'yes' && priceUsd) ? '≈ $' + priceUsd.toFixed(2) + ' USD' : '';
            }
        }

        function openSubOrder(title, price, tax, subId) {
            if (subId) {
                window.location.href = 'product.php?id=' + subId;
            } else {
                window.location.href = 'store.php';
            }
        }
    </script>

<?php require_once 'includes/footer.php'; ?>
