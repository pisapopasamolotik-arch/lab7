<?php
// Встановлюємо заголовок, щоб браузер розумів, що це простий текст
header('Content-Type: text/plain; charset=utf-8');

$file_path = 'jokes.txt';

if (!file_exists($file_path)) {
    echo "Помилка: файл із жартами не знайдено!";
    exit;
}

// 1. Зчитуємо весь вміст файлу як один рядок
$content = file_get_contents($file_path);

// 2. Розділяємо вміст за маркером "***"
// Використовуємо функцію trim() для видалення зайвих пробілів/переходів рядка
$jokes = array_map('trim', explode('***', $content));

// 3. Фільтруємо порожні рядки, які могли з'явитися в результаті розділення
$jokes = array_filter($jokes);

if (empty($jokes)) {
    echo "Файл із жартами порожній або неправильно відформатований.";
    exit;
}

// 4. Вибираємо випадковий індекс
$random_index = array_rand($jokes);

// 5. Виводимо випадковий жарт
echo $jokes[$random_index];
?>