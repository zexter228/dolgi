<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Форма регистрации студента</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        form { max-width: 400px; border: 1px solid #ccc; padding: 20px; border-radius: 8px; }
        label { display: block; margin-top: 12px; }
        input[type="text"], input[type="number"] {
            width: 100%; padding: 8px; margin-top: 4px;
            box-sizing: border-box;
        }
        button {
            margin-top: 16px; padding: 10px 20px;
            background: #2c3e50; color: #fff;
            border: none; border-radius: 4px; cursor: pointer;
        }
        button:hover { background: #1a252f; }
    </style>
</head>
<body>

    <h1>Форма регистрации студента</h1>

    <form action="process.php" method="POST">

        <label>Имя:
            <input type="text" name="fname" placeholder="Введите имя" required>
        </label>

        <label>Возраст:
            <input type="number" name="fage" placeholder="От 16 до 100" required>
        </label>

        <label>Группа:
            <input type="text" name="group" placeholder="Например, ИС-21">
        </label>

        <button type="submit">Отправить</button>

    </form>

</body>
</html>