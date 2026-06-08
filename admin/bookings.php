<?php
require_once "check_auth.php";

// JOIN с таблицей quests для получения названия квеста
try {
    $bookings = $db->select("
        SELECT b.*, q.title AS quest_title
        FROM bookings b
        LEFT JOIN quests q ON q.id = b.quest_id
        ORDER BY b.id DESC
    ");
} catch (Exception $e) {
    die("Ошибка: " . $e->getMessage());
}

$page_title = "Бронирования — админка";
include __DIR__ . "/../header.php";
?>

<div class="admin-layout">
    <?php include "sidebar.php"; ?>

    <div class="admin-content">
        <div class="admin-head">
            <h1>Бронирования</h1>
        </div>

        <?php if (empty($bookings)): ?>
            <p style="color: var(--text-soft);">
                Пока ни одной брони. Оформите тестовую через сайт.
            </p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Квест</th>
                        <th>Клиент</th>
                        <th>Телефон</th>
                        <th>Дата и время</th>
                        <th>Игроков</th>
                        <th>Сумма</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td><?= $b['id'] ?></td>
                            <td><b><?= htmlspecialchars($b['quest_title'] ?? '—') ?></b></td>
                            <td><?= htmlspecialchars($b['client_name']) ?></td>
                            <td><?= htmlspecialchars($b['phone']) ?></td>
                            <td>
                                <?= date('d.m.Y', strtotime($b['booking_date'])) ?>,
                                <?= htmlspecialchars($b['booking_time']) ?>
                            </td>
                            <td><?= $b['players'] ?></td>
                            <td><b><?= number_format($b['total_price'], 0, '', ' ') ?> ₽</b></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . "/../footer.php"; ?>
