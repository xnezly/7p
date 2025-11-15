<h1>Корзина</h1>
<a href="/products">Назад</a>

<?php if (empty($cartItems)): ?>
    <p>Корзина пуста</p>
<?php else: ?>
    <table>
        <thead>
        <tr>
            <th>Название</th>
            <th>Цена</th>
            <th>Количество</th>
            <th>Сумма</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($cartItems as $item): ?>
            <tr>
                <td><?= $item['product_name'] ?></td>
                <td><?= $item['product_price'] ?> руб.</td>
                <td><?= $item['count'] ?></td>
                <td><?= $item['product_price'] * $item['count'] ?> руб.</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
        <tr>
            <td><strong>Общая сумма:</strong></td>
            <td><?= $totalAmount ?> руб.</td>
        </tr>
        </tfoot>
    </table>

    <div style="margin-top: 20px;">
        <a href="/checkout">
            Оформить заказ
        </a>
    </div>
<?php endif; ?>