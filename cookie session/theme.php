<?php
// Тема хранится в Cookie: theme=dark / light
$theme = $_COOKIE['theme'] ?? 'light';

// Обработка переключения
if (isset($_GET['set'])) {
    $newTheme = $_GET['set'] === 'dark' ? 'dark' : 'light';
    setcookie('theme', $newTheme, time() + 3600 * 24 * 30, '/'); // на 30 дней
    header('Location: theme.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Тема оформления</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: <?= $theme === 'dark' ? '#1a1a2e' : '#ffffff' ?>;
            color: <?= $theme === 'dark' ? '#f0f0f0' : '#222222' ?>;
        }
        a { color: <?= $theme === 'dark' ? '#8ab4f8' : '#2c3e50' ?>; }
    </style>
</head>
<body>

    <h1>Тема оформления: <?= htmlspecialchars($theme) ?></h1>

    <p>Текущая тема хранится в Cookie <code>theme</code>.</p>

    <p>
        <a href="?set=light">Светлая тема</a> |
        <a href="?set=dark">Тёмная тема</a>
    </p>

    <p><a href="profile.php">Назад на личную страницу</a></p>

</body>
</html>