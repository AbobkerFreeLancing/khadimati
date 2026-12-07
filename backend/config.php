<?php
session_start();

// ============================================
// Backend Config - خلفية الموقع
// ============================================

// CORS - السماح للواجهة الأمامية بالوصول
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'khadamati');

define('SITE_NAME', 'خدماتي للحلول الإلكترونية');

// مسار الواجهة الأمامية
$scriptPath = dirname($_SERVER['SCRIPT_NAME']);
$basePath = dirname($scriptPath); // backend/api -> backend
$frontendUrl = $basePath . '/frontend';
$backendUrl = $basePath;

define('FRONTEND_URL', $frontendUrl);
define('BACKEND_URL', $backendUrl);

// الاتصال بقاعدة البيانات
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    jsonResponse(false, "فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
    exit;
}

// دوال مساعدة
function clean($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function jsonResponse($success, $message = '', $data = null, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    $response = ['success' => $success, 'message' => $message];
    if ($data !== null) $response['data'] = $data;
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_role']);
}

function requireAdmin() {
    if (!isAdminLoggedIn()) {
        jsonResponse(false, 'غير مصرح', null, 401);
    }
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function showAlert($message, $type = 'success') {
    $colors = [
        'success' => 'bg-green-100 text-green-800 border-green-300',
        'error' => 'bg-red-100 text-red-800 border-red-300',
        'warning' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
        'info' => 'bg-blue-100 text-blue-800 border-blue-300',
    ];
    $color = $colors[$type] ?? $colors['info'];
    return '<div class="' . $color . ' px-4 py-3 rounded-lg border mb-4">' . clean($message) . '</div>';
}
?>
