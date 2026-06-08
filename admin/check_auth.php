<?php
// Подключаем БД и классы (внутри запускается сессия)
require_once __DIR__ . "/../db.php";

// Если не авторизован или не админ - на главную
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: /index.php");
    exit;
}
?>
