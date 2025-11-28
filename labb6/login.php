<?php
session_start();
require_once 'config.php'; 
// Підключаємо функції для можливої перевірки (хоча логіка тут мінімальна)
require_once 'functions.php'; 

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_user = $_POST['username'] ?? '';
    $input_pass = $_POST['password'] ?? '';

    if ($input_user === ADMIN_USER && $input_pass === ADMIN_PASS) {
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $input_user;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Невірний логін або пароль.";
    }
}

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Вхід для адміністратора</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #121212; /* Темний фон */
            color: #e0e0e0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .login-container {
            background-color: #1e1e1e;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
            width: 350px;
            text-align: center;
        }
        h1 {
            color: #4CAF50;
            margin-bottom: 25px;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #333;
            border-radius: 4px;
            background-color: #2a2a2a;
            color: #e0e0e0;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1em;
            transition: background-color 0.3s;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        .error {
            color: #ff4d4d;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>🔐 Вхід адміністратора</h1>
        <?php if (!empty($error)): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <form action="login.php" method="post">
            <input type="text" id="username" name="username" placeholder="Логін" required><br>
            <input type="password" id="password" name="password" placeholder="Пароль" required><br>
            <input type="submit" value="Увійти">
        </form>
    </div>
</body>
</html>