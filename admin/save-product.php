<?php
session_start();

// Если пользователь не вошел или его роль не admin — отправляем на главную
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}
?>
