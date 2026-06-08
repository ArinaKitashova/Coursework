<?php
require_once "db.php";

// Используем класс Database для получения статей
try {
    $articles = $db->select("SELECT * FROM articles ORDER BY created_at DESC");
} catch (Exception $e) {
    die("Ошибка: " . $e->getMessage());
}

// Массив русских названий месяцев
$months_ru = [
    1 => 'января', 2 => 'февраля', 3 => 'марта', 4 => 'апреля',
    5 => 'мая', 6 => 'июня', 7 => 'июля', 8 => 'августа',
    9 => 'сентября', 10 => 'октября', 11 => 'ноября', 12 => 'декабря',
];

$page_title = "Блог";
include "header.php";
?>

<div class="container breadcrumbs">
    <a href="index.php">Главная</a> / Блог
</div>

<section class="section">
    <div class="container">
        <div class="section-title">
            <div class="label">Полезное</div>
            <h2>Блог</h2>
            <p>Советы, истории и инсайды из мира квест-комнат.</p>
        </div>

        <div class="articles-list">
            <?php if (empty($articles)): ?>
                <p style="text-align: center; color: var(--text-muted);">Пока ни одной статьи.</p>
            <?php else: ?>
                <?php foreach ($articles as $article): ?>
                    <?php
                    $ts = strtotime($article['created_at']);
                    $date_str = (int) date('j', $ts) . ' ' . $months_ru[(int) date('n', $ts)] . ' ' . date('Y', $ts);

                    $snippet = mb_strlen($article['text']) > 180
                        ? mb_substr($article['text'], 0, 180) . '...'
                        : $article['text'];
                    ?>
                    <article class="article-card">
                        <div class="date"><?= $date_str ?></div>
                        <h2>
                            <a href="article.php?id=<?= $article['id'] ?>">
                                <?= htmlspecialchars($article['title']) ?>
                            </a>
                        </h2>
                        <p><?= htmlspecialchars($snippet) ?></p>
                        <a href="article.php?id=<?= $article['id'] ?>" class="btn btn-outline">Читать</a>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include "footer.php"; ?>
