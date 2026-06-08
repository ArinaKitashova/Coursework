<?php
require_once "db.php";

if (!isset($_SESSION['last_booking'])) {
    header("Location: index.php");
    exit;
}

$b = $_SESSION['last_booking'];
unset($_SESSION['last_booking']);

$page_title = "Бронь подтверждена";
include "header.php";
?>

<div class="container">
    <div class="success-page">
        <div class="success-icon">✓</div>
        <h1>Бронь подтверждена!</h1>
        <p>Мы свяжемся с вами в течение часа, чтобы подтвердить детали.</p>

        <div class="receipt">
            <div class="row">
                <span>Квест:</span>
                <span><?= htmlspecialchars($b['quest_title']) ?></span>
            </div>
            <div class="row">
                <span>Дата:</span>
                <span><?= htmlspecialchars($b['booking_date']) ?>, <?= htmlspecialchars($b['booking_time']) ?></span>
            </div>
            <div class="row">
                <span>Игроков:</span>
                <span><?= $b['players'] ?> человек</span>
            </div>
            <div class="row">
                <span>Имя:</span>
                <span><?= htmlspecialchars($b['client_name']) ?></span>
            </div>
            <div class="row">
                <span>Телефон:</span>
                <span><?= htmlspecialchars($b['phone']) ?></span>
            </div>
            <div class="row total">
                <span>К оплате:</span>
                <span><?= number_format($b['total_price'], 0, '', ' ') ?> ₽</span>
            </div>
        </div>

        <a href="index.php" class="btn">Вернуться к квестам</a>
    </div>
</div>

<?php include "footer.php"; ?>
