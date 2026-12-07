<?php
require_once '../config.php';

header('Content-Type: application/json; charset=utf-8');

$response = ['success' => false, 'message' => ''];

$search_query = clean($_REQUEST['order_id'] ?? $_REQUEST['search_query'] ?? $_REQUEST['id'] ?? '');

if (empty($search_query)) {
    $response['message'] = 'يرجى إدخال رقم الطلب (مثال: KH-84920) أو رقم الجوال للتتبع';
    echo json_encode($response);
    exit;
}

try {
    // Search by order_number, id, or phone
    $stmt = $pdo->prepare("SELECT * FROM service_orders WHERE order_number = ? OR id = ? OR customer_phone = ? ORDER BY id DESC LIMIT 5");
    $stmt->execute([$search_query, $search_query, $search_query]);
    $orders = $stmt->fetchAll();

    if (empty($orders)) {
        // Try fuzzy order_number match like KH-1234
        $stmt = $pdo->prepare("SELECT * FROM service_orders WHERE order_number LIKE ? ORDER BY id DESC LIMIT 5");
        $stmt->execute(['%' . $search_query . '%']);
        $orders = $stmt->fetchAll();
    }

    if (empty($orders)) {
        $response['message'] = 'لم يتم العثور على أي طلبات مسجلة بهذا الرقم: ' . $search_query;
        echo json_encode($response);
        exit;
    }

    $response['success'] = true;
    $response['orders'] = $orders;
    $response['order'] = $orders[0]; // for single result convenience
} catch (PDOException $e) {
    $response['message'] = 'حدث خطأ أثناء استعلام الطلب: ' . $e->getMessage();
}

echo json_encode($response);
?>
