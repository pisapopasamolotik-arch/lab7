<?php
require_once 'config.php';

// ===================================
// ФУНКЦІЇ БАЗИ ДАНИХ (ВИКОРИСТАННЯ PDO)
// ===================================

/**
 * Встановлює з'єднання з базою даних за допомогою PDO.
 * @return PDO|false Об'єкт з'єднання або false у разі помилки.
 */
function connect_db() {
    // Формування рядка підключення: драйвер (mysql), хост, ім'я БД, кодування
    $dsn = 'mysql:host=' . DB_SERVER . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    
    // Опції PDO для обробки помилок та формату отримання даних
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Кидати винятки при помилках
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,     // Отримувати дані як асоціативний масив
        PDO::ATTR_EMULATE_PREPARES   => false,                // Використовувати нативну підготовку запитів
    ];

    try {
        $pdo = new PDO($dsn, DB_USERNAME, DB_PASSWORD, $options);
        return $pdo;
    } catch (\PDOException $e) {
        // Виведення повідомлення про помилку підключення
        error_log("Помилка підключення до БД (PDO): " . $e->getMessage());
        echo "<h2>❌ Системна помибка підключення до БД. Перевірте: 1) налаштування в config.php; 2) чи активовано розширення pdo_mysql.</h2>";
        return false;
    }
}

/**
 * Отримує всі відповіді з бази даних (для admin.php).
 * @return array Масив з відповідями.
 */
function get_all_responses() {
    $pdo = connect_db();
    if (!$pdo) return [];

    try {
        $stmt = $pdo->query("SELECT id, name, email, q1_aspect, q2_kelvin, q3_feature, response_time FROM responses ORDER BY response_time DESC");
        return $stmt->fetchAll();
    } catch (\PDOException $e) {
        error_log("Помилка вибірки даних (PDO): " . $e->getMessage());
        return [];
    }
}

/**
 * Видаляє запис з таблиці responses за його ID (Бонус 6).
 */
function delete_response($id) {
    $pdo = connect_db();
    if (!$pdo) return false;

    try {
        $stmt = $pdo->prepare("DELETE FROM responses WHERE id = ?");
        // execute([$id]) виконує підготовлений запит
        return $stmt->execute([$id]); 
    } catch (\PDOException $e) {
        error_log("Помилка видалення (PDO): " . $e->getMessage());
        return false;
    }
}

// ===================================
// ФУНКЦІЯ ОБРОБКИ ФОРМИ (Завдання 2, 3, 4)
// ===================================

/**
 * Обробляє дані форми та зберігає їх у базу даних MySQL (через PDO).
 */
// ... інші функції (connect_db, get_all_responses, delete_response) залишаються без змін ...

/**
 * Обробляє дані форми та зберігає їх у базу даних MySQL (через PDO).
 * Повертає результат у форматі JSON для AJAX.
 */
function process_survey_data() {
    
    // Встановлюємо заголовок для відповіді AJAX
    header('Content-Type: application/json');

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        echo json_encode(['status' => 'error', 'message' => 'Невірний метод запиту.']);
        return;
    }
    
    // Отримання та очищення даних
    $name = htmlspecialchars($_POST['name'] ?? 'Анонім');
    $email = htmlspecialchars($_POST['email'] ?? 'Не вказано');
    $q1_aspect = htmlspecialchars($_POST['q1_aspect'] ?? 'Не обрано');
    $q2_kelvin = htmlspecialchars($_POST['q2_kelvin'] ?? 'Не обрано');
    $q3_feature = htmlspecialchars($_POST['q3_feature'] ?? 'Не вказано');
    
    $response_time = date('Y-m-d H:i:s'); 
    
    $pdo = connect_db();
    if (!$pdo) {
        echo json_encode(['status' => 'error', 'message' => 'Помилка підключення до бази даних.']);
        return;
    }

    try {
        $sql = "INSERT INTO responses (name, email, q1_aspect, q2_kelvin, q3_feature, response_time) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        $success = $stmt->execute([$name, $email, $q1_aspect, $q2_kelvin, $q3_feature, $response_time]);
        
        if ($success) {
            // Успішна відповідь у форматі JSON
            echo json_encode([
                'status' => 'success', 
                'name' => $name,
                'time' => $response_time,
                'message' => "Ваша відповідь успішно збережена!",
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Не вдалося зберегти дані.']);
        }

    } catch (\PDOException $e) {
        error_log("Помилка збереження даних (AJAX): " . $e->getMessage());
        echo json_encode(['status' => 'error', 'message' => 'Системна помилка збереження.']);
    }
}