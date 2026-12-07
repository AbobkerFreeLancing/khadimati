<?php
require_once '../config.php';

header('Content-Type: application/json; charset=utf-8');

requireAdmin();

try {
    $stats = [
        'projects' => $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn(),
        'active_projects' => $pdo->query("SELECT COUNT(*) FROM projects WHERE status = 'active'")->fetchColumn(),
        'messages' => $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn(),
        'new_messages' => $pdo->query("SELECT COUNT(*) FROM contacts WHERE status = 'new'")->fetchColumn(),
        'ads' => $pdo->query("SELECT COUNT(*) FROM ads")->fetchColumn(),
        'newsletter' => $pdo->query("SELECT COUNT(*) FROM newsletter")->fetchColumn(),
    ];
    jsonResponse(true, 'تم جلب الإحصائيات', ['stats' => $stats]);
} catch (PDOException $e) {
    jsonResponse(false, 'خطأ في جلب الإحصائيات', null, 500);
}
?>