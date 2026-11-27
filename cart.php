<?php
session_start();
require 'config/db.php';

// Удаление одного товара или очистка всей корзины по GET-параметру
if (isset($_GET['remove'])) {
    $remove_id = (int)$_GET['remove'];
    unset($_SESSION['cart'][$remove_id]);
    header('Location: cart.php');
    exit;
}

if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    header('Location: cart.php');
    exit;
}

require 'includes/header.php';

$cart = $_SESSION['cart'] ?? [];
$products = [];
$total_price = 0;

if (!empty($cart)) {
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($ids)");

    while ($row = mysqli_fetch_assoc($result)) {
        $row['quantity'] = $cart[$row['id']];
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $total_price += $row['subtotal'];
        $products[] = $row;
    }
}
?>

<div class="container">
    <h1>Корзина</h1>

    <?php if (empty($products)): ?>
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
                <?php foreach ($products as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['name'] ?? $item['title']) ?></td>
                        <td><?= $item['price'] ?> ₽</td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= $item['subtotal'] ?> ₽</td>
                        <td><a href="cart.php?remove=<?= $item['id'] ?>">Удалить</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h3>Итого к оплате: <?= $total_price ?> ₽</h3>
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

<?php require 'includes/footer.php'; ?>
