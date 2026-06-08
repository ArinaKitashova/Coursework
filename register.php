<?php
require_once "db.php";

// Если уже залогинены - на главную
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$old = ['nickname' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nickname = trim($_POST['nickname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $old['nickname'] = $nickname;
    $old['email'] = $email;

    // Валидация через регулярные выражения
    if (!preg_match('/^[a-zA-Zа-яА-ЯёЁ0-9_\- ]{2,32}$/u', $nickname)) {
        $error = 'Имя: от 2 до 32 символов';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Некорректный email';
    } elseif (mb_strlen($password) < 6) {
        $error = 'Пароль должен быть не короче 6 символов';
    } else {
        try {
            // Проверяем, нет ли уже такого email
            $exists = $db->selectOne("SELECT id FROM users WHERE email = ?", [$email]);

            if ($exists) {
                $error = 'Этот email уже зарегистрирован';
            } else {
                // Хешируем пароль и сохраняем нового пользователя
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $db->execute(
                    "INSERT INTO users (nickname, email, password_hash, role) VALUES (?, ?, ?, ?)",
                    [$nickname, $email, $hash, 'user']
                );

                // Сразу логиним
                $_SESSION['user_id']       = $db->lastInsertId();
                $_SESSION['user_nickname'] = $nickname;
                $_SESSION['user_role']     = 'user';

                header("Location: index.php");
                exit;
            }
        } catch (Exception $e) {
            $error = "Ошибка БД: " . $e->getMessage();
        }
    }
}

$page_title = "Регистрация";
include "header.php";
?>

<div class="container">
    <div class="auth-wrap">
        <div class="auth-card">
            <div class="label">Новый аккаунт</div>
            <h1>Регистрация</h1>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="register.php">
                <div class="form-group">
                    <label>Имя</label>
                    <input type="text" name="nickname"
                           value="<?= htmlspecialchars($old['nickname']) ?>"
                           placeholder="Как к вам обращаться">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email"
                           value="<?= htmlspecialchars($old['email']) ?>"
                           placeholder="you@mail.ru">
                </div>

                <div class="form-group">
                    <label>Пароль</label>
                    <input type="password" name="password" placeholder="Минимум 6 символов">
                </div>

                <button type="submit" class="btn btn-block">Создать аккаунт</button>
            </form>

            <p class="auth-switch">
                Уже есть аккаунт? <a href="login.php">Войти</a>
            </p>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
