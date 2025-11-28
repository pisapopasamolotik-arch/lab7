<?php
session_start();
require_once 'config.php'; 
require_once 'functions.php'; 

// --- ПЕРЕВІРКА АВТОРИЗАЦІЇ ---
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

$message = '';
// ... (Логіка видалення та обробки повідомлень залишається без змін) ...
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_to_delete = (int)$_GET['id'];
    if (delete_response($id_to_delete)) {
        header("Location: admin.php?msg=" . urlencode("<p style='color: green;'>✅ Запис з ID {$id_to_delete} успішно видалено.</p>"));
        exit;
    } else {
        $message = "<p style='color: red;'>❌ Помилка видалення запису з ID {$id_to_delete}.</p>";
    }
}
if (isset($_GET['msg'])) {
    $message = urldecode($_GET['msg']);
}

$responses = get_all_responses();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Адмін-панель</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #121212;
            color: #e0e0e0;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #1e1e1e;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #4CAF50;
        }
        .nav a, .user-info a, .export-btn {
            color: #e0e0e0;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background-color 0.3s;
            margin-left: 10px;
        }
        .nav a:hover, .user-info a:hover {
            background-color: #333;
        }
        .container {
            padding: 30px;
        }
        h1 {
            color: #4CAF50;
            border-bottom: 1px solid #333;
            padding-bottom: 10px;
        }
        /* Стилі для таблиці */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #1e1e1e;
        }
        th, td {
            border: 1px solid #333;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #2a2a2a;
            color: #4CAF50;
        }
        tr:nth-child(even) {
            background-color: #171717;
        }
        .export-btn {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        .delete-link {
            color: #ff4d4d;
            text-decoration: none;
            transition: color 0.3s;
        }
        .delete-link:hover {
            color: #ff1a1a;
        }
    </style>
    <script>
        function confirmDelete(id) {
            return confirm("Ви впевнені, що хочете видалити запис ID: " + id + "?");
        }
    </script>
</head>
<body>
    
    <div class="header">
        <div class="nav">
            <a href="survey.php">📝 Опитування</a>
            <a href="admin.php">📊 Адмін-панель</a>
        </div>
        <div class="user-info">
            Увійшли як: **<?php echo htmlspecialchars($_SESSION['username']); ?>** <a href="logout.php">🚪 Вийти</a>
        </div>
    </div>
    
    <div class="container">
        <h1>📊 Відповіді опитування (З БД)</h1>
        
        <?php echo $message; ?>

        <a href="export.php" class="export-btn">
            ⬇️ Експортувати всі відповіді (.csv)
        </a>

        <?php if (empty($responses)): ?>
            <p>Немає жодних збережених відповідей у базі даних.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Дата/Час</th>
                        <th>Ім'я</th>
                        <th>Email</th>
                        <th>Аспект (Q1)</th>
                        <th>Кельвін (Q2)</th>
                        <th>Побажання (Q3)</th>
                        <th>Дія</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    foreach ($responses as $data) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($data['id']) . "</td>";
                        echo "<td>" . htmlspecialchars($data['response_time']) . "</td>";
                        echo "<td>" . htmlspecialchars($data['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($data['email']) . "</td>";
                        echo "<td>" . htmlspecialchars($data['q1_aspect']) . "</td>";
                        echo "<td>" . htmlspecialchars($data['q2_kelvin']) . "</td>";
                        
                        $feature_display = (strlen($data['q3_feature']) > 50) ? 
                                           substr(htmlspecialchars($data['q3_feature']), 0, 50) . '...' : 
                                           htmlspecialchars($data['q3_feature']);
                        echo "<td>" . $feature_display . "</td>";
                        
                        // Кнопка ВИДАЛЕННЯ (Бонус 6)
                        echo "<td>";
                        echo "<a href='admin.php?action=delete&id=" . $data['id'] . "' onclick='return confirmDelete(" . $data['id'] . ")' class='delete-link'>Видалити</a>";
                        echo "</td>";
                        
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>