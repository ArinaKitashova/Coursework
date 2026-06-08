<?php
require_once "check_auth.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$is_new = ($id === 0);

$article = ['id' => 0, 'title' => '', 'text' => ''];

if (!$is_new) {
    try {
        $article = $db->selectOne("SELECT * FROM articles WHERE id = ?", [$id]);
    } catch (Exception $e) {
        die("Ошибка: " . $e->getMessage());
    }
    if (!$article) {
        header("Location: articles.php");
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $text = trim($_POST['text']);

    try {
        if ($is_new) {
            $db->execute("INSERT INTO articles (title, text) VALUES (?, ?)", [$title, $text]);
        } else {
            $db->execute("UPDATE articles SET title = ?, text = ? WHERE id = ?", [$title, $text, $id]);
        }
        header("Location: articles.php");
        exit;
    } catch (Exception $e) {
        die("Ошибка: " . $e->getMessage());
    }
}

$page_title = $is_new ? "Новая статья" : "Редактирование статьи";
include __DIR__ . "/../header.php";
?>

<div class="admin-layout">
    <?php include "sidebar.php"; ?>

    <div class="admin-content">
        <div class="admin-head">
            <h1><?= $is_new ? 'Новая статья' : 'Редактирование статьи' ?></h1>
        </div>

        <form class="admin-form" method="POST" action="">
            <div class="form-group">
                <label>Заголовок</label>
                <input type="text" name="title" required
                       value="<?= htmlspecialchars($article['title']) ?>">
            </div>

            <div class="form-group">
                <label>Текст статьи</label>
                <textarea name="text" required style="min-height: 320px;"><?= htmlspecialchars($article['text']) ?></textarea>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 12px;">
                <button type="submit" class="btn">Сохранить</button>
                <a href="articles.php" class="btn btn-ghost">Отмена</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . "/../footer.php"; ?>
