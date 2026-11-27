<?php
session_start();

if (isset($_GET['id'])) {
    $productId = (int)$_GET['id'];

    if ($productId > 0) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Увеличиваем количество товара в корзине
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]++;
        } else {
            $_SESSION['cart'][$productId] = 1;
        }
    }
}

// Возвращаем обратно в каталог
$redirect = $_SERVER['HTTP_REFERER'] ?? '/index.php';
header("Location: $redirect");
exit;
