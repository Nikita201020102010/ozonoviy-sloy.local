<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Список пользователей — <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <h1>Список пользователей</h1>
    <p><a class="btn" href="?action=create">Добавить пользователя</a></p>
    <ul>
        <?php foreach ($users as $user): ?>
            <li>
                <a href="?action=show&id=<?= e($user->getId()) ?>">
                    <?= e($user->getName()) ?>
                </a> — <?= e($user->getEmail()) ?>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
</body>
</html>
