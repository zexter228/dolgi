<?php
session_start();

// Удаляем имя из сессии
unset($_SESSION['username']);

// Полностью уничтожаем сессию
session_destroy();

// Удаляем Cookie (срок действия — в прошлом)
setcookie('username', '', time() - 3600, '/');

echo "<h1>Вы вышли</h1>";
echo "<p><a href='index.php'>Вернуться на главную</a></p>";
?>