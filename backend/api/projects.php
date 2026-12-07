<?php
require_once '../config.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $status = $_GET['status'] ?? 'active';
    try {
        $stmt = $pdo->prepare("SELECT id, title, description, category, image, link, status, created_at FROM projects WHERE status = ? ORDER BY created_at DESC");
        $stmt->execute([$status]);
        $projects = $stmt->fetchAll();
        jsonResponse(true, 'تم جلب المشاريع بنجاح', ['projects' => $projects]);
    } catch (PDOException $e) {
        jsonResponse(false, 'خطأ في جلب المشاريع', null, 500);
    }
} else {
    jsonResponse(false, 'طريقة غير مدعومة', null, 405);
}
?>
