<?php
require_once '../config.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'POST') {
    jsonResponse(false, 'طريقة غير مدعومة. استخدم POST', null, 405);
}

// استلام البيانات
$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    $input = $_POST;
}

$full_name = isset($input['full_name']) ? trim($input['full_name']) : '';
$phone = isset($input['phone']) ? trim($input['phone']) : '';
$email = isset($input['email']) ? trim($input['email']) : '';
$service_type = isset($input['service_type']) ? trim($input['service_type']) : 'أخرى';
$message = isset($input['message']) ? trim($input['message']) : '';
$type = isset($input['type']) ? trim($input['type']) : 'general';

// التحقق
if (empty($full_name) || empty($phone) || empty($email) || empty($message)) {
    jsonResponse(false, 'جميع الحقول المطلوبة يجب ملؤها', null, 400);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(false, 'البريد الإلكتروني غير صالح', null, 400);
}

$allowed_types = ['request', 'suggestion', 'complaint', 'general'];
if (!in_array($type, $allowed_types)) {
    $type = 'general';
}

try {
    $stmt = $pdo->prepare("INSERT INTO contacts (full_name, phone, email, service_type, message, type, status) VALUES (?, ?, ?, ?, ?, ?, 'new')");
    $stmt->execute([$full_name, $phone, $email, $service_type, $message, $type]);
    jsonResponse(true, 'تم إرسال رسالتك بنجاح! سنتواصل معك قريباً.');
} catch (PDOException $e) {
    jsonResponse(false, 'حدث خطأ أثناء إرسال الرسالة. حاول مرة أخرى.', null, 500);
}
?>
