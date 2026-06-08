<?php
require_once "check_auth.php";

// Получаем все квесты через класс Quest
try {
    $quests = Quest::findAll();
} catch (Exception $e) {
    die("Ошибка: " . $e->getMessage());
}

$page_title = "Квесты — админка";
include __DIR__ . "/../header.php";
?>

<div class="admin-layout">
    <?php include "sidebar.php"; ?>

    <div class="admin-content">
        <div class="admin-head">
            <h1>Квесты</h1>
            <a href="quest_edit.php" class="btn">+ Добавить квест</a>
        </div>

        <?php if (empty($quests)): ?>
            <p style="color: var(--text-soft);">Пока ни одного квеста.</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th></th>
                        <th>Название</th>
                        <th>Жанр</th>
                        <th>Сложность</th>
                        <th>Цена/чел.</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($quests as $quest): ?>
                        <tr>
                            <td><?= $quest->id ?></td>
                            <td>
                                <!-- Превью картинки квеста -->
                                <?php if ($quest->getImageUrl()): ?>
                                    <div class="img-cell">
                                        <img src="<?= htmlspecialchars($quest->getImageUrl()) ?>"
                                             alt="">
                                    </div>
                                <?php else: ?>
                                    <div class="img-cell"></div>
                                <?php endif; ?>
                            </td>
                            <td><b><?= htmlspecialchars($quest->title) ?></b></td>
                            <td><?= htmlspecialchars($quest->genre) ?></td>
                            <td><?= $quest->getDifficultyLabel() ?></td>
                            <td><?= number_format($quest->base_price, 0, '', ' ') ?> ₽</td>
                            <td class="actions">
                                <a href="quest_edit.php?id=<?= $quest->id ?>" class="btn-sm">Изменить</a>
                                <a href="quest_delete.php?id=<?= $quest->id ?>"
                                   class="btn-sm danger"
                                   onclick="return confirm('Удалить квест?')">Удалить</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . "/../footer.php"; ?>
