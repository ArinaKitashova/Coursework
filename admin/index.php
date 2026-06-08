<?php
require_once "check_auth.php";

// Считаем количество записей через класс Database
try {
    $quests_count   = count(Quest::findAll());
    $articles_count = $db->selectOne("SELECT COUNT(*) AS c FROM articles")['c'];
    $bookings_count = $db->selectOne("SELECT COUNT(*) AS c FROM bookings")['c'];
} catch (Exception $e) {
    die("Ошибка: " . $e->getMessage());
}

$page_title = "Админ-панель";
include __DIR__ . "/../header.php";
?>

<div class="admin-layout">
    <?php include "sidebar.php"; ?>

    <div class="admin-content">
        <div class="admin-head">
            <h1>Сводка</h1>
        </div>

        <div class="stats">
            <div class="stat-card">
                <div class="num"><?= $quests_count ?></div>
                <div class="lbl">Квестов</div>
            </div>
            <div class="stat-card">
                <div class="num"><?= $articles_count ?></div>
                <div class="lbl">Статей</div>
            </div>
            <div class="stat-card">
                <div class="num"><?= $bookings_count ?></div>
                <div class="lbl">Броней</div>
            </div>
        </div>

        <p style="color: var(--text-soft); max-width: 640px;">
            Здесь вы можете добавлять, редактировать и удалять квесты и статьи,
            а также просматривать поступившие бронирования.
        </p>
    </div>
</div>

<?php include __DIR__ . "/../footer.php"; ?>
