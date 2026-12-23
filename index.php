<?php
declare(strict_types=1);

require_once __DIR__ . '/core.php';
require_once __DIR__ . '/includes/header.php';

use App\Repositories\ProductRepository;

$productRepo = new ProductRepository($pdo);
$products = $productRepo->findAll();
?>

<h1>Каталог товаров</h1>

<div class="products-grid">
    <?php foreach ($products as $product): ?>
        <div class="product-card">
            <img src="<?= htmlspecialchars($product->getImageUrl()) ?>" alt="<?= htmlspecialchars($product->getTitle()) ?>">
            <h3><?= htmlspecialchars($product->getTitle()) ?></h3>
            <p><?= htmlspecialchars($product->getDescription()) ?></p>
            <div class="product-price"><?= number_format($product->getPrice(), 0, '.', ' ') ?> ₽</div>
            <a href="/actions/add_to_cart.php?id=<?= $product->getId() ?>" class="btn">В корзину</a>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
