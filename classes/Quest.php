<?php


class Quest
{
    // Свойства класса соответствуют столбцам таблицы quests
    public $id;
    public $title;
    public $short_description;
    public $full_description;
    public $genre;
    public $difficulty;
    public $min_players;
    public $max_players;
    public $duration;
    public $base_price;
    public $image;

    /**
     * Получить ВСЕ квесты из БД.
     * Возвращает массив объектов Quest.
     */
    public static function findAll()
    {
        $db = Database::getInstance();
        $rows = $db->select("SELECT * FROM quests ORDER BY id");

        // Превращаем массив строк в массив объектов Quest
        $quests = [];
        foreach ($rows as $row) {
            $quests[] = self::fromArray($row);
        }
        return $quests;
    }

    /**
     * Найти ОДИН квест по id.
     * Возвращает объект Quest или null.
     */
    public static function findById($id)
    {
        $db = Database::getInstance();
        $row = $db->selectOne("SELECT * FROM quests WHERE id = ?", [(int) $id]);
        return $row ? self::fromArray($row) : null;
    }

    /**
     * Создаёт объект Quest из строки БД (ассоциативного массива).
     * Просто копирует все поля из массива в свойства объекта.
     */
    private static function fromArray($row)
    {
        $quest = new self();
        foreach ($row as $key => $value) {
            // isset проверяет, что свойство с таким именем существует
            if (property_exists($quest, $key)) {
                $quest->$key = $value;
            }
        }
        return $quest;
    }

    /**
     * Сохранить квест в БД.
     * - Если у объекта НЕТ id, это новый квест — INSERT
     * - Если id уже есть, обновляем существующий — UPDATE
     */
    public function save()
    {
        $db = Database::getInstance();

        if ($this->id) {
            // Обновляем существующий квест
            $db->execute(
                "UPDATE quests SET
                    title = ?, short_description = ?, full_description = ?,
                    genre = ?, difficulty = ?, min_players = ?, max_players = ?,
                    duration = ?, base_price = ?, image = ?
                 WHERE id = ?",
                [
                    $this->title, $this->short_description, $this->full_description,
                    $this->genre, $this->difficulty, (int) $this->min_players,
                    (int) $this->max_players, (int) $this->duration,
                    (int) $this->base_price, $this->image, (int) $this->id
                ]
            );
        } else {
            // Создаём новый квест
            $db->execute(
                "INSERT INTO quests
                    (title, short_description, full_description, genre, difficulty,
                     min_players, max_players, duration, base_price, image)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [
                    $this->title, $this->short_description, $this->full_description,
                    $this->genre, $this->difficulty, (int) $this->min_players,
                    (int) $this->max_players, (int) $this->duration,
                    (int) $this->base_price, $this->image
                ]
            );
            // Сохраняем id новой записи в объект
            $this->id = $db->lastInsertId();
        }
    }

    /** Удалить этот квест из БД */
    public function delete()
    {
        if (!$this->id) {
            return;
        }
        $db = Database::getInstance();
        // Заодно удалим картинку с диска, если она была
        if ($this->image && file_exists(__DIR__ . "/../uploads/quests/" . $this->image)) {
            @unlink(__DIR__ . "/../uploads/quests/" . $this->image);
        }
        $db->execute("DELETE FROM quests WHERE id = ?", [(int) $this->id]);
    }

    /**
     * Перевод сложности на русский язык.
     * Это уже не работа с БД — это поведение, которое относится к объекту.
     * Логично держать его в классе.
     */
    public function getDifficultyLabel()
    {
        $labels = [
            'easy'   => 'Лёгкий',
            'medium' => 'Средний',
            'hard'   => 'Сложный',
        ];
        return isset($labels[$this->difficulty]) ? $labels[$this->difficulty] : $this->difficulty;
    }

    /**
     * Путь к картинке для отображения в HTML.
     * Если картинки нет — возвращает null (шаблон покажет заглушку).
     */
    public function getImageUrl()
    {
        return $this->image ? "/uploads/quests/" . $this->image : null;
    }

    /**
     * Минимальная цена за сеанс (для отображения "от X ₽").
     */
    public function getMinPrice()
    {
        return $this->base_price * $this->min_players;
    }
}
