<?php
// Cookie и сессия должны устанавливаться ДО вывода HTML
session_start();

// Обработка формы входа
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');

    if ($username !== '') {
        // 1. Сессия — состояние на сервере
        $_SESSION['username'] = $username;

        // 2. Cookie — небольшой идентификатор/имя на стороне клиента (на 1 час)
        setcookie('username', $username, time() + 3600, '/');

        // Переадресация на личную страницу
        header('Location: profile.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход — Cookie и Session</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        form { max-width: 400px; border: 1px solid #ccc; padding: 20px; border-radius: 8px; }
        label { display: block; margin-top: 12px; }
        input { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        button { margin-top: 16px; padding: 10px 20px; background: #2c3e50; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        a { color: #2c3e50; }
    </style>
</head>
<body>

    <h1>Вход на сайт</h1>

    <form method="POST" action="">
        <label>Имя пользователя:
            <input type="text" name="username" placeholder="Введите имя" required>
        </label>
        <button type="submit">Войти</button>
    </form>

    <p><a href="profile.php">Перейти на личную страницу</a></p>

</body>
</html>