<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['user_id'])) {
    header('Location: /profile.php');
    exit();
}
require 'includes/header.php';
?>

<section class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <h1>С возвращением</h1>
            <p>Войдите в аккаунт, чтобы продолжить работу</p>
        </div>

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

        <form action="/actions/login-action.php" method="POST" class="auth-form">
            <div class="form-group">
                <label for="email">E-mail</label>
                <input 
                    type="email" 
                    id="email"
                    name="email" 
                    placeholder="name@example.com" 
                    oninput="this.value = this.value.replace(/[^a-zA-Z0-9@._+-]/g, '')"
                    pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,10}" 
                    title="Используйте только английские буквы, цифры и символы @ . _ - +" 
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Пароль</label>
                <input 
                    type="password" 
                    id="password"
                    name="password" 
                    placeholder="Введите ваш пароль" 
                    oninput="this.value = this.value.replace(/[^a-zA-Z0-9!@#$%^&*()_+\-=\[\]{};':&quot;\\|,.<>\/?]/g, '')"
                    required
                >
            </div>

            <button type="submit" class="btn-submit">Войти в аккаунт</button>
        </form>

        <div class="auth-footer">
            Ещё нет аккаунта? <a href="/register.php">Зарегистрироваться</a>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
