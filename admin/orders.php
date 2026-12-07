<?php
require_once '../config.php';

if (!isAdminLoggedIn()) { redirect('login.php'); }

$userRole = $_SESSION['admin_role'] ?? 'admin';
$adminName = $_SESSION['admin_name'] ?? 'مشرف';
$alert = '';

// ============================================
// معالجة إجراءات المرحلة المالية (Finance Actions)
// ============================================
if (isset($_GET['action']) && isset($_GET['id'])) {
    $act = clean($_GET['action']);
    $id = intval($_GET['id']);
    
    // إجراء المالية: تأكيد صحة التحويل والدفع
    if ($act === 'confirm_payment' && hasRole(['financial', 'super_admin'])) {
        try {
            $stmt = $pdo->prepare("UPDATE service_orders SET payment_status = 'confirmed', payment_verified_by = ? WHERE id = ?");
            $stmt->execute([$adminName, $id]);
            $alert = showAlert('تم تأكيد صحة الدفع والتحويل بنجاح. الطلب الآن بطابور التنفيذ!', 'success');
        } catch (PDOException $e) {
            $alert = showAlert('حدث خطأ في تحديث حالة الدفع.', 'error');
        }
    }

    // إجراء المالية: رفض التحويل والدفع
    if ($act === 'reject_payment' && hasRole(['financial', 'super_admin'])) {
        try {
            $stmt = $pdo->prepare("UPDATE service_orders SET payment_status = 'rejected', status = 'rejected', rejection_reason = 'رفض التحويل من القسم المالي: الإشعار غير واضح أو رقم المعاملة غير متطابق', payment_verified_by = ? WHERE id = ?");
            $stmt->execute([$adminName, $id]);
            $alert = showAlert('تم تسجيل رفض التحويل المالي وتغيير حالة الطلب لمرفوض.', 'warning');
        } catch (PDOException $e) {
            $alert = showAlert('حدث خطأ أثناء رفض الدفع.', 'error');
        }
    }
}

// ============================================
// معالجة إجراءات مرحلة التنفيذ والتفعيل (Executor Actions)
// ============================================
if (isset($_GET['status']) && isset($_GET['id'])) {
    $status = clean($_GET['status']);
    $id = intval($_GET['id']);
    $reason = isset($_GET['reason']) ? clean($_GET['reason']) : null;
    
    if (in_array($status, ['pending', 'on_hold_2fa', 'completed', 'rejected', 'cancelled'])) {
        if (hasRole(['executor', 'super_admin', 'support'])) {
            try {
                if ($status === 'rejected' && !empty($reason)) {
                    $stmt = $pdo->prepare("UPDATE service_orders SET status = ?, rejection_reason = ?, executed_by = ? WHERE id = ?");
                    $stmt->execute([$status, $reason, $adminName, $id]);
                } else {
                    $stmt = $pdo->prepare("UPDATE service_orders SET status = ?, executed_by = ? WHERE id = ?");
                    $stmt->execute([$status, $adminName, $id]);
                }
                $alert = showAlert('تم تحديث حالة تفعيل الطلب بنجاح بواسكة (' . clean($adminName) . ').', 'success');
            } catch (PDOException $e) {
                $alert = showAlert('فشل تحديث حالة الطلب.', 'error');
            }
        }
    }
}

// حذف طلب (مدير النظام فقط)
if (isset($_GET['delete']) && hasRole(['super_admin'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM service_orders WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        redirect('orders.php');
    } catch (PDOException $e) {}
}

// ============================================
// التصفية والاستعلام
// ============================================
$filterStatus = isset($_GET['filter']) ? clean($_GET['filter']) : 'all';

$orders = [];
try {
    if ($filterStatus === 'unpaid') {
        $stmt = $pdo->query("SELECT * FROM service_orders WHERE payment_status = 'unpaid' AND status != 'rejected' ORDER BY created_at DESC");
    } elseif ($filterStatus === 'confirmed_unexecuted') {
        $stmt = $pdo->query("SELECT * FROM service_orders WHERE payment_status = 'confirmed' AND status = 'pending' ORDER BY created_at DESC");
    } elseif ($filterStatus !== 'all' && in_array($filterStatus, ['pending', 'on_hold_2fa', 'completed', 'rejected', 'cancelled'])) {
        $stmt = $pdo->prepare("SELECT * FROM service_orders WHERE status = ? ORDER BY created_at DESC");
        $stmt->execute([$filterStatus]);
    } else {
        $stmt = $pdo->query("SELECT * FROM service_orders ORDER BY created_at DESC");
    }
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {}

$pageTitle = 'طلبات العملاء وإدارة التفعيل والمالية';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<div class="max-w-7xl mx-auto">
    
    <!-- Title & Filter Tabs -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-primary flex items-center gap-3">
                <i class="fas fa-shopping-bag text-secondary"></i> إدارة الطلبات والدورة العملية
            </h1>
            <p class="text-gray-500 text-xs sm:text-sm mt-1">مراجعة التحويلات المالية ⬅️ تفعيل واكتكال الخدمات ⬅️ ومتابعة الدعم الفني</p>
        </div>

        <!-- Role Indicator Badge -->
        <div>
            <?php echo getRoleBadge($userRole); ?>
        </div>
    </div>

    <!-- Filter Buttons Grid -->
    <div class="flex flex-wrap gap-2 mb-6 bg-white p-3 rounded-2xl border border-gray-100 shadow-sm">
        <a href="orders.php?filter=all" class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 <?php echo $filterStatus === 'all' ? 'bg-primary text-white shadow' : 'bg-gray-50 text-gray-700 hover:bg-gray-100'; ?>">
            <i class="fas fa-list"></i> الكل
        </a>
        
        <a href="orders.php?filter=unpaid" class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 <?php echo $filterStatus === 'unpaid' ? 'bg-amber-600 text-white shadow' : 'bg-amber-50 text-amber-800 hover:bg-amber-100 border border-amber-200'; ?>">
            <i class="fas fa-file-invoice-dollar"></i> طابور المالية (بانتظار تأكيد الدفع)
        </a>

        <a href="orders.php?filter=confirmed_unexecuted" class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 <?php echo $filterStatus === 'confirmed_unexecuted' ? 'bg-indigo-600 text-white shadow' : 'bg-indigo-50 text-indigo-800 hover:bg-indigo-100 border border-indigo-200'; ?>">
            <i class="fas fa-tasks"></i> طابور التنفيذ (جاهز للتفعيل)
        </a>

        <a href="orders.php?filter=pending" class="px-3.5 py-2 rounded-xl text-xs font-bold transition <?php echo $filterStatus === 'pending' ? 'bg-slate-800 text-white' : 'bg-gray-50 text-gray-700 hover:bg-gray-100'; ?>">
            قيد الانتظار
        </a>
        <a href="orders.php?filter=on_hold_2fa" class="px-3.5 py-2 rounded-xl text-xs font-bold transition <?php echo $filterStatus === 'on_hold_2fa' ? 'bg-blue-600 text-white' : 'bg-gray-50 text-gray-700 hover:bg-gray-100'; ?>">
            🔒 معلق (2FA)
        </a>
        <a href="orders.php?filter=completed" class="px-3.5 py-2 rounded-xl text-xs font-bold transition <?php echo $filterStatus === 'completed' ? 'bg-emerald-600 text-white' : 'bg-gray-50 text-gray-700 hover:bg-gray-100'; ?>">
            ✅ مكتمل
        </a>
        <a href="orders.php?filter=rejected" class="px-3.5 py-2 rounded-xl text-xs font-bold transition <?php echo $filterStatus === 'rejected' ? 'bg-rose-600 text-white' : 'bg-gray-50 text-gray-700 hover:bg-gray-100'; ?>">
            ❌ مرفوض
        </a>
    </div>

    <?php if ($alert): ?>
        <div class="mb-6"><?php echo $alert; ?></div>
    <?php endif; ?>

    <!-- ============================================ -->
    <!-- 📱 Responsive Cards View for Mobile (< 768px) -->
    <!-- ============================================ -->
    <div class="grid grid-cols-1 gap-4 md:hidden mb-8">
        <?php foreach ($orders as $order): ?>
            <?php
            $payStatus = $order['payment_status'] ?? 'unpaid';
            $payBadge = $payStatus === 'confirmed' 
                ? '<span class="bg-emerald-100 text-emerald-800 text-[10px] font-black px-2 py-0.5 rounded border border-emerald-300"><i class="fas fa-check-circle"></i> الدفع مؤكد</span>'
                : ($payStatus === 'rejected' 
                    ? '<span class="bg-rose-100 text-rose-800 text-[10px] font-black px-2 py-0.5 rounded border border-rose-300"><i class="fas fa-times-circle"></i> الدفع مرفوض</span>'
                    : '<span class="bg-amber-100 text-amber-800 text-[10px] font-black px-2 py-0.5 rounded border border-amber-300"><i class="fas fa-clock"></i> الدفع غير مراجع</span>');
            ?>
            <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm space-y-4 relative overflow-hidden">
                <!-- Header of Card -->
                <div class="flex justify-between items-start border-b border-gray-100 pb-3">
                    <div>
                        <span class="text-[10px] text-gray-400 font-mono block">رقم الطلب</span>
                        <span class="font-mono font-extrabold text-primary text-base"><?php echo clean($order['order_number'] ?? ('#' . $order['id'])); ?></span>
                        <div class="text-[10px] text-gray-400 mt-0.5"><?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></div>
                    </div>
                    <div class="flex flex-col items-end gap-1">
                        <?php echo $payBadge; ?>
                        <span class="text-xs font-bold text-primary bg-blue-50 px-2 py-0.5 rounded border border-blue-100">
                            <?php echo clean($order['item_name']); ?>
                        </span>
                    </div>
                </div>

                <!-- Customer Details -->
                <div class="bg-slate-50 p-3 rounded-xl space-y-2 text-xs">
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-gray-800 text-sm"><?php echo clean($order['customer_name']); ?></span>
                        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $order['customer_phone']); ?>?text=<?php echo urlencode("مرحباً " . $order['customer_name'] . "، بخصوص طلبك رقم (" . ($order['order_number'] ?? $order['id']) . ")"); ?>" 
                           target="_blank" 
                           class="px-2.5 py-1 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-lg text-[11px] flex items-center gap-1 shadow-sm">
                            <i class="fab fa-whatsapp"></i> مراسلة واتساب
                        </a>
                    </div>
                    <div class="text-gray-500 font-mono" dir="ltr">📱 <?php echo clean($order['customer_phone']); ?></div>
                    
                    <?php if (!empty($order['account_email'])): ?>
                        <div class="font-mono text-gray-700 flex items-center gap-2">
                            <span>📧 <?php echo clean($order['account_email']); ?></span>
                            <button onclick="copyText('<?php echo clean($order['account_email']); ?>', 'البريد')" class="text-secondary text-[10px] bg-blue-100 px-1 rounded"><i class="fas fa-copy"></i></button>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($order['account_password'])): ?>
                        <div class="font-mono text-gray-700 flex items-center gap-2">
                            <span>🔑 <?php echo clean($order['account_password']); ?></span>
                            <button onclick="copyText('<?php echo clean($order['account_password']); ?>', 'كلمة المرور')" class="text-secondary text-[10px] bg-blue-100 px-1 rounded"><i class="fas fa-copy"></i></button>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($order['two_factor_code'])): ?>
                        <div class="bg-amber-100/70 p-2 rounded text-amber-900 font-mono text-[11px] flex justify-between items-center">
                            <span>🔑 2FA: <strong><?php echo clean($order['two_factor_code']); ?></strong></span>
                            <button onclick="copyText('<?php echo clean($order['two_factor_code']); ?>', 'رمز 2FA')" class="text-amber-800 text-[10px] bg-amber-200 px-1.5 py-0.5 rounded font-bold">نسخ</button>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Payment Details & Receipt Thumbnail -->
                <div class="flex justify-between items-center pt-2 border-t border-gray-100 text-xs">
                    <div>
                        <span class="text-gray-400 block text-[10px]">المبلغ الكلي</span>
                        <span class="font-black text-primary text-base"><?php echo number_format($order['amount_sdg'], 2); ?> ج.س</span>
                        <div class="text-[11px] text-gray-500">💳 <?php echo clean($order['payment_method'] ?: 'غير محدد'); ?></div>
                        <?php if ($order['transaction_number']): ?>
                            <div class="text-[10px] font-mono text-gray-600">المرجع: <strong><?php echo clean($order['transaction_number']); ?></strong></div>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($order['payment_receipt'])): ?>
                        <a href="../<?php echo clean($order['payment_receipt']); ?>" target="_blank" class="w-16 h-16 rounded-xl overflow-hidden border border-gray-300 shadow-sm shrink-0 block relative group">
                            <img src="../<?php echo clean($order['payment_receipt']); ?>" alt="الإشعار" class="w-full h-full object-cover">
                            <span class="absolute inset-0 bg-black/40 text-white flex items-center justify-center text-[10px] font-bold opacity-90">معاينة</span>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Action Buttons according to Role -->
                <div class="pt-3 border-t border-gray-100 space-y-2">
                    
                    <!-- قسم المالية (Financial Actions) -->
                    <?php if (hasRole(['financial', 'super_admin']) && $payStatus !== 'confirmed'): ?>
                        <div class="bg-emerald-50/70 p-2 rounded-xl border border-emerald-200">
                            <span class="text-[10px] font-bold text-emerald-800 block mb-1">إجراءات المراجعة المالية:</span>
                            <div class="flex gap-2">
                                <a href="orders.php?action=confirm_payment&id=<?php echo $order['id']; ?>" class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 rounded-lg text-xs text-center shadow-sm">
                                    <i class="fas fa-check-circle ml-1"></i> تأكيد صحة الدفع
                                </a>
                                <a href="orders.php?action=reject_payment&id=<?php echo $order['id']; ?>" onclick="return confirm('هل أنت تأكد من رفض هذا الدفع والتحويل؟')" class="bg-rose-100 text-rose-700 hover:bg-rose-200 font-bold px-3 py-2 rounded-lg text-xs">
                                    رفض
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- قسم التنفيذ والتفعيل (Executor Actions) -->
                    <?php if (hasRole(['executor', 'super_admin', 'support'])): ?>
                        <div class="flex gap-2 flex-wrap">
                            <a href="orders.php?status=completed&id=<?php echo $order['id']; ?>" class="flex-1 bg-primary hover:bg-secondary text-white font-bold py-2 rounded-lg text-xs text-center shadow-sm">
                                <i class="fas fa-check-double ml-1"></i> إكمال وتفعيل
                            </a>
                            <a href="orders.php?status=on_hold_2fa&id=<?php echo $order['id']; ?>" class="bg-blue-100 text-blue-800 hover:bg-blue-200 font-bold px-3 py-2 rounded-lg text-xs">
                                🔒 2FA
                            </a>
                            <button onclick="promptRejection(<?php echo $order['id']; ?>)" class="bg-rose-50 text-rose-600 hover:bg-rose-100 font-bold px-3 py-2 rounded-lg text-xs border border-rose-200">
                                ❌ رفض
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- ============================================ -->
    <!-- 💻 Desktop Data Table (>= 768px) -->
    <!-- ============================================ -->
    <div class="hidden md:block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-right border-collapse">
            <thead>
                <tr class="bg-slate-100/70 border-b border-gray-200 text-gray-600 text-xs font-bold uppercase">
                    <th class="p-4">رقم الطلب والنوع</th>
                    <th class="p-4">العنصر / الخدمة</th>
                    <th class="p-4">العميل والاتصال</th>
                    <th class="p-4">بيانات الحساب و 2FA</th>
                    <th class="p-4">إشعار ومبلغ الدفع</th>
                    <th class="p-4">المرحلة والحالة</th>
                    <th class="p-4 text-center">إجراءات التحكم</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                <?php foreach ($orders as $order): ?>
                <?php
                $payStatus = $order['payment_status'] ?? 'unpaid';
                ?>
                <tr class="hover:bg-slate-50 transition">
                    <!-- رقم الطلب والنوع -->
                    <td class="p-4">
                        <div class="font-mono font-extrabold text-primary text-sm mb-1"><?php echo clean($order['order_number'] ?? ('#' . $order['id'])); ?></div>
                        <?php 
                        $typeBadge = 'bg-blue-100 text-blue-800';
                        $typeName = 'اشتراك رقمي';
                        if ($order['order_type'] === 'crypto_buy') { $typeBadge = 'bg-emerald-100 text-emerald-800'; $typeName = 'شراء عملات'; }
                        elseif ($order['order_type'] === 'crypto_sell') { $typeBadge = 'bg-purple-100 text-purple-800'; $typeName = 'بيع عملات'; }
                        ?>
                        <span class="px-2 py-0.5 rounded text-[11px] font-bold <?php echo $typeBadge; ?>"><?php echo $typeName; ?></span>
                        <div class="text-[10px] text-gray-400 mt-1"><?php echo date('m-d H:i', strtotime($order['created_at'])); ?></div>
                    </td>

                    <!-- العنصر والخدمة -->
                    <td class="p-4">
                        <div class="font-extrabold text-gray-800"><?php echo clean($order['item_name']); ?></div>
                        <?php if ($order['crypto_amount']): ?>
                        <span class="text-xs text-secondary font-mono">الكمية: <?php echo number_format($order['crypto_amount'], 4); ?></span>
                        <?php endif; ?>
                    </td>

                    <!-- العميل -->
                    <td class="p-4">
                        <div class="text-gray-900 font-extrabold"><?php echo clean($order['customer_name']); ?></div>
                        <div class="text-xs font-mono text-gray-500" dir="ltr"><?php echo clean($order['customer_phone']); ?></div>
                        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $order['customer_phone']); ?>?text=<?php echo urlencode("مرحباً " . $order['customer_name'] . "، بخصوص طلبك رقم (" . ($order['order_number'] ?? $order['id']) . ")"); ?>" 
                           target="_blank" class="inline-flex items-center gap-1 text-[10px] text-emerald-600 hover:underline font-bold mt-1">
                            <i class="fab fa-whatsapp"></i> واتساب
                        </a>
                    </td>

                    <!-- الحساب والـ 2FA -->
                    <td class="p-4 text-xs">
                        <?php if (($order['has_2fa'] ?? 'no') === 'yes'): ?>
                        <span class="inline-flex items-center gap-1 bg-amber-100 text-amber-800 px-2 py-0.5 rounded text-[10px] font-bold mb-1">
                            <i class="fas fa-lock text-amber-600"></i> 2FA مفعلة
                        </span>
                        <?php elseif (($order['has_2fa'] ?? 'no') === 'no'): ?>
                        <span class="inline-flex items-center gap-1 bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded text-[10px] font-bold mb-1">
                            <i class="fas fa-lock-open text-emerald-600"></i> 2FA غير مفعلة
                        </span>
                        <?php endif; ?>

                        <?php if (!empty($order['account_email'])): ?>
                        <div class="flex items-center gap-1 font-mono text-gray-700 font-bold my-0.5" dir="ltr">
                            <span>📧 <?php echo clean($order['account_email']); ?></span>
                            <button onclick="copyText('<?php echo clean($order['account_email']); ?>', 'البريد')" class="text-secondary hover:text-primary text-[10px] p-0.5 bg-blue-50 rounded" title="نسخ البريد">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($order['account_password'])): ?>
                        <div class="flex items-center gap-1 font-mono text-gray-500 text-[11px] my-0.5" dir="ltr">
                            <span>🔑 <?php echo clean($order['account_password']); ?></span>
                            <button onclick="copyText('<?php echo clean($order['account_password']); ?>', 'كلمة المرور')" class="text-secondary hover:text-primary text-[10px] p-0.5 bg-blue-50 rounded" title="نسخ كلمة المرور">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($order['two_factor_code'])): ?>
                        <div class="mt-1 bg-amber-50 border border-amber-200 p-1.5 rounded text-[11px] text-amber-900 font-mono flex items-center justify-between">
                            <div><strong>كود 2FA:</strong> <?php echo clean($order['two_factor_code']); ?></div>
                            <button onclick="copyText('<?php echo clean($order['two_factor_code']); ?>', 'رمز 2FA')" class="text-amber-700 hover:text-amber-900 text-[10px] p-0.5 bg-amber-100 rounded ml-1" title="نسخ الرمز">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                        <?php endif; ?>
                    </td>

                    <!-- تفاصل الدفع والإشعار -->
                    <td class="p-4 text-xs">
                        <div class="font-extrabold text-primary text-sm mb-1"><?php echo number_format($order['amount_sdg'], 2); ?> ج.س</div>
                        <?php if (!empty($order['payment_method'])): ?>
                        <div class="text-gray-600 font-medium">💳 <?php echo clean($order['payment_method']); ?></div>
                        <?php endif; ?>
                        <?php if (!empty($order['transaction_number'])): ?>
                        <div class="font-mono text-gray-700 font-bold" dir="ltr">المرجع: <?php echo clean($order['transaction_number']); ?></div>
                        <?php endif; ?>
                        <?php if (!empty($order['payment_receipt'])): ?>
                        <a href="../<?php echo clean($order['payment_receipt']); ?>" target="_blank" class="inline-block mt-1 text-secondary font-bold hover:underline">
                            <i class="fas fa-image"></i> معاينة إشعار الدفع
                        </a>
                        <?php endif; ?>
                    </td>

                    <!-- الحالة والمرحلة -->
                    <td class="p-4">
                        <!-- شارة التوثيق المالي -->
                        <?php if ($payStatus === 'confirmed'): ?>
                            <span class="inline-block bg-emerald-100 text-emerald-800 text-[10px] font-extrabold px-2 py-0.5 rounded border border-emerald-300 mb-1">
                                <i class="fas fa-check-circle"></i> الدفع مؤكد
                            </span>
                        <?php elseif ($payStatus === 'rejected'): ?>
                            <span class="inline-block bg-rose-100 text-rose-800 text-[10px] font-extrabold px-2 py-0.5 rounded border border-rose-300 mb-1">
                                <i class="fas fa-times-circle"></i> الدفع مرفوض
                            </span>
                        <?php else: ?>
                            <span class="inline-block bg-amber-100 text-amber-800 text-[10px] font-extrabold px-2 py-0.5 rounded border border-amber-300 mb-1">
                                ⏳ الدفع بانتظار المراجعة
                            </span>
                        <?php endif; ?>

                        <!-- شارة التنفيذ -->
                        <?php
                        $statusColor = [
                            'pending' => 'bg-amber-100 text-amber-800',
                            'on_hold_2fa' => 'bg-blue-100 text-blue-800 border border-blue-300',
                            'completed' => 'bg-emerald-100 text-emerald-800',
                            'rejected' => 'bg-rose-100 text-rose-800',
                            'cancelled' => 'bg-gray-100 text-gray-800',
                        ];
                        $statusName = [
                            'pending' => 'قيد الانتظار',
                            'on_hold_2fa' => 'معلق (بانتظار 2FA)',
                            'completed' => 'مكتمل ومفعل',
                            'rejected' => 'مرفوض',
                            'cancelled' => 'ملغي',
                        ];
                        ?>
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold block w-max <?php echo $statusColor[$order['status']] ?? 'bg-gray-100'; ?>">
                            <?php echo $statusName[$order['status']] ?? $order['status']; ?>
                        </span>

                        <?php if ($order['status'] === 'rejected' && !empty($order['rejection_reason'])): ?>
                        <div class="text-[10px] text-rose-700 mt-1 max-w-xs bg-rose-50 p-1.5 rounded border border-rose-200 font-semibold">
                            <strong>سبب الرفض:</strong> <?php echo clean($order['rejection_reason']); ?>
                        </div>
                        <?php endif; ?>
                    </td>

                    <!-- الإجراءات -->
                    <td class="p-4 text-center">
                        <div class="flex flex-col gap-1.5 justify-center items-center">
                            
                            <!-- أزرار المرحلة المالية (Financial Role) -->
                            <?php if (hasRole(['financial', 'super_admin']) && $payStatus !== 'confirmed'): ?>
                                <a href="orders.php?action=confirm_payment&id=<?php echo $order['id']; ?>" class="px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold transition shadow-sm w-full">
                                    <i class="fas fa-check"></i> تأكيد الدفع
                                </a>
                            <?php endif; ?>

                            <!-- أزرار مرحلة التنفيذ (Executor Role) -->
                            <?php if (hasRole(['executor', 'super_admin', 'support'])): ?>
                                <div class="flex items-center gap-1">
                                    <a href="orders.php?status=completed&id=<?php echo $order['id']; ?>" class="p-1.5 text-emerald-600 hover:bg-emerald-50 rounded-lg" title="إكمال والتفعيل">
                                        <i class="fas fa-check-circle text-base"></i>
                                    </a>
                                    <a href="orders.php?status=on_hold_2fa&id=<?php echo $order['id']; ?>" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg" title="تعليق بانتظار 2FA">
                                        <i class="fas fa-user-lock text-base"></i>
                                    </a>
                                    <button onclick="promptRejection(<?php echo $order['id']; ?>)" class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg" title="رفض الطلب">
                                        <i class="fas fa-times-circle text-base"></i>
                                    </button>
                                    <?php if (hasRole(['super_admin'])): ?>
                                        <a href="orders.php?delete=<?php echo $order['id']; ?>" onclick="return confirm('هل أنت تأكد من حذف الطلب؟')" class="p-1.5 text-gray-400 hover:text-rose-600 rounded-lg" title="حذف">
                                            <i class="fas fa-trash text-base"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($orders)): ?>
                <tr><td colspan="7" class="p-8 text-center text-gray-400">لا توجد طلبات في هذه القائمة.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    function copyText(text, label) {
        navigator.clipboard.writeText(text);
        alert('تم نسخ ' + label + ' بنجاح: ' + text);
    }

    function promptRejection(orderId) {
        const reason = prompt('أدخل سبب رفض الطلب ليتم إظهاره للعميل عند التتبع لتعديل بياناته:');
        if (reason !== null && reason.trim() !== '') {
            window.location.href = 'orders.php?status=rejected&id=' + orderId + '&reason=' + encodeURIComponent(reason.trim());
        }
    }
</script>

<?php require_once 'includes/footer.php'; ?>
