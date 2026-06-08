<?php
require_once "check_auth.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

try {
    $db->execute("DELETE FROM articles WHERE id = ?", [$id]);
} catch (Exception $e) {
    die("Ошибка: " . $e->getMessage());
}

header("Location: articles.php");
exit;
?>
