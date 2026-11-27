<?php
session_start();

require_once '../includes/header.php';
?>

<main class="container" style="max-width: 600px; margin: 40px auto;">
    <h1>Добавить новый товар</h1>

    <?php if (isset($_GET['success'])): ?>
        <p style="color: green; font-weight: bold;">Товар успешно добавлен!</p>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <p style="color: red; font-weight: bold;"><?= htmlspecialchars($_GET['error']) ?></p>
    <?php endif; ?>

    <form action="save-product.php" method="POST" enctype="multipart/form-data">
        <div style="margin-bottom: 15px;">
            <label for="name">Название товара:</label><br>
            <input type="text" id="name" name="name" required style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="price">Цена (руб.):</label><br>
            <input type="number" id="price" name="price" step="0.01" min="0" required style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="description">Описание:</label><br>
            <textarea id="description" name="description" rows="4" required style="width: 100%; padding:x; 8p"></textarea>
        </div>

        <div style="margin-bottom: 15px;">
            <label for="image">Изображение товара:</label><br>
            <input type="file" id="image" name="image" accept="image/png, image/jpeg, image/jpg image/webp" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label for="image">Тип:</label><br>
            <textarea type="text" id="type" name="type" rows="1" required style="width: 100%; padding:x; 8p"></textarea>
        </div>

        <button type="submit" style="padding: 10px 20px; cursor: pointer;">Сохранить товар</button>
    </form>
</main>

<?php require_once '../includes/footer.php'; ?>
