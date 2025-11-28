<?php
require_once 'functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    process_survey_data();
    exit;
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Опитування: Sons of the Forest (AJAX)</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <style>
        /* ... СТИЛІ З ПОПЕРЕДНЬОГО РЕДИЗАЙНУ ЗАЛИШАЮТЬСЯ ... */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #121212; 
            color: #e0e0e0; 
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }
        h1 {
            color: #4CAF50; 
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        form {
            background-color: #1e1e1e;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 650px;
        }
        fieldset {
            border: 1px solid #444;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        legend {
            color: #4CAF50;
            font-size: 1.2em;
            padding: 0 10px;
            font-weight: bold;
        }
        input[type="text"], input[type="email"], textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 10px;
            border: 1px solid #555;
            border-radius: 5px;
            background-color: #2a2a2a;
            color: #e0e0e0;
            box-sizing: border-box;
        }
        label { margin-right: 15px; }
        
        input[type="submit"], #new-joke-btn {
            background-color: #4CAF50;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            transition: background-color 0.3s ease;
            margin-right: 10px; /* Відступ від кнопки */
        }
        #new-joke-btn {
            background-color: #007bff; /* Інший колір для кнопки гумору */
            padding: 8px 15px;
            font-size: 0.9em;
        }
        #new-joke-btn:hover {
            background-color: #0056b3;
        }

        #response-message { margin-top: 20px; padding: 15px; border-radius: 5px; font-weight: bold; display: none; }
        .success { background-color: #4CAF5033; color: #4CAF50; border: 1px solid #4CAF50; }
        .error { background-color: #f4433633; color: #f44336; border: 1px solid #f44336; }
        
        /* Стилі для області жарту */
        #joke-area {
            background-color: #2a2a2a;
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 8px;
            border-left: 3px solid #007bff;
            width: 100%;
            max-width: 650px;
        }
        .joke-text {
            color: #ccc;
            margin: 5px 0 10px 0; 
            min-height: 20px;
            font-style: italic;
        }
        
        /* Анімація завантаження */
        #loading-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.8); justify-content: center; align-items: center; flex-direction: column; color: white; font-size: 1.5em; z-index: 1000; }
        .spinner { border: 8px solid #f3f3f3; border-top: 8px solid #4CAF50; border-radius: 50%; width: 60px; height: 60px; animation: spin 1s linear infinite; margin-bottom: 20px; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body>

    <div style="position: absolute; top: 10px; right: 10px; display: flex; gap: 10px;">
        <a href="bonus.html" style="color: #007bff; text-decoration: none; border: 1px solid #007bff; padding: 5px 10px; border-radius: 5px;">📊 Таблиця (Бонус)</a>
        <a href="admin.php" style="color: #4CAF50; text-decoration: none; border: 1px solid #4CAF50; padding: 5px 10px; border-radius: 5px;">🔐 Адмін-панель</a>
    </div>

    <h1>📝 Опитування: Sons of the Forest (AJAX)</h1>
    
    
    <div id="joke-area">
        <p style="color: #007bff;">🔥 Жарт про програмування та життя:</p>
        <p class="joke-text" id="joke-content">Завантаження...</p>
        <button id="new-joke-btn">Новий жарт</button> 
    </div>
    
    <p>Ваша відповідь буде надіслана без перезавантаження сторінки (Lab 7).</p>

    <div id="response-message"></div>

    <form id="survey-form" method="POST" action="survey.php">

        <fieldset>
            <legend>Ваші контактні дані</legend>
            <label for="name">Ваше ім'я (респондента):</label>
            <input type="text" id="name" name="name" required>
            <label for="email">Ваш email (респондента):</label>
            <input type="email" id="email" name="email" required>
        </fieldset>

        <fieldset>
            <legend>Питання про гру</legend>
            <p>1. Який аспект гри вам найбільше подобається?</p>
            <input type="radio" id="aspect1" name="q1_aspect" value="Дослідження світу" required>
            <label for="aspect1">Дослідження світу</label>
            <input type="radio" id="aspect2" name="q1_aspect" value="Будівництво бази">
            <label for="aspect2">Будівництво бази</label>
            <input type="radio" id="aspect3" name="q1_aspect" value="Бої з ворогами">
            <label for="aspect3">Бої з ворогами</label>
            <br><br>
            
            <p>2. Наскільки ви задоволені поведінкою напарника Кельвіна?</p>
            <input type="radio" id="kelvin1" name="q2_kelvin" value="Дуже задоволений" required>
            <label for="kelvin1">Дуже задоволений</label>
            <input type="radio" id="kelvin2" name="q2_kelvin" value="Задоволений">
            <label for="kelvin2">Задоволений</label>
            <input type="radio" id="kelvin3" name="q2_kelvin" value="Могло бути краще">
            <label for="kelvin3">Могло бути краще</label>
            <br><br>

            <label for="q3_feature">3. Яке оновлення чи функцію ви хотіли б бачити в грі?</label>
            <textarea id="q3_feature" name="q3_feature" rows="4" cols="50"></textarea><br>
        </fieldset>
        
        <input type="submit" value="Надіслати відповідь">
    </form>

    <div id="loading-overlay">
        <div class="spinner"></div>
        <p>Надсилаємо дані...</p>
    </div>

    <script>
        $(document).ready(function() {
            
            // === 1. ФУНКЦІЯ ЗАВАНТАЖЕННЯ ЖАРТУ ===
            function loadJoke() {
                $('#joke-content').text('Завантаження...');
                $.ajax({
                    url: 'get_joke.php', // Скрипт, що повертає жарт
                    type: 'GET',
                    success: function(jokeText) {
                        // Видаляємо зайві переходи рядка, які можуть бути у файлі
                        $('#joke-content').html(jokeText.replace(/\n/g, '<br>')); 
                    },
                    error: function() {
                        $('#joke-content').html('Не вдалося завантажити жарт. Перевірте get_joke.php.');
                    }
                });
            }

            loadJoke(); // Завантажуємо жарт одразу при запуску сторінки
            
            // === 2. ОБРОБКА КНОПКИ "НОВИЙ ЖАРТ" ===
            $('#new-joke-btn').on('click', function() {
                loadJoke(); // Викликаємо функцію завантаження
            });

            // === 3. ОБРОБКА ФОРМИ (Завдання 3, ЛР7) ===
            $('#survey-form').on('submit', function(e) {
                e.preventDefault(); 
                
                $('#loading-overlay').css('display', 'flex');
                $('#response-message').hide();

                $.ajax({
                    type: 'POST',
                    url: 'survey.php',
                    data: $(this).serialize(),
                    dataType: 'json',

                    success: function(response) {
                        let msgDiv = $('#response-message');
                        msgDiv.removeClass('success error');
                        
                        if (response.status === 'success') {
                            msgDiv.addClass('success');
                            msgDiv.html('✔️ ' + response.message + ' (Дякуємо, ' + response.name + ')');
                            $('#survey-form')[0].reset();
                            loadJoke(); // Оновлюємо жарт після успішної відправки
                        } else {
                            msgDiv.addClass('error');
                            msgDiv.html('❌ ' + response.message);
                        }
                        
                        msgDiv.slideDown();
                    },
                    error: function(xhr, status, error) {
                        $('#response-message').removeClass('success').addClass('error').html('❌ Помилка зв\'язку: ' + error).slideDown();
                    },
                    complete: function() {
                        $('#loading-overlay').hide();
                    }
                });
            });
        });
    </script>
</body>
</html>