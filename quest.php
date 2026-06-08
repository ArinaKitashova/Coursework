<?php
require_once "db.php";

// Получаем id квеста из URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Загружаем квест через класс Quest
try {
    $quest = Quest::findById($id);
} catch (Exception $e) {
    die("Ошибка: " . $e->getMessage());
}

// Если квест не найден — на главную
if (!$quest) {
    header("Location: index.php");
    exit;
}

// Достаём ошибки и старые данные из сессии (после неуспешной попытки брони)
$errors = isset($_SESSION['booking_errors']) ? $_SESSION['booking_errors'] : [];
$old = isset($_SESSION['booking_old']) ? $_SESSION['booking_old'] : [];
unset($_SESSION['booking_errors'], $_SESSION['booking_old']);

$page_title = $quest->title;
include "header.php";
?>

<div class="container breadcrumbs">
    <a href="index.php">Главная</a> / <?= htmlspecialchars($quest->title) ?>
</div>

<div class="container quest-page">

    <!-- Левая колонка: описание -->
    <div class="quest-info">
        <!-- Большая картинка квеста -->
        <?php if ($quest->getImageUrl()): ?>
            <div class="quest-hero">
                <img src="<?= htmlspecialchars($quest->getImageUrl()) ?>"
                     alt="<?= htmlspecialchars($quest->title) ?>">
            </div>
        <?php else: ?>
            <div class="quest-hero placeholder">
                <span><?= htmlspecialchars(mb_substr($quest->title, 0, 1)) ?></span>
            </div>
        <?php endif; ?>

        <div class="quest-badges">
            <span class="badge badge-genre"><?= htmlspecialchars($quest->genre) ?></span>
            <span class="badge badge-difficulty <?= htmlspecialchars($quest->difficulty) ?>">
                <?= $quest->getDifficultyLabel() ?>
            </span>
        </div>

        <h1><?= htmlspecialchars($quest->title) ?></h1>
        <p class="quest-lead"><?= htmlspecialchars($quest->short_description) ?></p>

        <ul class="quest-specs">
            <li>
                <span class="spec-label">Игроки</span>
                <span class="spec-value"><?= $quest->min_players ?>–<?= $quest->max_players ?> человек</span>
            </li>
            <li>
                <span class="spec-label">Длительность</span>
                <span class="spec-value"><?= $quest->duration ?> минут</span>
            </li>
            <li>
                <span class="spec-label">Жанр</span>
                <span class="spec-value"><?= htmlspecialchars($quest->genre) ?></span>
            </li>
            <li>
                <span class="spec-label">Сложность</span>
                <span class="spec-value"><?= $quest->getDifficultyLabel() ?></span>
            </li>
        </ul>

        <div class="quest-full"><?= htmlspecialchars($quest->full_description) ?></div>
    </div>

    <!-- Правая колонка: форма бронирования с калькулятором -->
    <aside>
        <div class="booking-panel"
             id="bookingPanel"
             data-base="<?= $quest->base_price ?>"
             data-difficulty="<?= htmlspecialchars($quest->difficulty) ?>">

            <h3>Забронировать</h3>
            <p class="sub">Цена пересчитывается автоматически</p>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <b>Проверьте данные:</b>
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?= htmlspecialchars($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Табло калькулятора (JS пересчитывает живьём) -->
            <div class="price-display">
                <div class="label">Итого</div>
                <div class="amount"><span id="priceValue">—</span> <small>₽</small></div>
                <div class="breakdown" id="priceBreak">выберите параметры</div>
            </div>

            <form method="POST" action="book.php">
                <input type="hidden" name="quest_id" value="<?= $quest->id ?>">

                <div class="form-group">
                    <label>Количество игроков</label>
                    <select name="players" id="fPlayers">
                        <?php for ($p = $quest->min_players; $p <= $quest->max_players; $p++): ?>
                            <option value="<?= $p ?>"
                                <?= (isset($old['players']) && (int) $old['players'] === $p) ? 'selected' : '' ?>>
                                <?= $p ?> чел.
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Дата</label>
                        <input type="date" name="booking_date" id="fDate"
                               value="<?= htmlspecialchars(isset($old['booking_date']) ? $old['booking_date'] : '') ?>"
                               min="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="form-group">
                        <label>Время</label>
                        <select name="booking_time" id="fTime">
                            <?php
                            $times = ['10:00', '12:00', '14:00', '16:00', '18:00', '20:00', '22:00'];
                            $old_time = isset($old['booking_time']) ? $old['booking_time'] : '';
                            foreach ($times as $t):
                            ?>
                                <option value="<?= $t ?>" <?= $old_time === $t ? 'selected' : '' ?>>
                                    <?= $t ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Ваше имя</label>
                    <input type="text" name="client_name"
                           value="<?= htmlspecialchars(isset($old['client_name']) ? $old['client_name'] : '') ?>"
                           placeholder="Анна Иванова">
                </div>

                <div class="form-group">
                    <label>Телефон</label>
                    <input type="text" name="phone"
                           value="<?= htmlspecialchars(isset($old['phone']) ? $old['phone'] : '') ?>"
                           placeholder="+7 999 123 45 67">
                </div>

                <button type="submit" class="btn btn-accent btn-block">
                    Забронировать
                </button>
            </form>
        </div>
    </aside>
</div>

<!-- ============================================================
     Живой расчёт цены на JavaScript
     Коэффициенты совпадают с теми, что в book.php (серверный расчёт)
     ============================================================ -->
<script>
(function () {
    var panel = document.getElementById('bookingPanel');
    if (!panel) return;

    var basePrice = parseFloat(panel.dataset.base);
    var difficulty = panel.dataset.difficulty;

    var DIFFICULTY = { easy: 1.0, medium: 1.15, hard: 1.3 };

    function dayCoef(dateStr) {
        if (!dateStr) return null;
        var d = new Date(dateStr);
        var wd = d.getDay(); // 0=Вс, 5=Пт, 6=Сб
        return (wd === 0 || wd === 5 || wd === 6) ? 1.2 : 0.9;
    }
    function timeCoef(timeStr) {
        if (!timeStr) return null;
        var h = parseInt(timeStr.substring(0, 2), 10);
        if (h < 14) return 0.85;
        if (h < 18) return 1.0;
        return 1.15;
    }

    var elPlayers = document.getElementById('fPlayers');
    var elDate    = document.getElementById('fDate');
    var elTime    = document.getElementById('fTime');
    var elValue   = document.getElementById('priceValue');
    var elBreak   = document.getElementById('priceBreak');

    function recalc() {
        var players = parseInt(elPlayers.value, 10);
        var dc = dayCoef(elDate.value);
        var tc = timeCoef(elTime.value);
        var sc = DIFFICULTY[difficulty] || 1.0;

        if (!players || dc === null || tc === null) {
            elValue.textContent = '—';
            elBreak.textContent = 'выберите дату и время';
            return;
        }
        var total = Math.round(basePrice * players * dc * tc * sc);
        elValue.textContent = total.toLocaleString('ru-RU');
        elBreak.textContent = basePrice + ' × ' + players + ' × ' + dc + ' × ' + tc + ' × ' + sc;
    }

    elPlayers.addEventListener('change', recalc);
    elDate.addEventListener('change', recalc);
    elTime.addEventListener('change', recalc);
    recalc();
})();
</script>

<?php include "footer.php"; ?>
