<?php
require_once '../config.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $position = $_GET['position'] ?? null;
    try {
        if ($position) {
            $stmt = $pdo->prepare("SELECT * FROM ads WHERE status = 'active' AND position = ? AND (end_date IS NULL OR end_date >= CURDATE()) ORDER BY created_at DESC");
            $stmt->execute([$position]);
        } else {
            $stmt = $pdo->query("SELECT * FROM ads WHERE status = 'active' AND (end_date IS NULL OR end_date >= CURDATE()) ORDER BY created_at DESC");
        }
        $ads = $stmt->fetchAll();
        jsonResponse(true, 'تم جلب الإعلانات بنجاح', ['ads' => $ads]);
    } catch (PDOException $e) {
        jsonResponse(false, 'خطأ في جلب الإعلانات', null, 500);
    }
} else {
    jsonResponse(false, 'طريقة غير مدعومة', null, 405);
}
?>
