<?php
// ===== 1. Переменные с данными студента =====
$name       = "Иван Петров";
$age        = 20;
$speciality = "Информационные системы и программирование";
$college    = "Мой колледж";

// ===== 2. Собственная переменная (по заданию) =====
$group      = "ИС-21";
$course     = 3;

// ===== 3. Математическое выражение =====
$a = 10;
$b = 3;
$result = $a + $b;          // можно поменять на - * / %
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Моя первая PHP-страница</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; line-height: 1.6; }
        h1   { color: #2c3e50; }
        p    { margin: 6px 0; }
        .box { border: 1px solid #ccc; padding: 16px; border-radius: 8px; max-width: 500px; }
    </style>
</head>
<body>

    <h1>Моя первая PHP-страница</h1>

    <div class="box">
        <p><strong>Имя:</strong> <?php echo $name; ?></p>
        <p><strong>Возраст:</strong> <?php echo $age; ?></p>
        <p><strong>Специальность:</strong> <?php echo $speciality; ?></p>
        <p><strong>Колледж:</strong> <?php echo $college; ?></p>

        <!-- собственная переменная -->
        <p><strong>Группа:</strong> <?php echo $group; ?></p>
        <p><strong>Курс:</strong> <?php echo $course; ?></p>

        <!-- результат математического выражения -->
        <p><strong>Пример:</strong>
            <?php echo $a . " + " . $b . " = " . $result; ?>
        </p>
    </div>

    <!-- Комментарий HTML: ниже — вывод через конкатенацию, как в примере -->
    <p>
        <?php
        echo "Студент: " . $name . ", возраст: " . $age . " лет.";
        ?>
    </p>

</body>
</html>