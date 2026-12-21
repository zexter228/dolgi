<?php
session_start();

// Проверяем, есть ли имя в сессии
if (isset($_SESSION['username'])) {
    $user = $_SESSION['username'];
    echo "<h1>Добро пожаловать, $user!</h1>";
    echo "<p>Вы вошли через сессию (<code>\$_SESSION['username']</code>).</p>";
} elseif (isset($_COOKIE['username'])) {
    $user = $_COOKIE['username'];
    echo "<h1>Добро пожаловать, $user!</h1>";
    echo "<p>Сессия не найдена, но имя прочитано из Cookie (<code>\$_COOKIE['username']</code>).</p>";
} else {
    echo "<h1>Вы не вошли</h1>";
    echo "<p>Пожалуйста, <a href='index.php'>войдите</a>.</p>";
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личная страница</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        a { color: #2c3e50; }
    </style>
</head>
<body>

    <hr>

    <p>
        <a href="index.php">На главную</a> |
        <a href="theme.php">Переключить тему (Cookie)</a> |
        <a href="logout.php">Выйти</a>
    </p>

</body>
</html>