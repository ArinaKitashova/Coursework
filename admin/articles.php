<?php
require_once "check_auth.php";

try {
    $articles = $db->select("SELECT * FROM articles ORDER BY created_at DESC");
} catch (Exception $e) {
    die("Ошибка: " . $e->getMessage());
}

$page_title = "Статьи — админка";
include __DIR__ . "/../header.php";
?>

<div class="admin-layout">
    <?php include "sidebar.php"; ?>

    <div class="admin-content">
        <div class="admin-head">
            <h1>Статьи</h1>
            <a href="article_edit.php" class="btn">+ Добавить статью</a>
        </div>

        <?php if (empty($articles)): ?>
            <p style="color: var(--text-soft);">Пока ни одной статьи.</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Заголовок</th>
                        <th>Дата</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($articles as $a): ?>
                        <tr>
                            <td><?= $a['id'] ?></td>
                            <td><b><?= htmlspecialchars($a['title']) ?></b></td>
                            <td><?= date('d.m.Y', strtotime($a['created_at'])) ?></td>
                            <td class="actions">
                                <a href="article_edit.php?id=<?= $a['id'] ?>" class="btn-sm">Изменить</a>
                                <a href="article_delete.php?id=<?= $a['id'] ?>"
                                   class="btn-sm danger"
                                   onclick="return confirm('Удалить статью?')">Удалить</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . "/../footer.php"; ?>
