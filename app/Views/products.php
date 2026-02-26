<?php if (isset($flash_message) && $flash_message): ?>
    <div class="message <?= $flash_message['type'] === 'error' ? 'error' : 'success' ?>">
        <?= htmlspecialchars($flash_message['message']) ?>
    </div>
<?php endif; ?>

<h2 style="text-align:center; margin-bottom:2rem;">Nos produits</h2>
<div class="grid">
<?php foreach ($products as $product): ?>
    <div class="product-card">
        <div class="product-img-container">
            <img src="/<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
        </div>
        <div class="product-info">
            <h3><?= htmlspecialchars($product['name']) ?></h3>
            <p class="product-price"><?= number_format($product['price'],2) ?> €</p>
            <form method="post" action="/add-to-cart" class="add-cart-form">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <input type="number" name="quantity" value="1" min="1" max="<?= $product['stock'] ?>" class="qty-input">
                <button type="submit" class="btn btn-success">Ajouter au panier</button>
            </form>
        </div>
    </div>
<?php endforeach; ?>
</div>