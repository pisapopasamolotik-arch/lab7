<?php
session_start(); 

// Перевірка авторизації
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

require_once 'functions.php';

$responses = get_all_responses();

if (empty($responses)) {
    die("Немає даних для експорту.");
}

// 1. Встановлення заголовків для CSV-файлу
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=survey_responses_' . date('Ymd_His') . '.csv');

$output = fopen('php://output', 'w');

// Визначаємо заголовки стовпців для CSV
$headers = ['ID', 'Дата/Час', 'Ім\'я', 'Email', 'Аспект (Q1)', 'Кельвін (Q2)', 'Побажання (Q3)'];
fputcsv($output, $headers, ';'); 

// 2. Запис даних
foreach ($responses as $row) {
    $csv_row = [
        $row['id'],
        $row['response_time'],
        $row['name'],
        $row['email'],
        $row['q1_aspect'],
        $row['q2_kelvin'],
        $row['q3_feature']
    ];
    fputcsv($output, $csv_row, ';');
}

fclose($output);
exit;
?>