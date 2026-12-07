<?php
require_once '../config.php';

header('Content-Type: application/json; charset=utf-8');

$response = ['success' => false, 'message' => '', 'order_number' => ''];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'طلب غير صالح';
    echo json_encode($response);
    exit;
}

$resubmit_order_number = isset($_POST['resubmit_order_number']) ? clean($_POST['resubmit_order_number']) : '';
$order_type = isset($_POST['order_type']) ? clean($_POST['order_type']) : 'subscription';
$item_name = isset($_POST['item_name']) ? clean($_POST['item_name']) : '';
$customer_name = isset($_POST['customer_name']) ? clean($_POST['customer_name']) : '';
$customer_phone = isset($_POST['customer_phone']) ? clean($_POST['customer_phone']) : '';
$amount_sdg = isset($_POST['amount_sdg']) ? floatval($_POST['amount_sdg']) : 0;
$crypto_amount = isset($_POST['crypto_amount']) && $_POST['crypto_amount'] !== '' ? floatval($_POST['crypto_amount']) : null;
$notes = isset($_POST['notes']) ? clean($_POST['notes']) : '';

$account_email = isset($_POST['account_email']) ? clean($_POST['account_email']) : null;
$account_password = isset($_POST['account_password']) ? clean($_POST['account_password']) : null;
$has_2fa = isset($_POST['has_2fa']) && in_array($_POST['has_2fa'], ['yes', 'no', 'not_applicable']) ? clean($_POST['has_2fa']) : 'no';
$two_factor_code = isset($_POST['two_factor_code']) ? clean($_POST['two_factor_code']) : null;

$payment_method = isset($_POST['payment_method']) ? clean($_POST['payment_method']) : '';
$transaction_number = isset($_POST['transaction_number']) ? clean($_POST['transaction_number']) : '';

if (empty($item_name) || empty($customer_name) || empty($customer_phone)) {
    $response['message'] = 'يرجى إدخال الاسم الكامل ورقم الهاتف لتنفيذ الطلب';
    echo json_encode($response);
    exit;
}

// معالجة رفع إشعار الدفع
$receipt_path = null;
if (isset($_FILES['payment_receipt']) && $_FILES['payment_receipt']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['payment_receipt'];
    $allowed_exts = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed_exts)) {
        $response['message'] = 'نوع صيغة إشعار الدفع غير مسموح به (فقط JPG, PNG, WEBP, PDF)';
        echo json_encode($response);
        exit;
    }

    $new_filename = 'receipt_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
    $target_dir = __DIR__ . '/../uploads/receipts/';
    if (!is_dir($target_dir)) {
        @mkdir($target_dir, 0777, true);
    }

    if (move_uploaded_file($file['tmp_name'], $target_dir . $new_filename)) {
        $receipt_path = 'uploads/receipts/' . $new_filename;
    }
}

try {
    if (!empty($resubmit_order_number)) {
        // تحديث طلب مرفوض مسبقاً
        $order_number = $resubmit_order_number;
        $sql = "UPDATE service_orders SET customer_name=?, customer_phone=?, account_email=?, account_password=?, has_2fa=?, two_factor_code=?, payment_method=?, transaction_number=?, notes=?, status='pending', rejection_reason=NULL";
        $params = [$customer_name, $customer_phone, $account_email, $account_password, $has_2fa, $two_factor_code, $payment_method, $transaction_number, $notes];
        
        if ($receipt_path) {
            $sql .= ", payment_receipt=?";
            $params[] = $receipt_path;
        }
        $sql .= " WHERE order_number=?";
        $params[] = $order_number;

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $response['success'] = true;
        $response['order_number'] = $order_number;
        $response['message'] = "تم تحديث وإعادة تقديم طلبك بنجاح! رقم الطلب للتتبع هو: " . $order_number;
    } else {
        // توليد رقم طلب فريد جديد
        $order_number = 'KHD-' . date('Y') . '-' . rand(1000, 9999);

        $stmt = $pdo->prepare("INSERT INTO service_orders (order_number, order_type, item_name, customer_name, customer_phone, account_email, account_password, has_2fa, two_factor_code, payment_method, transaction_number, payment_receipt, amount_sdg, crypto_amount, notes, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->execute([$order_number, $order_type, $item_name, $customer_name, $customer_phone, $account_email, $account_password, $has_2fa, $two_factor_code, $payment_method, $transaction_number, $receipt_path, $amount_sdg, $crypto_amount, $notes]);

        $response['success'] = true;
        $response['order_number'] = $order_number;
        $response['message'] = "تم استلام طلبك بنجاح! رقم الطلب الخاص بك للتتبع هو: (" . $order_number . "). احفظ هذا الرقم لمتابعة حالة الطلب.";
    }
} catch (PDOException $e) {
    $response['message'] = 'حدث خطأ في قاعدة البيانات أثناء تسجيل الطلب: ' . $e->getMessage();
}

echo json_encode($response);
?>
