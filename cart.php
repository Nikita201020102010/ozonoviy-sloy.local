<?php
declare(strict_types=1);

require_once __DIR__ . '/core.php';

use App\Repositories\ProductRepository;

if (isset($_GET['remove'])) {
    $removeId = (int)$_GET['remove'];
    unset($_SESSION['cart'][$removeId]);
    header('Location: cart.php');
    exit();
}

if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    header('Location: cart.php');
    exit();
}

require_once __DIR__ . '/includes/header.php';

$cart = $_SESSION['cart'] ?? [];
$cartItems = [];
$totalPrice = 0.0;

if (!empty($cart)) {
    $productRepo = new ProductRepository($pdo);
    $products = $productRepo->findByIds(array_keys($cart));

    foreach ($products as $product) {
        $qty = (int)$cart[$product->getId()];
        $subtotal = $product->getPrice() * $qty;
        $totalPrice += $subtotal;

        $cartItems[] = [
            'product'  => $product,
            'quantity' => $qty,
            'subtotal' => $subtotal,
        ];
    }
}
?>

<div class="container">
    <h1>Корзина</h1>

    <?php if (empty($cartItems)): ?>
        <p>Ваша корзина пуста. <a href="index.php">Вернуться в каталог</a></p>
    <?php else: ?>
        <table border="1" cellpadding="10" cellspacing="10" width="100%">
            <thead>
                <tr>
                    <th>Название</th>
                    <th>Цена</th>
                    <th>Количество</th>
                    <th>Сумма</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cartItems as $item): ?>
                    <?php $product = $item['product']; ?>
                    <tr>
                        <td><?= htmlspecialchars($product->getTitle()) ?></td>
                        <td><?= $product->getPrice() ?> ₽</td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= $item['subtotal'] ?> ₽</td>
                        <td><a href="cart.php?remove=<?= $product->getId() ?>">Удалить</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h3>Итого к оплате: <?= $totalPrice ?> ₽</h3>
        <p><a href="cart.php?clear=1">Очистить корзину</a></p>

        <hr>

        <h2>Оформление заказа</h2>
        <form action="actions/create-order.php" method="POST">
            <input type="text" name="customer_name" placeholder="Ваше имя" value="<?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>" required><br><br>
            <input type="text" name="phone" placeholder="Телефон" required><br><br>
            <textarea name="address" placeholder="Адрес доставки" required></textarea><br><br>
            <button type="submit" class="btn">Подтвердить заказ</button>
        </form>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>