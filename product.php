<?php
// product.php
require_once 'config.php';

$productId = intval($_GET['id'] ?? 0);

if ($productId <= 0) {
    header('Location: store.php');
    exit;
}

// Fetch Product Details
$product = null;
try {
    $stmt = $pdo->prepare("SELECT s.*, c.name as category_name, c.slug as category_slug, c.icon as category_icon 
                           FROM subscriptions s 
                           JOIN subscription_categories c ON s.category_id = c.id 
                           WHERE s.id = ? AND s.status = 'active'");
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
} catch (PDOException $e) {}

if (!$product) {
    header('Location: store.php');
    exit;
}

// Fetch Product Offers/Plans
$offers = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM subscription_offers WHERE subscription_id = ? AND status = 'active' ORDER BY price_sdg ASC");
    $stmt->execute([$productId]);
    $offers = $stmt->fetchAll();
} catch (PDOException $e) {}

// If no custom offers in DB, create default plan from base subscription
if (empty($offers)) {
    $offers = [
        [
            'id' => 0,
            'subscription_id' => $product['id'],
            'title' => $product['title'] . ' (' . ($product['duration'] ?? 'الخطة الأساسية') . ')',
            'price_sdg' => $product['price_sdg'],
            'price_usd' => $product['price_usd'],
            'duration' => $product['duration'] ?? 'محدد',
            'badge' => $product['badge'] ?? 'الأساسي',
            'features' => $product['features']
        ]
    ];
}

$pageTitle = $product['title'];
$featuresList = array_filter(explode(',', $product['features'] ?? ''));

require_once 'includes/header.php';
?>

<!-- Product Header & Breadcrumb -->
<div class="bg-gray-100/70 border-b border-gray-200 py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs font-bold text-gray-500">
            <a href="index.php" class="hover:text-secondary">الرئيسية</a>
            <i class="fas fa-chevron-left text-[10px]"></i>
            <a href="store.php" class="hover:text-secondary">المتجر</a>
            <i class="fas fa-chevron-left text-[10px]"></i>
            <a href="store.php?category=<?php echo htmlspecialchars($product['category_slug']); ?>" class="hover:text-secondary">
                <?php echo htmlspecialchars($product['category_name']); ?>
            </a>
            <i class="fas fa-chevron-left text-[10px]"></i>
            <span class="text-primary truncate"><?php echo htmlspecialchars($product['title']); ?></span>
        </nav>
    </div>
</div>

<!-- Main Product View Section -->
<section class="py-10 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            
            <!-- Right Column: Product Image & Detailed Information -->
            <div class="lg:col-span-7 space-y-8">
                
                <!-- Product Cover Image Card -->
                <div class="bg-gray-50 rounded-3xl overflow-hidden border border-gray-200 relative shadow-sm group">
                    <div class="h-64 sm:h-96 relative overflow-hidden">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                             alt="<?php echo htmlspecialchars($product['title']); ?>" 
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                             onerror="this.src='https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&q=80&w=600'">
                        <div class="absolute inset-0 bg-gradient-to-t from-dark/80 via-transparent to-transparent"></div>
                        
                        <!-- Badges -->
                        <div class="absolute top-4 right-4 flex items-center gap-2">
                            <span class="bg-secondary text-white text-xs font-black px-3.5 py-1.5 rounded-full shadow-lg">
                                <i class="fas <?php echo htmlspecialchars($product['category_icon'] ?? 'fa-tag'); ?> ml-1"></i>
                                <?php echo htmlspecialchars($product['category_name']); ?>
                            </span>
                            <?php if (!empty($product['badge'])): ?>
                                <span class="bg-amber-500 text-white text-xs font-black px-3 py-1.5 rounded-full shadow-lg">
                                    <?php echo htmlspecialchars($product['badge']); ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Availability Status -->
                        <div class="absolute bottom-4 right-4">
                            <span class="inline-flex items-center gap-1.5 bg-emerald-500/90 backdrop-blur-md text-white text-xs font-bold px-3 py-1 rounded-full shadow-md">
                                <span class="w-2 h-2 rounded-full bg-white animate-ping"></span>
                                متوفر وتفعيل فوري
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Product Title & Full Description -->
                <div class="space-y-4">
                    <h1 class="text-2xl sm:text-3xl font-black text-primary leading-tight">
                        <?php echo htmlspecialchars($product['title']); ?>
                    </h1>
                    <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                        <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                    </p>
                </div>

                <!-- Features Checklist -->
                <?php if (!empty($featuresList)): ?>
                    <div class="bg-blue-50/60 rounded-3xl p-6 border border-blue-100/80 space-y-4">
                        <h3 class="font-extrabold text-primary text-base flex items-center gap-2">
                            <i class="fas fa-shield-alt text-secondary"></i> مميزات وحقوق الخدمة
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <?php foreach ($featuresList as $feat): ?>
                                <div class="flex items-center gap-3 bg-white p-3 rounded-2xl border border-blue-100 shadow-sm text-xs font-bold text-gray-700">
                                    <div class="w-6 h-6 rounded-xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center shrink-0">
                                        <i class="fas fa-check text-xs"></i>
                                    </div>
                                    <span><?php echo htmlspecialchars(trim($feat)); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Support & Guarantee Card -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-center">
                    <div class="bg-gray-50 p-4 rounded-2xl border border-gray-200">
                        <i class="fas fa-bolt text-secondary text-xl mb-2"></i>
                        <h4 class="font-bold text-xs text-primary">تفعيل سريع</h4>
                        <p class="text-[10px] text-gray-500">معالجة فورية خلال دقائق</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-2xl border border-gray-200">
                        <i class="fas fa-user-shield text-emerald-500 text-xl mb-2"></i>
                        <h4 class="font-bold text-xs text-primary">ضمان كامل</h4>
                        <p class="text-[10px] text-gray-500">حماية واسترجاع مضمون</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-2xl border border-gray-200">
                        <i class="fas fa-headset text-indigo-500 text-xl mb-2"></i>
                        <h4 class="font-bold text-xs text-primary">دعم 24/7</h4>
                        <p class="text-[10px] text-gray-500">خدمة عملاء متواصلة</p>
                    </div>
                </div>

            </div>

            <!-- Left Column: Interactive Multi-Offer Selector & Order Form -->
            <div class="lg:col-span-5 sticky top-24">
                
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-200 shadow-xl space-y-6">
                    
                    <div>
                        <span class="text-xs font-bold text-secondary uppercase tracking-wider block mb-1">الخطوة 1 من 2</span>
                        <h2 class="text-xl font-black text-primary flex items-center gap-2">
                            اختر العرض والخطة المناسبة
                        </h2>
                        <p class="text-xs text-gray-500 mt-1">انقر على الخطة المفضلة للانتقال لإكمال الطلب</p>
                    </div>

                    <!-- Offers List Selection Cards -->
                    <form id="offer-selection-form" action="checkout.php" method="GET" class="space-y-3">
                        <input type="hidden" name="subscription_id" value="<?php echo $product['id']; ?>">
                        
                        <?php foreach ($offers as $idx => $off): ?>
                            <?php 
                                $isFirst = ($idx === 0);
                                $offId = $off['id'];
                                $offTitle = $off['title'];
                                $offPriceSdg = $off['price_sdg'];
                                $offPriceUsd = $off['price_usd'];
                                $offDuration = $off['duration'] ?? 'المدة المفردة';
                                $offBadge = $off['badge'];
                            ?>
                            <label class="relative block cursor-pointer group">
                                <input type="radio" name="offer_id" value="<?php echo $offId; ?>" 
                                       class="peer sr-only" 
                                       <?php echo $isFirst ? 'checked' : ''; ?>
                                       onchange="updateSelectedPrice('<?php echo number_format($offPriceSdg, 0); ?>', '<?php echo $offPriceUsd ? number_format($offPriceUsd, 2) : ''; ?>', '<?php echo htmlspecialchars($offTitle); ?>')">
                                
                                <div class="p-4 rounded-2xl border-2 border-gray-200 peer-checked:border-secondary peer-checked:bg-secondary/5 transition-all flex items-center justify-between shadow-sm hover:border-secondary/50">
                                    
                                    <div class="flex items-center gap-3">
                                        <div class="w-5 h-5 rounded-full border-2 border-gray-300 peer-checked:border-secondary peer-checked:bg-secondary flex items-center justify-center text-white text-[10px] shrink-0">
                                            <i class="fas fa-check opacity-0 peer-checked:opacity-100"></i>
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <h4 class="font-black text-gray-900 text-sm"><?php echo htmlspecialchars($offTitle); ?></h4>
                                                <?php if (!empty($offBadge)): ?>
                                                    <span class="bg-amber-500 text-white text-[9px] font-bold px-2 py-0.5 rounded-full">
                                                        <?php echo htmlspecialchars($offBadge); ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            <span class="text-[11px] text-gray-500 font-semibold block">المدة: <?php echo htmlspecialchars($offDuration); ?></span>
                                        </div>
                                    </div>

                                    <div class="text-left shrink-0">
                                        <div class="font-black text-primary text-base">
                                            <?php echo number_format($offPriceSdg, 0); ?> <span class="text-xs text-secondary">ج.س</span>
                                        </div>
                                        <?php if (!empty($offPriceUsd)): ?>
                                            <span class="text-[10px] text-gray-500 font-bold block">$<?php echo number_format($offPriceUsd, 2); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </label>
                        <?php endforeach; ?>

                        <!-- Selected Price & CTA -->
                        <div class="pt-4 border-t border-gray-100 space-y-4">
                            <div class="bg-gray-50 p-4 rounded-2xl flex items-center justify-between border border-gray-200">
                                <div>
                                    <span class="text-xs text-gray-500 block font-semibold">المبلغ الإجمالي المطلوب:</span>
                                    <h3 id="display-sdg-price" class="text-2xl font-black text-primary">
                                        <?php echo number_format($offers[0]['price_sdg'], 0); ?> <span class="text-sm text-secondary font-bold">ج.س</span>
                                    </h3>
                                </div>
                                <div id="display-usd-price" class="text-right text-xs font-bold text-gray-500">
                                    <?php if (!empty($offers[0]['price_usd'])): ?>
                                        <span class="bg-white px-3 py-1 rounded-xl border shadow-sm">$<?php echo number_format($offers[0]['price_usd'], 2); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <button type="submit" 
                                    class="w-full py-4 bg-gradient-to-r from-primary via-secondary to-primary bg-size-200 text-white font-black text-sm rounded-2xl shadow-xl hover:shadow-2xl hover:scale-[1.02] transition-all flex items-center justify-center gap-2">
                                <i class="fas fa-shopping-cart"></i>
                                <span>متابعة وإكمال الطلب الآن</span>
                                <i class="fas fa-arrow-left text-xs"></i>
                            </button>
                        </div>
                    </form>

                </div>

            </div>

        </div>

    </div>
</section>

<!-- Mobile Sticky Bottom Action Bar -->
<div class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-white/95 backdrop-blur-md border-t border-gray-200 p-4 shadow-2xl">
    <div class="max-w-md mx-auto flex items-center justify-between gap-4">
        <div>
            <span id="mobile-selected-title" class="text-xs font-bold text-gray-700 block truncate max-w-[140px]">
                <?php echo htmlspecialchars($offers[0]['title']); ?>
            </span>
            <div id="mobile-selected-price" class="text-lg font-black text-primary leading-tight">
                <?php echo number_format($offers[0]['price_sdg'], 0); ?> <span class="text-xs text-secondary">ج.س</span>
            </div>
        </div>
        <button onclick="document.getElementById('offer-selection-form').submit()" 
                class="flex-1 py-3 px-4 bg-gradient-to-r from-primary to-secondary text-white font-black text-xs rounded-xl shadow-lg flex items-center justify-center gap-2">
            <span>إكمال الطلب</span>
            <i class="fas fa-arrow-left"></i>
        </button>
    </div>
</div>

<script>
    function updateSelectedPrice(priceSdg, priceUsd, offerTitle) {
        document.getElementById('display-sdg-price').innerHTML = `${priceSdg} <span class="text-sm text-secondary font-bold">ج.س</span>`;
        
        const usdContainer = document.getElementById('display-usd-price');
        if (priceUsd && priceUsd !== '') {
            usdContainer.innerHTML = `<span class="bg-white px-3 py-1 rounded-xl border shadow-sm">$${priceUsd}</span>`;
        } else {
            usdContainer.innerHTML = '';
        }

        // Mobile sticky bar update
        const mobileTitle = document.getElementById('mobile-selected-title');
        const mobilePrice = document.getElementById('mobile-selected-price');
        if (mobileTitle) mobileTitle.innerText = offerTitle;
        if (mobilePrice) mobilePrice.innerHTML = `${priceSdg} <span class="text-xs text-secondary">ج.س</span>`;
    }
</script>

<?php require_once 'includes/footer.php'; ?>
