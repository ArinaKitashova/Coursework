<?php
require_once "check_auth.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

try {
    // Загружаем квест и вызываем его метод delete()
    // Класс сам удалит и файл картинки, и запись из БД
    $quest = Quest::findById($id);
    if ($quest) {
        $quest->delete();
    }
} catch (Exception $e) {
    die("Ошибка: " . $e->getMessage());
}

header("Location: quests.php");
exit;
?>
