<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Карточка пользователя — <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <h1>Карточка пользователя</h1>
    <p><strong>ID:</strong> <?= e($user->getId()) ?></p>
    <p><strong>Имя:</strong> <?= e($user->getName()) ?></p>
    <p><strong>Email:</strong> <?= e($user->getEmail()) ?></p>
    <p><a href="index.php">Назад к списку</a></p>
</div>
</body>
</html>
