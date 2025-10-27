<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Выгрузка пользователей</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            color: #2c3e50;
        }
        .message {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Выгрузка пользователей</h1>
        <div class="message">
            <p>Здравствуйте!</p>
            <p>Во вложении находится Excel файл с выгрузкой всех пользователей системы.</p>
            <p>Файл содержит следующие данные:</p>
            <ul>
                <li>ID пользователя</li>
                <li>ФИО</li>
                <li>E-mail (с гиперссылкой)</li>
                <li>Дата последнего входа</li>
            </ul>
            <p>Выгрузка создана: {{ date('d.m.Y H:i:s') }}</p>
        </div>
        <p>С уважением,<br>Команда разработки</p>
    </div>
</body>
</html>

