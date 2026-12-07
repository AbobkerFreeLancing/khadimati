<?php
require_once '../config.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'POST') {
    jsonResponse(false, 'طريقة غير مدعومة', null, 405);
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) $input = $_POST;

$email = isset($input['email']) ? trim($input['email']) : '';

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(false, 'بريد إلكتروني غير صالح', null, 400);
}

try {
    $stmt = $pdo->prepare("INSERT INTO newsletter (email) VALUES (?)");
    $stmt->execute([$email]);
    jsonResponse(true, 'تم الاشتراك بنجاح!');
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        jsonResponse(false, 'هذا البريد مسجل مسبقاً', null, 409);
    } else {
        jsonResponse(false, 'حدث خطأ', null, 500);
    }
}
?>