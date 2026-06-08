<?php
//  авторизован ли пользователь
$is_logged_in = isset($_SESSION['user_id']);
$is_admin = isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
$user_nickname = isset($_SESSION['user_nickname']) ? $_SESSION['user_nickname'] : '';

$title = isset($page_title) ? $page_title . ' — Эскейп' : 'Эскейп — квест-комнаты';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>

<header class="site-header">
    <div class="container header-row">
        <a href="/index.php" class="logo">
            <span class="logo-icon">✦</span>
            <span>Эскейп</span>
        </a>
        <nav class="main-nav">
            <a href="/index.php">Квесты</a>
            <a href="/blog.php">Блог</a>
            <a href="/about.php">О нас</a>

            <?php if ($is_logged_in): ?>
                <?php if ($is_admin): ?>
                    <a href="/admin/index.php" class="nav-admin">Админ</a>
                <?php endif; ?>
                <span class="nav-user">Привет, <?= htmlspecialchars($user_nickname) ?></span>
                <a href="/logout.php" class="btn-tiny">Выйти</a>
            <?php else: ?>
                <a href="/login.php">Войти</a>
                <a href="/register.php" class="btn-tiny">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="site-main">
