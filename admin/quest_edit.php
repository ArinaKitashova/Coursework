<?php
require_once "check_auth.php";

// Если передан id - редактируем, иначе создаём
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$is_new = ($id === 0);

// Создаём или загружаем объект Quest
if ($is_new) {
    $quest = new Quest();
    // Значения по умолчанию
    $quest->genre = 'Приключения';
    $quest->difficulty = 'medium';
    $quest->min_players = 2;
    $quest->max_players = 6;
    $quest->duration = 60;
    $quest->base_price = 1000;
} else {
    try {
        $quest = Quest::findById($id);
    } catch (Exception $e) {
        die("Ошибка: " . $e->getMessage());
    }
    if (!$quest) {
        header("Location: quests.php");
        exit;
    }
}

$error = '';

// Обработка отправленной формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Заполняем свойства объекта значениями из формы
    $quest->title             = trim($_POST['title']);
    $quest->short_description = trim($_POST['short_description']);
    $quest->full_description  = trim($_POST['full_description']);
    $quest->genre             = trim($_POST['genre']);
    $quest->difficulty        = $_POST['difficulty'];
    $quest->min_players       = (int) $_POST['min_players'];
    $quest->max_players       = (int) $_POST['max_players'];
    $quest->duration          = (int) $_POST['duration'];
    $quest->base_price        = (int) $_POST['base_price'];

    // =================================================================
    // ЗАГРУЗКА КАРТИНКИ
    // Если пользователь выбрал файл - сохраняем его в uploads/quests/
    // =================================================================
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload = $_FILES['image'];

        // Разрешённые типы файлов
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];

        // Проверяем размер (макс. 2 МБ) и тип
        if ($upload['size'] > 2 * 1024 * 1024) {
            $error = 'Картинка слишком большая (максимум 2 МБ)';
        } elseif (!in_array($upload['type'], $allowed)) {
            $error = 'Допустимы только изображения (JPG, PNG, GIF, WebP, SVG)';
        } else {
            // Папка для загруженных картинок
            $upload_dir = __DIR__ . "/../uploads/quests/";
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            // Генерируем уникальное имя файла, чтобы не было конфликтов
            $ext = pathinfo($upload['name'], PATHINFO_EXTENSION);
            $new_filename = 'quest_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
            $target = $upload_dir . $new_filename;

            // Перемещаем загруженный файл
            if (move_uploaded_file($upload['tmp_name'], $target)) {
                // Удаляем старую картинку (если была)
                if (!$is_new && $quest->image && file_exists($upload_dir . $quest->image)) {
                    @unlink($upload_dir . $quest->image);
                }
                $quest->image = $new_filename;
            } else {
                $error = 'Не удалось сохранить файл';
            }
        }
    }
    // Если ошибок нет - сохраняем квест (метод save() сам решает INSERT или UPDATE)
    if (empty($error)) {
        try {
            $quest->save();
            header("Location: quests.php");
            exit;
        } catch (Exception $e) {
            $error = "Ошибка сохранения: " . $e->getMessage();
        }
    }
}

$page_title = $is_new ? "Новый квест" : "Редактирование квеста";
include __DIR__ . "/../header.php";
?>

<div class="admin-layout">
    <?php include "sidebar.php"; ?>

    <div class="admin-content">
        <div class="admin-head">
            <h1><?= $is_new ? 'Новый квест' : 'Редактирование квеста' ?></h1>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- ВАЖНО: enctype="multipart/form-data" - обязательно для загрузки файлов! -->
        <form class="admin-form" method="POST" action="" enctype="multipart/form-data">

            <!-- Картинка квеста -->
            <div class="form-group">
                <label>Картинка квеста</label>
                <?php if ($quest->getImageUrl()): ?>
                    <div class="image-preview">
                        <img src="<?= htmlspecialchars($quest->getImageUrl()) ?>" alt="">
                    </div>
                <?php else: ?>
                    <div class="image-preview empty">Нет картинки</div>
                <?php endif; ?>
                <input type="file" name="image" accept="image/*">
                <small style="color: var(--text-muted); display: block; margin-top: 6px;">
                    JPG, PNG, GIF, WebP или SVG. Максимум 2 МБ.
                </small>
            </div>

            <div class="form-group">
                <label>Название</label>
                <input type="text" name="title" required
                       value="<?= htmlspecialchars($quest->title) ?>">
            </div>

            <div class="form-group">
                <label>Краткое описание (для карточки на главной)</label>
                <textarea name="short_description" required style="min-height: 70px;"><?= htmlspecialchars($quest->short_description) ?></textarea>
            </div>

            <div class="form-group">
                <label>Полное описание</label>
                <textarea name="full_description" required style="min-height: 160px;"><?= htmlspecialchars($quest->full_description) ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Жанр</label>
                    <input type="text" name="genre" required
                           value="<?= htmlspecialchars($quest->genre) ?>">
                </div>
                <div class="form-group">
                    <label>Сложность</label>
                    <select name="difficulty">
                        <option value="easy"   <?= $quest->difficulty === 'easy'   ? 'selected' : '' ?>>Лёгкий</option>
                        <option value="medium" <?= $quest->difficulty === 'medium' ? 'selected' : '' ?>>Средний</option>
                        <option value="hard"   <?= $quest->difficulty === 'hard'   ? 'selected' : '' ?>>Сложный</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Мин. игроков</label>
                    <input type="number" name="min_players" required min="1"
                           value="<?= $quest->min_players ?>">
                </div>
                <div class="form-group">
                    <label>Макс. игроков</label>
                    <input type="number" name="max_players" required min="1"
                           value="<?= $quest->max_players ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Длительность (минут)</label>
                    <input type="number" name="duration" required min="30"
                           value="<?= $quest->duration ?>">
                </div>
                <div class="form-group">
                    <label>Цена за игрока (₽)</label>
                    <input type="number" name="base_price" required min="0" step="100"
                           value="<?= $quest->base_price ?>">
                </div>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 12px;">
                <button type="submit" class="btn">Сохранить</button>
                <a href="quests.php" class="btn btn-ghost">Отмена</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . "/../footer.php"; ?>
