<?php
// store.php
require_once 'config.php';

$pageTitle = 'متجر الخدمات والاشتراكات الرقمية';

// Get categories
$categories = [];
try {
    $stmt = $pdo->query("SELECT c.*, COUNT(s.id) as total_items FROM subscription_categories c LEFT JOIN subscriptions s ON c.id = s.category_id AND s.status = 'active' GROUP BY c.id ORDER BY c.sort_order ASC");
    $categories = $stmt->fetchAll();
} catch (PDOException $e) {}

// Selected category filter
$selectedCategorySlug = clean($_GET['category'] ?? 'all');
$searchQuery = clean($_GET['q'] ?? '');

// Build Query
$whereClause = "WHERE s.status = 'active'";
$params = [];

if ($selectedCategorySlug !== 'all') {
    $whereClause .= " AND c.slug = ?";
    $params[] = $selectedCategorySlug;
}

if (!empty($searchQuery)) {
    $whereClause .= " AND (s.title LIKE ? OR s.description LIKE ?)";
    $params[] = '%' . $searchQuery . '%';
    $params[] = '%' . $searchQuery . '%';
}

// Fetch Subscriptions
$subscriptions = [];
try {
    $sql = "SELECT s.*, c.name as category_name, c.slug as category_slug, c.icon as category_icon 
            FROM subscriptions s 
            JOIN subscription_categories c ON s.category_id = c.id 
            $whereClause 
            ORDER BY s.id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $subscriptions = $stmt->fetchAll();
} catch (PDOException $e) {}

// Get offers counts per subscription
$offersCountMap = [];
try {
    $offersStmt = $pdo->query("SELECT subscription_id, COUNT(*) as cnt FROM subscription_offers WHERE status = 'active' GROUP BY subscription_id");
    while ($row = $offersStmt->fetch()) {
        $offersCountMap[$row['subscription_id']] = $row['cnt'];
    }
} catch (PDOException $e) {}

require_once 'includes/header.php';
?>

<!-- Store Hero Section -->
<section class="hero-bg py-12 lg:py-16 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto space-y-4">
            <span class="inline-flex items-center gap-2 bg-secondary/10 text-secondary text-xs font-black px-4 py-1.5 rounded-full border border-secondary/20 shadow-sm">
                <i class="fas fa-store"></i> متجر خدماتي الإلكتروني
            </span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-primary leading-tight">
                استكشف أفضل <span class="text-gradient">المنتجات والاشتراكات</span>
            </h1>
            <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                اشحن حساباتك، احصل على اشتراكات الذكاء الاصطناعي، بطاقات الألعاب والسيرفرات الفورية بأفضل الأسعار وبضمان كامل.
            </p>

            <!-- Search Form Bar -->
            <form action="store.php" method="GET" class="pt-4 max-w-xl mx-auto flex items-center gap-2">
                <?php if ($selectedCategorySlug !== 'all'): ?>
                    <input type="hidden" name="category" value="<?php echo htmlspecialchars($selectedCategorySlug); ?>">
                <?php endif; ?>
                <div class="relative flex-1">
                    <i class="fas fa-search absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="q" value="<?php echo htmlspecialchars($searchQuery); ?>" 
                           placeholder="ابحث عن منتج، اشتراك، أو خدمة..." 
                           class="w-full pl-4 pr-11 py-3.5 rounded-2xl border border-gray-200 shadow-sm focus:ring-2 focus:ring-secondary focus:border-secondary outline-none text-sm">
                </div>
                <button type="submit" class="px-6 py-3.5 bg-gradient-to-r from-primary to-secondary text-white font-bold rounded-2xl shadow-md hover:shadow-lg transition text-sm">
                    بحث
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Main Store Content & Categories -->
<section class="py-10 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Categories Filter Grid / Navigation -->
        <div class="mb-10">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg sm:text-xl font-black text-primary flex items-center gap-2">
                    <i class="fas fa-th-large text-secondary"></i> التصنيفات الرئيسية
                </h2>
                <?php if ($selectedCategorySlug !== 'all' || !empty($searchQuery)): ?>
                    <a href="store.php" class="text-xs font-bold text-rose-600 hover:underline flex items-center gap-1">
                        <i class="fas fa-times"></i> إلغاء الفلترة
                    </a>
                <?php endif; ?>
            </div>

            <!-- Categories Buttons / Cards -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
                <a href="store.php<?php echo !empty($searchQuery) ? '?q=' . urlencode($searchQuery) : ''; ?>" 
                   class="p-4 rounded-2xl border transition text-center flex flex-col items-center justify-center gap-2 shadow-sm <?php echo $selectedCategorySlug === 'all' ? 'bg-primary text-white border-primary shadow-lg shadow-primary/20 scale-105 font-bold' : 'bg-white text-gray-700 border-gray-200 hover:border-secondary hover:text-secondary'; ?>">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg <?php echo $selectedCategorySlug === 'all' ? 'bg-white/20 text-white' : 'bg-secondary/10 text-secondary'; ?>">
                        <i class="fas fa-cubes"></i>
                    </div>
                    <span class="text-xs font-bold truncate">جميع المنتجات</span>
                </a>

                <?php foreach ($categories as $cat): ?>
                    <?php 
                        $isSelected = ($selectedCategorySlug === $cat['slug']);
                        $catUrl = 'store.php?category=' . $cat['slug'] . (!empty($searchQuery) ? '&q=' . urlencode($searchQuery) : '');
                    ?>
                    <a href="<?php echo $catUrl; ?>" 
                       class="p-4 rounded-2xl border transition text-center flex flex-col items-center justify-center gap-2 shadow-sm group <?php echo $isSelected ? 'bg-primary text-white border-primary shadow-lg shadow-primary/20 scale-105 font-bold' : 'bg-white text-gray-700 border-gray-200 hover:border-secondary hover:text-secondary'; ?>">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg transition-transform group-hover:scale-110 <?php echo $isSelected ? 'bg-white/20 text-white' : 'bg-secondary/10 text-secondary'; ?>">
                            <i class="fas <?php echo htmlspecialchars($cat['icon'] ?? 'fa-box'); ?>"></i>
                        </div>
                        <span class="text-xs font-bold truncate"><?php echo htmlspecialchars($cat['name']); ?></span>
                        <span class="text-[10px] px-2 py-0.5 rounded-full font-semibold <?php echo $isSelected ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-500'; ?>">
                            <?php echo $cat['total_items']; ?> منتجات
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Products Grid Header -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-3 pb-4 border-b border-gray-200">
            <div>
                <h3 class="text-base sm:text-lg font-bold text-gray-900">
                    <?php 
                        if (!empty($searchQuery)) {
                            echo 'نتائج البحث عن: "' . htmlspecialchars($searchQuery) . '"';
                        } elseif ($selectedCategorySlug !== 'all') {
                            foreach ($categories as $c) {
                                if ($c['slug'] === $selectedCategorySlug) {
                                    echo 'منتجات تصنيف: ' . htmlspecialchars($c['name']);
                                    break;
                                }
                            }
                        } else {
                            echo 'كافة المنتجات المتاحة';
                        }
                    ?>
                </h3>
                <p class="text-xs text-gray-500 mt-0.5">عدد المنتجات المعروضة: <?php echo count($subscriptions); ?></p>
            </div>
        </div>

        <!-- Products Grid (Responsive: 1 col mobile, 2 col tablet, 3-4 col desktop) -->
        <?php if (empty($subscriptions)): ?>
            <div class="bg-white rounded-3xl p-12 text-center border border-gray-200 max-w-lg mx-auto shadow-sm my-8">
                <div class="w-16 h-16 bg-rose-50 text-rose-500 rounded-2xl flex items-center justify-center text-2xl mx-auto mb-4 border border-rose-100">
                    <i class="fas fa-box-open"></i>
                </div>
                <h4 class="text-lg font-bold text-gray-800">لا توجد منتجات مطابقة</h4>
                <p class="text-xs text-gray-500 mt-2">لم نتمكن من العثور على أي منتج يطابق خيارات البحث الحالية.</p>
                <a href="store.php" class="inline-block mt-6 px-6 py-2.5 bg-primary text-white text-xs font-bold rounded-xl shadow-md hover:bg-secondary transition">
                    عرض جميع المنتجات
                </a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <?php foreach ($subscriptions as $sub): ?>
                    <?php 
                        $hasMultipleOffers = isset($offersCountMap[$sub['id']]) && $offersCountMap[$sub['id']] > 0;
                        $featuresList = array_filter(explode(',', $sub['features'] ?? ''));
                    ?>
                    <div class="bg-white rounded-3xl border border-gray-200 overflow-hidden card-hover flex flex-col justify-between shadow-sm relative group">
                        
                        <!-- Top Badge -->
                        <?php if (!empty($sub['badge'])): ?>
                            <span class="absolute top-3 right-3 bg-secondary text-white text-[11px] font-black px-3 py-1 rounded-full shadow-md z-10">
                                <?php echo htmlspecialchars($sub['badge']); ?>
                            </span>
                        <?php endif; ?>

                        <div>
                            <!-- Product Image -->
                            <div class="h-48 overflow-hidden relative bg-gray-100">
                                <img src="<?php echo htmlspecialchars($sub['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($sub['title']); ?>" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                     onerror="this.src='https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&q=80&w=600'">
                                <div class="absolute inset-0 bg-gradient-to-t from-dark/60 via-transparent to-transparent"></div>
                                <span class="absolute bottom-3 left-3 bg-dark/80 backdrop-blur-md text-gray-200 text-[10px] font-bold px-2.5 py-1 rounded-lg">
                                    <i class="fas <?php echo htmlspecialchars($sub['category_icon'] ?? 'fa-tag'); ?> ml-1 text-secondary"></i>
                                    <?php echo htmlspecialchars($sub['category_name']); ?>
                                </span>
                            </div>

                            <!-- Product Content -->
                            <div class="p-5">
                                <h3 class="font-black text-gray-900 text-base mb-2 group-hover:text-secondary transition line-clamp-1">
                                    <?php echo htmlspecialchars($sub['title']); ?>
                                </h3>
                                <p class="text-gray-600 text-xs leading-relaxed line-clamp-2 mb-4">
                                    <?php echo htmlspecialchars($sub['description']); ?>
                                </p>

                                <!-- Key Features Checklist Preview -->
                                <?php if (!empty($featuresList)): ?>
                                    <div class="space-y-1.5 mb-4">
                                        <?php foreach (array_slice($featuresList, 0, 2) as $feat): ?>
                                            <div class="flex items-center gap-2 text-xs text-gray-600">
                                                <i class="fas fa-check-circle text-emerald-500 text-xs shrink-0"></i>
                                                <span class="truncate"><?php echo htmlspecialchars(trim($feat)); ?></span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Card Footer & Price/Action -->
                        <div class="p-5 pt-0 border-t border-gray-100/80 mt-auto">
                            <div class="flex items-center justify-between pt-3 mb-3">
                                <div>
                                    <span class="text-[10px] text-gray-500 block font-semibold">يبدأ السعر من</span>
                                    <div class="flex items-baseline gap-1">
                                        <span class="font-extrabold text-primary text-lg">
                                            <?php echo number_format($sub['price_sdg'], 0); ?>
                                        </span>
                                        <span class="text-xs font-bold text-secondary">ج.س</span>
                                    </div>
                                </div>
                                <?php if (!empty($sub['price_usd'])): ?>
                                    <span class="text-xs font-bold text-gray-500 bg-gray-100 px-2.5 py-1 rounded-lg">
                                        $<?php echo number_format($sub['price_usd'], 2); ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <a href="product.php?id=<?php echo $sub['id']; ?>" 
                               class="w-full py-3 bg-gradient-to-r from-primary to-secondary text-white font-extrabold rounded-xl shadow-md hover:shadow-lg transition text-xs flex items-center justify-center gap-2 group-hover:from-secondary group-hover:to-primary">
                                <span><?php echo $hasMultipleOffers ? 'عرض العروض والأسعار' : 'تفاصيل المنتج والطلب'; ?></span>
                                <i class="fas fa-arrow-left text-xs transition-transform group-hover:-translate-x-1"></i>
                            </a>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
