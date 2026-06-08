<?php
// Подключаем БД и классы
require_once "db.php";

// Используем наш класс Quest для получения всех квестов.
// Внутри класса вся работа с БД скрыта — мы просто получаем массив объектов.
// Оборачиваем в try/catch для отлова ошибок БД.
try {
    $quests = Quest::findAll();
} catch (Exception $e) {
    die("Ошибка при загрузке квестов: " . $e->getMessage());
}

$page_title = "Главная";
include "header.php";
?>

<!-- Hero-секция -->
<section class="hero">
    <div class="container hero-content">
        <span class="hero-tag">Лучшие квест-комнаты города</span>
        <h1>Проживите свою <span class="highlight">историю</span></h1>
        <p>
            Шесть уникальных сценариев — от приключений в древнем Египте до космической станции.
            Час времени, ваша команда и одна цель: разгадать загадку и выбраться.
        </p>
        <div class="hero-buttons">
            <a href="#quests" class="btn btn-accent">Выбрать квест</a>
            <a href="/about.php" class="btn btn-outline">Как это работает</a>
        </div>
    </div>
</section>

<!-- Список квестов -->
<section class="section" id="quests">
    <div class="container">
        <div class="section-title">
            <div class="label">Наши квесты</div>
            <h2>Что попробуете сегодня?</h2>
            <p>У нас есть квесты для новичков и опытных команд, для двух игроков и для большой компании.</p>
        </div>

        <?php if (empty($quests)): ?>
            <p style="text-align: center; color: var(--text-muted);">Пока ни одного квеста.</p>
        <?php else: ?>
            <div class="quests-grid">
                <?php foreach ($quests as $quest): /* $quest — объект класса Quest */ ?>
                    <article class="quest-card">
                        <!-- Картинка квеста (или заглушка, если нет) -->
                        <?php if ($quest->getImageUrl()): ?>
                            <div class="quest-image">
                                <img src="<?= htmlspecialchars($quest->getImageUrl()) ?>"
                                     alt="<?= htmlspecialchars($quest->title) ?>">
                            </div>
                        <?php else: ?>
                            <div class="quest-image placeholder">
                                <span><?= htmlspecialchars(mb_substr($quest->title, 0, 1)) ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="quest-body">
                            <div class="quest-badges">
                                <span class="badge badge-genre"><?= htmlspecialchars($quest->genre) ?></span>
                                <span class="badge badge-difficulty <?= htmlspecialchars($quest->difficulty) ?>">
                                    <?= $quest->getDifficultyLabel() /* метод класса */ ?>
                                </span>
                            </div>
                            <h3><?= htmlspecialchars($quest->title) ?></h3>
                            <p class="quest-desc"><?= htmlspecialchars($quest->short_description) ?></p>
                            <div class="quest-meta">
                                <span><b><?= $quest->min_players ?>–<?= $quest->max_players ?></b> игроков</span>
                                <span><b><?= $quest->duration ?></b> минут</span>
                            </div>
                            <div class="quest-price">
                                от <b><?= number_format($quest->getMinPrice(), 0, '', ' ') ?> ₽</b>
                                <span class="small">/ сеанс</span>
                            </div>
                            <a href="quest.php?id=<?= $quest->id ?>" class="btn btn-block">Подробнее</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include "footer.php"; ?>
