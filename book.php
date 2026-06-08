<?php
require_once "db.php";

// Принимаем только POST-запросы
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Берём данные из формы
$quest_id     = isset($_POST['quest_id']) ? (int) $_POST['quest_id'] : 0;
$client_name  = isset($_POST['client_name']) ? trim($_POST['client_name']) : '';
$phone        = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$booking_date = isset($_POST['booking_date']) ? $_POST['booking_date'] : '';
$booking_time = isset($_POST['booking_time']) ? $_POST['booking_time'] : '';
$players      = isset($_POST['players']) ? (int) $_POST['players'] : 0;

// Загружаем квест через класс
try {
    $quest = Quest::findById($quest_id);
} catch (Exception $e) {
    die("Ошибка: " . $e->getMessage());
}

if (!$quest) {
    header("Location: index.php");
    exit;
}

// =================================================================
// ВАЛИДАЦИЯ через регулярные выражения
// =================================================================
$errors = [];

// Имя
if (!preg_match('/^[a-zA-Zа-яА-ЯёЁ\s\-]{2,40}$/u', $client_name)) {
    $errors[] = 'Имя должно быть от 2 до 40 букв';
}

// Телефон
$phone_clean = preg_replace('/[\s\-\(\)]/', '', $phone);
if (!preg_match('/^(\+7|8)\d{10}$/', $phone_clean)) {
    $errors[] = 'Телефон в формате +7XXXXXXXXXX или 8XXXXXXXXXX';
}

// Дата
if (empty($booking_date)) {
    $errors[] = 'Выберите дату';
} elseif (strtotime($booking_date) < strtotime(date('Y-m-d'))) {
    $errors[] = 'Дата не может быть в прошлом';
}

// Время
if (empty($booking_time)) {
    $errors[] = 'Выберите время';
}

// Игроки в допустимом диапазоне
if ($players < $quest->min_players || $players > $quest->max_players) {
    $errors[] = "Для этого квеста: от {$quest->min_players} до {$quest->max_players} игроков";
}

// Если есть ошибки — возвращаем на страницу квеста
if (!empty($errors)) {
    $_SESSION['booking_errors'] = $errors;
    $_SESSION['booking_old'] = $_POST;
    header("Location: quest.php?id={$quest_id}");
    exit;
}

// =================================================================
// РАСЧЁТ ЦЕНЫ
// итог = базовая_цена × игроки × коэф_дня × коэф_времени × коэф_сложности
// =================================================================
$day_of_week = (int) date('N', strtotime($booking_date));
$day_coef = ($day_of_week >= 5) ? 1.2 : 0.9;

$hour = (int) substr($booking_time, 0, 2);
if ($hour < 14) {
    $time_coef = 0.85;
} elseif ($hour < 18) {
    $time_coef = 1.0;
} else {
    $time_coef = 1.15;
}

$difficulty_coef = ['easy' => 1.0, 'medium' => 1.15, 'hard' => 1.3];
$diff_coef = $difficulty_coef[$quest->difficulty];

$total_price = round($quest->base_price * $players * $day_coef * $time_coef * $diff_coef);

// =================================================================
// СОХРАНЕНИЕ БРОНИ В БД
// Используем наш класс Database вместо прямой работы с mysqli.
// Оборачиваем в try/catch на случай ошибок БД.
// =================================================================
try {
    $db = Database::getInstance();
    $db->execute(
        "INSERT INTO bookings (quest_id, client_name, phone, booking_date, booking_time, players, total_price)
         VALUES (?, ?, ?, ?, ?, ?, ?)",
        [$quest_id, $client_name, $phone, $booking_date, $booking_time, $players, $total_price]
    );
} catch (Exception $e) {
    die("Ошибка при сохранении брони: " . $e->getMessage());
}

// Передаём данные на страницу успеха через сессию
$_SESSION['last_booking'] = [
    'quest_title'  => $quest->title,
    'client_name'  => $client_name,
    'phone'        => $phone,
    'booking_date' => $booking_date,
    'booking_time' => $booking_time,
    'players'      => $players,
    'total_price'  => $total_price,
];

header("Location: success.php");
exit;
?>
