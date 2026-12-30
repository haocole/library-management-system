<?php
require_once __DIR__ . "/../app/Controllers/BookController.php";

$action = isset($_GET["action"]) ? $_GET["action"] : "";

if ($action == "book-create") {
    $controller = new BookController($conn);
    $controller->create();
} else {
    echo "Không tìm thấy trang";
}