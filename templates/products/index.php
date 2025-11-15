<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Категории</title>
    <link rel="stylesheet" href="templates/css/products.css">
</head>
<h1>Список всех товаров</h1>
<?php if(!isset($_SESSION['user_id'])):?>
    <a href="/login">Войти</a>
    <a href="/register">Регистрация</a>
<?php else: ?>
    <a href="/logout">Выйти</a>
<?php endif; ?>

<?php if (isset($_SESSION['user_id'])): ?>
<div class="corzina">
    <a href="cart/<?= $_COOKIE['cart_id'] ?>">Корзина</a>
</div>
<?php else: ?>
    <form action="/login" method="get">
        <input type="submit" value="Войти для заказа">
    </form>
<?php endif;?>
<div class="container">
    <?php foreach ($products as $product): ?>
        <div class="product-item">
            <?= $product['name'] ?>
            <p>Цена: <?= $product['price'] ?> руб.</p>
            <?= $product['category_id'] ?>
            <a href="/products/<?= $product['id'] ?>">Подробнее</a>
            <?php if (array_key_exists($product['id'], $cartItems)): ?>
                <form action="/cart/minus" method="post">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <input type="submit" value="-">
                </form>
                <span>Количество: <?= $cartItems[$product['id']] ?> шт.</span>
                <form action="/cart/add" method="post">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <input type="submit" value="+">
                </form>
            <?php else: ?>
                <form action="/cart/add" method="post">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <input type="submit" value="Добавить в корзину">
                </form>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
</body>
</html>