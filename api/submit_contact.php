<?php
require_once '../config.php';

header('Content-Type: application/json; charset=utf-8');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'طلب غير صالح';
    echo json_encode($response);
    exit;
}

// استلام البيانات
$full_name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$service_type = isset($_POST['service_type']) ? trim($_POST['service_type']) : 'أخرى';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';
$type = isset($_POST['type']) ? trim($_POST['type']) : 'general';

// التحقق من البيانات
if (empty($full_name) || empty($phone) || empty($email) || empty($message)) {
    $response['message'] = 'جميع الحقول المطلوبة يجب ملؤها';
    echo json_encode($response);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $response['message'] = 'البريد الإلكتروني غير صالح';
    echo json_encode($response);
    exit;
}

// التحقق من نوع الرسالة
$allowed_types = ['request', 'suggestion', 'complaint', 'general'];
if (!in_array($type, $allowed_types)) {
    $type = 'general';
}

try {
    $stmt = $pdo->prepare("INSERT INTO contacts (full_name, phone, email, service_type, message, type, status) VALUES (?, ?, ?, ?, ?, ?, 'new')");
    $stmt->execute([$full_name, $phone, $email, $service_type, $message, $type]);
    
    $response['success'] = true;
    $response['message'] = 'تم إرسال رسالتك بنجاح! سنتواصل معك قريباً.';
} catch (PDOException $e) {
    $response['message'] = 'حدث خطأ أثناء إرسال الرسالة. حاول مرة أخرى.';
}

echo json_encode($response);
?>