<?php
declare(strict_types=1);

require_once __DIR__ . '/../core.php';

use App\Models\Product;
use App\Repositories\ProductRepository;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add-product.php');
    exit();
}

$title       = trim($_POST['name'] ?? '');
$price       = (float)($_POST['price'] ?? 0);
$description = trim($_POST['description'] ?? '');
$category    = trim($_POST['category'] ?? '');

if ($title === '' || $price <= 0 || $description === '') {
    header('Location: add-product.php?error=' . urlencode('Заполните все поля корректно'));
    exit();
}

if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    header('Location: add-product.php?error=' . urlencode('Ошибка при загрузке изображения'));
    exit();
}

$allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
$fileType     = mime_content_type($_FILES['image']['tmp_name']);

if (!in_array($fileType, $allowedTypes, true)) {
    header('Location: add-product.php?error=' . urlencode('Допускаются только JPG, PNG или WEBP'));
    exit();
}

$extension   = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
$fileName    = uniqid('prod_', true) . '.' . $extension;
$uploadDir   = __DIR__ . '/../assets/img/products/';
$destination = $uploadDir . $fileName;

if (!move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
    header('Location: add-product.php?error=' . urlencode('Не удалось сохранить файл на сервере'));
    exit();
}

try {
    $productRepo = new ProductRepository($pdo);
    $product = new Product(null, $title, $description, $price, $fileName, $category);
    $productRepo->create($product);

    header('Location: add-product.php?success=1');
    exit();
} catch (Throwable $e) {
    if (file_exists($destination)) {
        unlink($destination);
    }
    header('Location: add-product.php?error=' . urlencode('Ошибка БД: ' . $e->getMessage()));
    exit();
}
