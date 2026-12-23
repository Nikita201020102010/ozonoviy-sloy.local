<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require 'includes/header.php';
?>

<div class="container">
    <h1>Смена пароля</h1>

    <?php if (isset($_SESSION['error'])): ?>
        <p style="color: red;"><?= htmlspecialchars($_SESSION['error']) ?></p>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
        <p style="color: green;"><?= htmlspecialchars($_SESSION['success']) ?></p>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <form action="actions/change_password_action.php" method="POST">
        <div>
            <label>Старый пароль:</label><br>
            <input type="password" name="old_password" required>
        </div>
        <br>
        <div>
            <label>Новый пароль:</label><br>
            <input type="password" name="new_password" required>
        </div>
        <br>
        <div>
            <label>Повторите новый пароль:</label><br>
            <input type="password" name="confirm_password" required>
        </div>
        <br>
        <button type="submit">Сменить пароль</button>
    </form>
</div>

<?php require 'includes/footer.php'; ?>