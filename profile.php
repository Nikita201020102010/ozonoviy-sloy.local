<?php
declare(strict_types=1);

require_once __DIR__ . '/core.php';

use App\Repositories\UserRepository;

if (!isset($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit();
}

$userRepo = new UserRepository($pdo);
$user = $userRepo->findById((int)$_SESSION['user_id']);

if (!$user) {
    session_destroy();
    header('Location: /login.php');
    exit();
}

require __DIR__ . '/includes/header.php';
?>

<section class="profile-wrapper">
    <div class="profile-header">
        <h1>Личный кабинет</h1>
        <p>Управление аккаунтом и безопасностью</p>
    </div>

    <div class="profile-grid">
        <div class="profile-card">
            <h2>Мои данные</h2>
            <div class="info-list">
                <div class="info-item">
                    <span class="info-label">ID аккаунта</span>
                    <span class="info-value">#<?= $user->getId() ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">ФИО</span>
                    <span class="info-value"><?= htmlspecialchars($user->getFullName()) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">E-mail</span>
                    <span class="info-value"><?= htmlspecialchars($user->getEmail()) ?></span>
                </div>
            </div>
        </div>

        <div class="profile-card">
            <h2>Смена пароля</h2>

            <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <?= htmlspecialchars($_SESSION['error']) ?>
                    <?php unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($_SESSION['success']) ?>
                    <?php unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <form action="/actions/change_password_action.php" method="POST" class="password-form">
                <div class="form-group">
                    <label for="old_password">Текущий пароль</label>
                    <input type="password" id="old_password" name="old_password" placeholder="Введите старый пароль" required>
                </div>

                <div class="form-group">
                    <label for="new_password">Новый пароль</label>
                    <input type="password" id="new_password" name="new_password" placeholder="Минимум 6 символов и спецсимвол" minlength="6" required>
                    <span class="input-hint">Только латиница, цифры и минимум 1 спецсимвол (!@#$%)</span>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Подтверждение пароля</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Повторите новый пароль" minlength="6" required>
                </div>

                <button type="submit" class="btn-submit">Обновить пароль</button>
            </form>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>