<?php
require_once __DIR__ . "/../app/controllers/BookController.php";
require_once __DIR__ . "/../app/controllers/AuthController.php";

$action = isset($_GET["action"]) ? $_GET["action"] : "";

if ($action == "book-create") {
    $controller = new BookController($conn);
    $controller->create();
} elseif ($action == "book-list") {
    $controller = new BookController($conn);
    $controller->index();
} elseif ($action == "login") {
    $controller = new AuthController($conn);
    if ($_SERVER["REQUEST_METHOD"] == "POST") {       
        $controller->login();
    } else {
        $controller->showLoginForm();
    }
} elseif ($action == "dashboard") {
    $controller = new AuthController($conn);
    if (!$controller->isAuthenticated()) {
        header("Location: index.php?action=login");
        exit;
    }
    $controller->showDashboard();
} else {
    echo "Không tìm thấy trang";
}