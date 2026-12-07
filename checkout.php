<?php
// checkout.php
require_once 'config.php';

$subscriptionId = intval($_GET['subscription_id'] ?? $_POST['subscription_id'] ?? 0);
$offerId = intval($_GET['offer_id'] ?? $_POST['offer_id'] ?? 0);

if ($subscriptionId <= 0) {
    header('Location: store.php');
    exit;
}

// Fetch Product
$product = null;
try {
    $stmt = $pdo->prepare("SELECT s.*, c.name as category_name FROM subscriptions s JOIN subscription_categories c ON s.category_id = c.id WHERE s.id = ? AND s.status = 'active'");
    $stmt->execute([$subscriptionId]);
    $product = $stmt->fetch();
} catch (PDOException $e) {}

if (!$product) {
    header('Location: store.php');
    exit;
}

// Fetch Offer/Plan details
$selectedOffer = null;
if ($offerId > 0) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM subscription_offers WHERE id = ? AND subscription_id = ? AND status = 'active'");
        $stmt->execute([$offerId, $subscriptionId]);
        $selectedOffer = $stmt->fetch();
    } catch (PDOException $e) {}
}

// Fallback to base product if no valid offer matched
if (!$selectedOffer) {
    $selectedOffer = [
        'id' => 0,
        'title' => $product['title'] . ' (' . ($product['duration'] ?? 'محدد') . ')',
        'price_sdg' => $product['price_sdg'],
        'price_usd' => $product['price_usd'],
        'duration' => $product['duration'] ?? 'محدد',
        'badge' => $product['badge']
    ];
}

// Fetch Available Payment Methods
$paymentMethods = [];
try {
    $stmt = $pdo->query("SELECT * FROM payment_methods WHERE status = 'active' ORDER BY id ASC");
    $paymentMethods = $stmt->fetchAll();
} catch (PDOException $e) {}

// Handle Order Form Submission
$orderSubmitted = false;
$generatedOrderNumber = '';
$alertMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'complete_order') {
    $customerName = clean($_POST['customer_name'] ?? '');
    $customerPhone = clean($_POST['customer_phone'] ?? '');
    $accountEmail = clean($_POST['account_email'] ?? '');
    $accountPassword = clean($_POST['account_password'] ?? '');
    $has2fa = clean($_POST['has_2fa'] ?? 'no');
    $twoFactorCode = clean($_POST['two_factor_code'] ?? '');
    $paymentMethod = clean($_POST['payment_method'] ?? 'بنكك');
    $transactionNumber = clean($_POST['transaction_number'] ?? '');
    $notes = clean($_POST['notes'] ?? '');

    if (empty($customerName) || empty($customerPhone)) {
        $alertMessage = 'يرجى ملء جميع الحقول المطلوبة (الاسم ورقم الجوال)';
    } else {
        // Handle receipt image upload
        $receiptPath = null;
        if (isset($_FILES['payment_receipt']) && $_FILES['payment_receipt']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/uploads/receipts/';
            if (!file_exists($uploadDir)) {
                @mkdir($uploadDir, 0777, true);
            }
            $fileExt = strtolower(pathinfo($_FILES['payment_receipt']['name'], PATHINFO_EXTENSION));
            $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];
            
            if (in_array($fileExt, $allowedExts)) {
                $newFileName = 'receipt_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;
                $targetFile = $uploadDir . $newFileName;
                if (move_uploaded_file($_FILES['payment_receipt']['tmp_name'], $targetFile)) {
                    $receiptPath = 'uploads/receipts/' . $newFileName;
                }
            }
        }

        // Generate Order Number (#KH-XXXXX)
        $generatedOrderNumber = 'KH-' . rand(10000, 99999);
        $itemName = $product['title'] . ' - ' . $selectedOffer['title'];
        $amountSdg = floatval($selectedOffer['price_sdg']);

        try {
            $stmt = $pdo->prepare("INSERT INTO service_orders 
                (order_number, order_type, item_name, customer_name, customer_phone, account_email, account_password, has_2fa, two_factor_code, payment_method, transaction_number, payment_receipt, amount_sdg, notes, status) 
                VALUES (?, 'subscription', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
            
            $stmt->execute([
                $generatedOrderNumber,
                $itemName,
                $customerName,
                $customerPhone,
                $accountEmail,
                $accountPassword,
                $has2fa,
                $twoFactorCode,
                $paymentMethod,
                $transactionNumber,
                $receiptPath,
                $amountSdg,
                $notes
            ]);

            $orderSubmitted = true;
        } catch (PDOException $e) {
            $alertMessage = 'حدث خطأ أثناء حفظ الطلب: ' . $e->getMessage();
        }
    }
}

$pageTitle = 'إكمال الطلب والدفع';
require_once 'includes/header.php';
?>

<!-- Checkout Container -->
<section class="py-10 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <?php if ($orderSubmitted): ?>
            <!-- Order Success Confirmation Box -->
            <div class="bg-white rounded-3xl p-8 sm:p-12 border border-gray-200 shadow-2xl text-center space-y-6 animate-fadeIn my-6">
                <div class="w-20 h-20 bg-emerald-50 rounded-full flex items-center justify-center text-emerald-500 text-4xl mx-auto border-2 border-emerald-200 shadow-lg shadow-emerald-500/10">
                    <i class="fas fa-check-circle"></i>
                </div>

                <div>
                    <span class="bg-emerald-100 text-emerald-800 text-xs font-black px-4 py-1.5 rounded-full inline-block mb-3">
                        تم استلام طلبك بنجاح ✅
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black text-primary">شكراً لك، تم تسجيل طلبك!</h2>
                    <p class="text-gray-600 text-sm mt-2 max-w-md mx-auto">
                        يقوم فريق خدماتي بمراجعة وتفعيل طلبك حالياً خلال وقت قياسي. يمكنك تتبع حالة الطلب في أي وقت.
                    </p>
                </div>

                <!-- Order Details Card -->
                <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 text-right space-y-3 max-w-md mx-auto text-xs">
                    <div class="flex justify-between items-center pb-3 border-b border-gray-200">
                        <span class="text-gray-500 font-bold">رقم الطلب الخاص بك:</span>
                        <div class="flex items-center gap-2">
                            <span class="text-base font-black text-secondary dir-ltr"><?php echo htmlspecialchars($generatedOrderNumber); ?></span>
                            <button onclick="navigator.clipboard.writeText('<?php echo $generatedOrderNumber; ?>'); showToast('تم نسخ رقم الطلب بنجاح');" 
                                    class="p-1 text-gray-500 hover:text-secondary" title="نسخ">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>
                    <p><strong>الخدمة / المنتج:</strong> <?php echo htmlspecialchars($product['title']); ?></p>
                    <p><strong>الخطة المحددة:</strong> <?php echo htmlspecialchars($selectedOffer['title']); ?></p>
                    <p><strong>المبلغ المطلوب:</strong> <span class="font-bold text-primary"><?php echo number_format($selectedOffer['price_sdg'], 0); ?> ج.س</span></p>
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
                    <button onclick="openTrackingModal(); document.getElementById('track-order-id').value='<?php echo $generatedOrderNumber; ?>';" 
                            class="w-full sm:w-auto px-8 py-3.5 bg-gradient-to-r from-primary to-secondary text-white font-bold rounded-2xl shadow-lg hover:shadow-xl transition text-xs">
                        <i class="fas fa-search ml-1"></i> تتبع الطلب الآن
                    </button>
                    <a href="store.php" class="w-full sm:w-auto px-8 py-3.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-2xl transition text-xs">
                        العودة للمتجر
                    </a>
                </div>
            </div>

        <?php else: ?>
            
            <!-- Checkout Header -->
            <div class="mb-8 text-center sm:text-right">
                <a href="product.php?id=<?php echo $product['id']; ?>" class="inline-flex items-center gap-2 text-xs font-bold text-gray-500 hover:text-secondary mb-3">
                    <i class="fas fa-arrow-right"></i> العودة لتفاصيل المنتج
                </a>
                <h1 class="text-2xl sm:text-3xl font-black text-primary">إكمال الطلب وتفاصيل الدفع</h1>
                <p class="text-xs sm:text-sm text-gray-600 mt-1">أدخل بياناتك واختر طريقة الدفع المناسبة لإتمام تفعيل الخدمة.</p>
            </div>

            <?php if (!empty($alertMessage)): ?>
                <div class="p-4 mb-6 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs font-bold flex items-center gap-2">
                    <i class="fas fa-exclamation-circle text-base text-rose-500"></i>
                    <span><?php echo htmlspecialchars($alertMessage); ?></span>
                </div>
            <?php endif; ?>

            <form action="checkout.php?subscription_id=<?php echo $product['id']; ?>&offer_id=<?php echo $selectedOffer['id']; ?>" 
                  method="POST" 
                  enctype="multipart/form-data" 
                  class="space-y-8">
                
                <input type="hidden" name="action" value="complete_order">
                <input type="hidden" name="subscription_id" value="<?php echo $product['id']; ?>">
                <input type="hidden" name="offer_id" value="<?php echo $selectedOffer['id']; ?>">

                <!-- Selected Product Summary Card -->
                <div class="bg-white rounded-3xl p-6 border border-gray-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-4 text-right">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                             alt="<?php echo htmlspecialchars($product['title']); ?>" 
                             class="w-16 h-16 rounded-2xl object-cover shrink-0 border border-gray-200">
                        <div>
                            <span class="text-[10px] font-bold text-secondary bg-secondary/10 px-2.5 py-0.5 rounded-full">
                                <?php echo htmlspecialchars($product['category_name']); ?>
                            </span>
                            <h3 class="font-extrabold text-gray-900 text-base mt-1"><?php echo htmlspecialchars($product['title']); ?></h3>
                            <p class="text-xs text-gray-500">الخطة: <strong class="text-primary"><?php echo htmlspecialchars($selectedOffer['title']); ?></strong></p>
                        </div>
                    </div>

                    <div class="text-center sm:text-left bg-gray-50 p-3 sm:p-4 rounded-2xl border border-gray-100 min-w-[160px]">
                        <span class="text-[10px] text-gray-500 block font-semibold">المبلغ المستحق</span>
                        <div class="font-black text-primary text-xl">
                            <?php echo number_format($selectedOffer['price_sdg'], 0); ?> <span class="text-xs text-secondary">ج.س</span>
                        </div>
                        <?php if (!empty($selectedOffer['price_usd'])): ?>
                            <span class="text-[10px] text-gray-500 font-bold block">$<?php echo number_format($selectedOffer['price_usd'], 2); ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Customer Details Section -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-200 shadow-sm space-y-6">
                    <h3 class="text-base font-extrabold text-primary flex items-center gap-2 border-b border-gray-100 pb-3">
                        <i class="fas fa-user-edit text-secondary"></i> بيانات المشترك والتفعيل
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">اسمك الكامل <span class="text-rose-500">*</span></label>
                            <input type="text" name="customer_name" required placeholder="أدخل اسمك الكريـم" 
                                   class="w-full px-4 py-3 rounded-2xl border border-gray-300 focus:ring-2 focus:ring-secondary outline-none text-xs">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">رقم الواتساب / الجوال <span class="text-rose-500">*</span></label>
                            <input type="text" name="customer_phone" required placeholder="مثال: 0912345678" 
                                   class="w-full px-4 py-3 rounded-2xl border border-gray-300 focus:ring-2 focus:ring-secondary outline-none text-xs dir-ltr">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">البريد الإلكتروني الحساب (اختياري / للخدمة)</label>
                            <input type="email" name="account_email" placeholder="example@email.com" 
                                   class="w-full px-4 py-3 rounded-2xl border border-gray-300 focus:ring-2 focus:ring-secondary outline-none text-xs dir-ltr">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">كلمة المرور الحساب / الأيدي Player ID</label>
                            <input type="text" name="account_password" placeholder="أدخل الأيدي أو كلمة مرور الحساب للتفعيل" 
                                   class="w-full px-4 py-3 rounded-2xl border border-gray-300 focus:ring-2 focus:ring-secondary outline-none text-xs dir-ltr">
                        </div>
                    </div>

                    <!-- 2FA Optional Toggle -->
                    <div class="p-4 bg-amber-50/60 rounded-2xl border border-amber-200/80 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-amber-900">هل يحتوي حسابك على مصادقة ثنائية 2FA؟</span>
                            <div class="flex items-center gap-4 text-xs font-bold">
                                <label class="flex items-center gap-1.5 cursor-pointer">
                                    <input type="radio" name="has_2fa" value="no" checked onclick="document.getElementById('2fa-code-box').classList.add('hidden')">
                                    <span>لا</span>
                                </label>
                                <label class="flex items-center gap-1.5 cursor-pointer">
                                    <input type="radio" name="has_2fa" value="yes" onclick="document.getElementById('2fa-code-box').classList.remove('hidden')">
                                    <span>نعم</span>
                                </label>
                            </div>
                        </div>

                        <div id="2fa-code-box" class="hidden pt-2">
                            <label class="block text-xs font-bold text-amber-900 mb-1">أكواد المصادقة 2FA احتياطية (Backup Codes)</label>
                            <input type="text" name="two_factor_code" placeholder="أدخل أكواد التفعيل الاحتياطية لتسريع الدخول" 
                                   class="w-full px-4 py-2.5 rounded-xl border border-amber-300 text-xs dir-ltr">
                        </div>
                    </div>
                </div>

                <!-- Payment Methods Section -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-200 shadow-sm space-y-6">
                    <h3 class="text-base font-extrabold text-primary flex items-center gap-2 border-b border-gray-100 pb-3">
                        <i class="fas fa-wallet text-secondary"></i> اختر وسيلة الدفع المناسبة
                    </h3>

                    <?php if (empty($paymentMethods)): ?>
                        <!-- Fallback Payment Info -->
                        <div class="p-4 bg-blue-50 border border-blue-200 text-blue-900 rounded-2xl text-xs space-y-2">
                            <p class="font-bold"><i class="fas fa-university"></i> التحويل عبر تطبيق بنكك (تطبيق بنك الخرطوم)</p>
                            <p class="dir-ltr font-mono font-bold text-sm">حساب بنكك: 2849102 / باسم: خدماتي للحلول الإلكترونية</p>
                        </div>
                    <?php else: ?>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <?php foreach ($paymentMethods as $idx => $pm): ?>
                                <label class="cursor-pointer group">
                                    <input type="radio" name="payment_method" value="<?php echo htmlspecialchars($pm['name']); ?>" 
                                           class="peer sr-only" <?php echo $idx === 0 ? 'checked' : ''; ?>
                                           onchange="showPaymentInfo('pm-info-<?php echo $pm['id']; ?>')">
                                    <div class="p-4 rounded-2xl border-2 border-gray-200 peer-checked:border-secondary peer-checked:bg-secondary/5 transition-all text-center space-y-1">
                                        <i class="fas fa-credit-card text-secondary text-lg mb-1"></i>
                                        <h4 class="font-extrabold text-xs text-gray-900"><?php echo htmlspecialchars($pm['name']); ?></h4>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>

                        <!-- Payment Details Instructions Cards -->
                        <?php foreach ($paymentMethods as $idx => $pm): ?>
                            <div id="pm-info-<?php echo $pm['id']; ?>" class="payment-info-box p-5 bg-gradient-to-br from-slate-900 to-primary text-white rounded-2xl shadow-lg space-y-2 text-xs <?php echo $idx !== 0 ? 'hidden' : ''; ?>">
                                <div class="flex items-center justify-between border-b border-white/10 pb-2">
                                    <span class="font-bold text-secondary">تفاصيل الحساب للتحويل:</span>
                                    <span class="font-bold text-gray-300"><?php echo htmlspecialchars($pm['name']); ?></span>
                                </div>
                                <div class="flex items-center justify-between py-1">
                                    <span class="text-gray-300">رقم الحساب / المحفظة:</span>
                                    <div class="flex items-center gap-2">
                                        <span class="font-black text-white text-sm font-mono dir-ltr"><?php echo htmlspecialchars($pm['account_number']); ?></span>
                                        <button type="button" onclick="navigator.clipboard.writeText('<?php echo $pm['account_number']; ?>'); showToast('تم نسخ رقم الحساب بنجاح');" class="text-secondary hover:text-white">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                                <?php if (!empty($pm['account_name'])): ?>
                                    <p><strong>اسم الحساب:</strong> <?php echo htmlspecialchars($pm['account_name']); ?></p>
                                <?php endif; ?>
                                <?php if (!empty($pm['instructions'])): ?>
                                    <p class="text-[11px] text-gray-300 pt-2 border-t border-white/10"><strong>ملاحظات:</strong> <?php echo htmlspecialchars($pm['instructions']); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <!-- Upload Proof & Transaction Reference -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-gray-100">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">رقم المعاملة / العملية (اختياري)</label>
                            <input type="text" name="transaction_number" placeholder="أدخل رقم العملية المذكور في الأشعار" 
                                   class="w-full px-4 py-3 rounded-2xl border border-gray-300 focus:ring-2 focus:ring-secondary outline-none text-xs dir-ltr">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">إرفاق صورة إشعار التحويل</label>
                            <input type="file" name="payment_receipt" accept="image/*,.pdf" 
                                   class="w-full text-xs text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-secondary/10 file:text-secondary hover:file:bg-secondary/20 cursor-pointer">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-2">ملاحظات إضافية للطلب (اختياري)</label>
                        <textarea name="notes" rows="2" placeholder="أي تفاصيل أخرى تود إرفاقها لمشرف التفعيل..." 
                                  class="w-full px-4 py-3 rounded-2xl border border-gray-300 focus:ring-2 focus:ring-secondary outline-none text-xs"></textarea>
                    </div>

                </div>

                <!-- Submit Button -->
                <button type="submit" 
                        class="w-full py-4 bg-gradient-to-r from-primary via-secondary to-primary bg-size-200 text-white font-black text-base rounded-2xl shadow-xl hover:shadow-2xl hover:scale-[1.01] transition-all flex items-center justify-center gap-2">
                    <i class="fas fa-check-circle"></i>
                    <span>إرسال الطلب وإكمال التفعيل الآن</span>
                </button>

            </form>

        <?php endif; ?>

    </div>
</section>

<script>
    function showPaymentInfo(targetId) {
        document.querySelectorAll('.payment-info-box').forEach(el => el.classList.add('hidden'));
        const target = document.getElementById(targetId);
        if (target) target.classList.remove('hidden');
    }
</script>

<?php require_once 'includes/footer.php'; ?>
