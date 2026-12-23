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
            <h1>Создание аккаунта</h1>
            <p>Заполните данные для быстрого доступа к личному кабинету</p>
        </div>

        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <?= htmlspecialchars($_SESSION['error']) ?>
                <?php unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form action="/actions/register_action.php" method="POST" class="auth-form">
            <div class="form-group">
                <label for="last_name">Фамилия</label>
                <input 
                    type="text" 
                    id="last_name" 
                    name="last_name" 
                    placeholder="Иванов или Ivanov" 
                    oninput="this.value = this.value.replace(/[^а-яА-ЯёЁa-zA-Z-]/g, '')"
                    pattern="([а-яА-ЯёЁ-]{2,}|[a-zA-Z-]{2,})"
                    title="Используйте только русские или только английские буквы без пробелов"
                    required
                >
            </div>

            <div class="form-group">
                <label for="name">Имя</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    placeholder="Алексей или Alexey" 
                    oninput="this.value = this.value.replace(/[^а-яА-ЯёЁa-zA-Z-]/g, '')"
                    pattern="([а-яА-ЯёЁ-]{2,}|[a-zA-Z-]{2,})"
                    title="Используйте только русские или только английские буквы без пробелов"
                    required
                >
            </div>

            <div class="form-group">
                <label for="patronymic">Отчество <span class="input-hint">(при наличии)</span></label>
                <input 
                    type="text" 
                    id="patronymic" 
                    name="patronymic" 
                    placeholder="Сергеевич или Sergeevich"
                    oninput="this.value = this.value.replace(/[^а-яА-ЯёЁa-zA-Z-]/g, '')"
                    pattern="([а-яА-ЯёЁ-]{2,}|[a-zA-Z-]{2,})"
                    title="Используйте только русские или только английские буквы без пробелов"
                >
            </div>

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
                    placeholder="Минимум 6 символов и спецсимвол" 
                    minlength="6"
                    oninput="this.value = this.value.replace(/[^a-zA-Z0-9!@#$%^&*()_+\-=\[\]{};':&quot;\\|,.<>\/?]/g, '')"
                    pattern="(?=.*[^a-zA-Z0-9])[a-zA-Z0-9!@#$%^&*()_+\-=\[\]{};':&quot;\\|,.<>\/?]{6,}"
                    title="Минимум 6 символов: только английские буквы, цифры и обязательно хотя бы один спецсимвол (!@#$%^&* и др.)"
                    required
                >
                <span class="input-hint">Только латиница, цифры и минимум 1 спецсимвол (!@#$%)</span>
            </div>

            <button type="submit" class="btn-submit">Зарегистрироваться</button>
        </form>

        <div class="auth-footer">
            Уже есть аккаунт? <a href="/login.php">Войти</a>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
