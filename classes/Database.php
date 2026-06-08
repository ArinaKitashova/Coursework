<?php

/**
 * Класс Database — работа с базой данных через mysqli.
 *
 * Реализует паттерн SINGLETON: в приложении существует только один
 * экземпляр класса с одним подключением. Это удобно — не нужно тащить
 * переменную $conn через все файлы, можно из любого места написать
 * Database::getInstance() и получить доступ к БД.
 *
 * Использование:
 *     $db = Database::getInstance();
 *     $rows = $db->select("SELECT * FROM quests WHERE id = ?", [5]);
 */
class Database
{
    // Единственный экземпляр класса (для Singleton)
    private static $instance = null;

    // Объект mysqli — то самое подключение
    private $mysqli;

    /**
     * Конструктор приватный — снаружи объект создать нельзя,
     * только через getInstance(). Это и есть суть Singleton.
     */
    private function __construct()
    {
        // Те же параметры, что в наших лабах
        $host = "localhost";
        $user = "root";
        $password = "";
        $dbname = "quest";

        // Создаём подключение через mysqli
        $this->mysqli = new mysqli($host, $user, $password, $dbname);

        // Проверяем ошибку подключения — бросаем исключение,
        // если что-то пошло не так
        if ($this->mysqli->connect_error) {
            throw new Exception("Ошибка подключения к БД: " . $this->mysqli->connect_error);
        }

        // Устанавливаем кодировку для корректной работы кириллицы
        $this->mysqli->set_charset("utf8mb4");
    }

    /**
     * Получить единственный экземпляр класса.
     * При первом вызове создаст подключение, далее возвращает то же самое.
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Выполнить SELECT-запрос и вернуть все строки.
     *
     * @param  string $sql    SQL-запрос (можно с ? для параметров)
     * @param  array  $params Значения для ? в запросе
     * @return array          Массив строк (каждая строка - ассоциативный массив)
     */
    public function select($sql, $params = [])
    {
        $stmt = $this->prepareStatement($sql, $params);
        $stmt->execute();

        $result = $stmt->get_result();
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        return $rows;
    }

    /**
     * Найти ОДНУ строку (первую из результата).
     * Возвращает ассоциативный массив или null, если ничего не найдено.
     */
    public function selectOne($sql, $params = [])
    {
        $rows = $this->select($sql, $params);
        return !empty($rows) ? $rows[0] : null;
    }

    /**
     * Выполнить INSERT / UPDATE / DELETE-запрос.
     * Возвращает количество затронутых строк.
     */
    public function execute($sql, $params = [])
    {
        $stmt = $this->prepareStatement($sql, $params);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    /** ID последней вставленной строки (нужен после INSERT) */
    public function lastInsertId()
    {
        return $this->mysqli->insert_id;
    }

    /** Закрыть подключение */
    public function close()
    {
        if ($this->mysqli) {
            $this->mysqli->close();
        }
    }

    /**
     * Вспомогательный метод: готовит подготовленный запрос и привязывает
     * параметры. Это защита от SQL-инъекций.
     */
    private function prepareStatement($sql, $params)
    {
        $stmt = $this->mysqli->prepare($sql);
        if ($stmt === false) {
            throw new Exception("Ошибка SQL: " . $this->mysqli->error);
        }

        // Если есть параметры — привязываем их к ?
        if (!empty($params)) {
            // Тип каждого параметра: i - число, s - строка, d - дробное
            $types = "";
            foreach ($params as $param) {
                if (is_int($param)) {
                    $types .= "i";
                } elseif (is_float($param)) {
                    $types .= "d";
                } else {
                    $types .= "s";
                }
            }
            // Привязываем массив параметров
            $stmt->bind_param($types, ...$params);
        }

        return $stmt;
    }

    /** Запрет клонирования Singleton */
    private function __clone() {}
}
