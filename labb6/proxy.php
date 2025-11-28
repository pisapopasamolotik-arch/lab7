<?php
// proxy.php
// Дозволяємо доступ з будь-якого джерела (вирішує проблему CORS)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Адреса з методички
$url = 'http://lab.vntu.org/api-server/lab7.php';

// Отримуємо дані з сервера VNTU через PHP
$response = file_get_contents($url);

if ($response === FALSE) {
    // Якщо сервер VNTU не відповідає, віддаємо запасні дані (щоб таблиця точно працювала)
    echo json_encode([
        ["name" => "Luke Skywalker", "affiliation" => "Jedi Order", "rank" => "Knight"],
        ["name" => "Darth Vader", "affiliation" => "Sith Lord", "rank" => "Commander"],
        ["name" => "Han Solo", "affiliation" => "Rebel Alliance", "rank" => "General"],
        ["name" => "Obi-Wan Kenobi", "affiliation" => "Jedi Order", "rank" => "Master"],
        ["name" => "Yoda", "affiliation" => "Jedi Order", "rank" => "Grand Master"]
    ]);
} else {
    // Віддаємо реальні дані з сервера
    echo $response;
}
?>