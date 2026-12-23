<?php
declare(strict_types=1);

require_once __DIR__ . '/../core.php';

use App\Repositories\UserRepository;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $userRepo = new UserRepository($pdo);
    $user = $userRepo->findByEmail($email);

    if ($user && $user->verifyPassword($password)) {
        $_SESSION['user_id']   = $user->getId();
        $_SESSION['user_name'] = $user->getName();
        $_SESSION['user_role'] = $user->getRole();

        header('Location: /index.php');
        exit();
    }

    die("Неверный логин или пароль! <a href='/login.php'>Попробовать снова</a>");
}