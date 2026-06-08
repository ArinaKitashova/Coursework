<?php
require_once "db.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Используем класс Database
try {
    $article = $db->selectOne("SELECT * FROM articles WHERE id = ?", [$id]);
} catch (Exception $e) {
    die("Ошибка: " . $e->getMessage());
}

if (!$article) {
    header("Location: blog.php");
    exit;
}

$months_ru = [
    1 => 'января', 2 => 'февраля', 3 => 'марта', 4 => 'апреля',
    5 => 'мая', 6 => 'июня', 7 => 'июля', 8 => 'августа',
    9 => 'сентября', 10 => 'октября', 11 => 'ноября', 12 => 'декабря',
];
$ts = strtotime($article['created_at']);
$date_str = (int) date('j', $ts) . ' ' . $months_ru[(int) date('n', $ts)] . ' ' . date('Y', $ts);

$page_title = $article['title'];
include "header.php";
?>

<div class="container breadcrumbs">
    <a href="index.php">Главная</a> / <a href="blog.php">Блог</a> / <?= htmlspecialchars($article['title']) ?>
</div>

<div class="container">
    <article class="article-full">
        <div class="date"><?= $date_str ?></div>
        <h1><?= htmlspecialchars($article['title']) ?></h1>
        <div class="text"><?= htmlspecialchars($article['text']) ?></div>

        <div style="margin-top: 32px;">
            <a href="blog.php" class="btn btn-ghost">← Ко всем статьям</a>
        </div>
    </article>
</div>

<?php include "footer.php"; ?>
