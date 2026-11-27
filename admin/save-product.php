<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add-product.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$price = floatval($_POST['price'] ?? 0);
$description = trim($_POST['description'] ?? '');
$category = trim($_POST['category'] ?? '');

// Проверка заполнения полей
if (empty($name) || $price <= 0 || empty($description)) {
    header('Location: add-product.php?error=' . urlencode('Заполните все поля корректно'));
    exit;
}

// Проверка загрузки файла
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    header('Location: add-product.php?error=' . urlencode('Ошибка при загрузке изображения'));
    exit;
}

// Проверка формата картинки
$allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
$fileType = mime_content_type($_FILES['image']['tmp_name']);

if (!in_array($fileType, $allowedTypes)) {
    header('Location: add-product.php?error=' . urlencode('Допускаются только JPG, PNG или WEBP'));
    exit;
}

// Генерация уникального имени файла и сохранение в assets/img/products/
$extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
$fileName = uniqid('prod_', true) . '.' . $extension;
$uploadDir = '../assets/img/products/';
$destination = $uploadDir . $fileName;

if (!move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
    header('Location: add-product.php?error=' . urlencode('Не удалось сохранить файл на сервере'));
    exit;
}

// Сохранение в БД (проверьте названия столбцов в вашей таблице products!)
$stmt = mysqli_prepare($conn, "INSERT INTO products (title, description, price, image, category) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssdss", $name, $description, $price, $fileName, $category);

if (mysqli_stmt_execute($stmt)) {
    header('Location: add-product.php?success=1');
    exit;
} else {
    if (file_exists($destination)) {
        unlink($destination);
    }
    header('Location: add-product.php?error=' . urlencode('Ошибка БД: ' . mysqli_error($conn)));
    exit;
}
