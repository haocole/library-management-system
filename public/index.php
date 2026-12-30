<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/database.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

$dbConfig = [
    'dsn'  => $_ENV['DB_DSN']  ?? (getenv('DB_DSN')  ?: 'mysql:host=127.0.0.1;dbname=library_management;charset=utf8mb4'),
    'user' => $_ENV['DB_USER'] ?? (getenv('DB_USER') ?: 'root'),
    'pass' => $_ENV['DB_PASS'] ?? (getenv('DB_PASS') ?: ''),
];

try {
    Database::init($dbConfig);
    $pdo  = Database::pdo();
    $auth = new AuthController($pdo);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    header('Content-Type: text/html; charset=utf-8');
    exit('<h3>Lỗi hệ thống</h3><p>Không thể khởi tạo kết nối. Vui lòng thử lại sau.</p>');
}

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$action = $method === 'POST'
    ? (string) ($_POST['action'] ?? $_GET['action'] ?? 'login')
    : (string) ($_GET['action'] ?? 'login');

switch ($action) {
    case 'login':
        if ($method === 'POST') {
            $auth->login();
        } else {
            $auth->showLoginForm();
        }
        break;

    case 'logout':
        if ($method !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            header('Content-Type: text/html; charset=utf-8');
            exit('Method Not Allowed');
        }
        $auth->logout();
        break;

    case 'dashboard':
        if (empty($_SESSION['user_id']) || (($_SESSION['role'] ?? '') !== 'ADMIN')) {
            $auth->showLoginForm('Vui lòng đăng nhập tài khoản quản trị.');
            break;
        }
        $auth->showDashboard();
        break;

    default:
        $auth->showLoginForm();
        break;
}