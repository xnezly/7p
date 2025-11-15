<style>
    .opachki{
        display: flex;
        justify-content: center;
    }
    img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 8px;
    }
    .product-card {
        border: 1px solid black;
        margin-top: 20px;
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        height: 100%;
        width: 500px;
        padding: 15px;
    }
</style>
<a href="/products">Назад</a>
<div class="opachki">
<div class="product-card">
    <h4><?= $product['name'] ?></h4>
    <p>Цена: <?= $product['price'] ?> руб/сутки</p>
</div>
</div>