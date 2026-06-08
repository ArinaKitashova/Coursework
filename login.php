<?php
require_once "db.php";

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$old_email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $old_email = $email;

    try {
        // Ищем пользователя по email через наш класс Database
        $user = $db->selectOne("SELECT * FROM users WHERE email = ?", [$email]);

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id']       = $user['id'];
            $_SESSION['user_nickname'] = $user['nickname'];
            $_SESSION['user_role']     = $user['role'];

            header("Location: index.php");
            exit;
        } else {
            $error = 'Неверный email или пароль';
        }
    } catch (Exception $e) {
        $error = "Ошибка БД: " . $e->getMessage();
    }
}

$page_title = "Вход";
include "header.php";
?>

<div class="container">
    <div class="auth-wrap">
        <div class="auth-card">
            <div class="label">Добро пожаловать</div>
            <h1>Вход</h1>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email"
                           value="<?= htmlspecialchars($old_email) ?>"
                           placeholder="you@mail.ru">
                </div>

                <div class="form-group">
                    <label>Пароль</label>
                    <input type="password" name="password" placeholder="••••••">
                </div>

                <button type="submit" class="btn btn-block">Войти</button>
            </form>

            <p class="auth-switch">
                Нет аккаунта? <a href="register.php">Зарегистрироваться</a>
            </p>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
