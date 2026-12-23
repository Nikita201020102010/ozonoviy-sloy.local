<?php
declare(strict_types=1);

require_once __DIR__ . '/../core.php';

use App\Repositories\UserRepository;

if (!isset($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId          = (int)$_SESSION['user_id'];
    $oldPassword     = $_POST['old_password'] ?? '';
    $newPassword     = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($oldPassword === '' || $newPassword === '' || $confirmPassword === '') {
        $_SESSION['error'] = 'Заполните все поля!';
        header('Location: /profile.php');
        exit();
    }

    if (strlen($newPassword) < 6) {
        $_SESSION['error'] = 'Новый пароль должен содержать минимум 6 символов!';
        header('Location: /profile.php');
        exit();
    }

    if ($newPassword !== $confirmPassword) {
        $_SESSION['error'] = 'Новые пароли не совпадают!';
        header('Location: /profile.php');
        exit();
    }

    if ($oldPassword === $newPassword) {
        $_SESSION['error'] = 'Новый пароль должен отличаться от старого!';
        header('Location: /profile.php');
        exit();
    }

    $userRepo = new UserRepository($pdo);
    $user = $userRepo->findById($userId);

    if (!$user || !$user->verifyPassword($oldPassword)) {
        $_SESSION['error'] = 'Неверный старый пароль!';
        header('Location: /profile.php');
        exit();
    }

    $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
    if ($userRepo->updatePassword($userId, $newHash)) {
        $_SESSION['success'] = 'Пароль успешно изменен!';
    } else {
        $_SESSION['error'] = 'Ошибка при обновлении пароля.';
    }

    header('Location: /profile.php');
    exit();
}
