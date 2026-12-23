<?php
declare(strict_types=1);

require_once __DIR__ . '/../core.php';

use App\Models\User;
use App\Repositories\UserRepository;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /register.php');
    exit();
}

$name          = trim($_POST['name'] ?? '');
$lastName      = trim($_POST['last_name'] ?? '');
$patronymicRaw = trim($_POST['patronymic'] ?? '');
$patronymic    = $patronymicRaw !== '' ? $patronymicRaw : null;
$email         = trim($_POST['email'] ?? '');
$password      = $_POST['password'] ?? '';

$isAllRu = preg_match('/^[а-яА-ЯёЁ]{2,}$/u', $lastName)
    && preg_match('/^[а-яА-ЯёЁ]{2,}$/u', $name)
    && ($patronymic === null || preg_match('/^[а-яА-ЯёЁ]{2,}$/u', $patronymic));

$isAllEn = preg_match('/^[a-zA-Z]{2,}$/', $lastName)
    && preg_match('/^[a-zA-Z]{2,}$/', $name)
    && ($patronymic === null || preg_match('/^[a-zA-Z]{2,}$/', $patronymic));

if (!$isAllRu && !$isAllEn) {
    $_SESSION['error'] = 'Имя, фамилия и отчество должны быть написаны на одном языке (только на русском или только на английском) и без пробелов!';
    header('Location: /register.php');
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,10}$/', $email)) {
    $_SESSION['error'] = 'Email должен содержать только английские буквы и корректный домен!';
    header('Location: /register.php');
    exit();
}

if (!preg_match('/^(?=.*[^a-zA-Z0-9])[a-zA-Z0-9!@#$%^&*()_+\-=\[\]{};\':"\\\\|,.<>\/?]{6,}$/', $password)) {
    $_SESSION['error'] = 'Пароль должен быть от 6 символов, только на английском и содержать хотя бы один спецсимвол!';
    header('Location: /register.php');
    exit();
}

$userRepo = new UserRepository($pdo);

if ($userRepo->findByEmail($email)) {
    $_SESSION['error'] = 'Этот Email уже занят!';
    header('Location: /register.php');
    exit();
}

$user = new User(
    id: null,
    name: $name,
    lastName: $lastName,
    patronymic: $patronymic,
    email: $email,
    password: password_hash($password, PASSWORD_DEFAULT),
    role: 'user'
);

$newUserId = $userRepo->create($user);

if ($newUserId > 0) {
    $_SESSION['user_id']   = $newUserId;
    $_SESSION['user_name'] = $user->getName();
    $_SESSION['user_role'] = $user->getRole();
    header('Location: /profile.php');
    exit();
}

$_SESSION['error'] = 'Ошибка при регистрации.';
header('Location: /register.php');
exit();
