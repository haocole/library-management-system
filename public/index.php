<?php
ini_set("display_errors", 1);
error_reporting(E_ALL);

require_once __DIR__ . "/../core/database.php";

$config = require __DIR__ . "/../config/database.php";
Database::init($config);
$conn = Database::pdo();

require_once __DIR__ . "/../core/routes.php";