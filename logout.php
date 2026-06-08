<?php
require_once "db.php";

// Очищаем все данные сессии
session_unset();
session_destroy();

header("Location: index.php");
exit;
?>
