<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Discount Engine</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <?php
        $cartItemCount = 0;
        if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
            $cartItemCount = array_sum(array_column($_SESSION['cart'], 'qty'));
        }
    ?>
    <header>
        <div class="header-content">
            <h1>SMART DISCOUNT ENGINE+</h1>
            <nav>
                <a href="/cart">Panier <?php if ($cartItemCount > 0): ?><span class="cart-badge"><?= $cartItemCount ?></span><?php endif; ?></a>
                <a href="/">Produits</a>
                <a href="/history">Historique</a>
                <a href="/reset" class="btn-danger">Reset</a>
            </nav>
        </div>
    </header>
    <main>
        <?= $content ?? '' ?>
    </main>
    <footer>
        <div class="footer-content">
            <p>&copy; <?= date('Y') ?> Smart Discount Engine+. Tous droits réservés.</p>
            <nav class="footer-nav">
                <a href="/">Produits</a>
                <a href="/history">Historique</a>
                <a href="/cart">Panier<?php if ($cartItemCount > 0): ?><span class="cart-badge"><?= $cartItemCount ?></span><?php endif; ?></a>
            </nav>
        </div>
    </footer>
</body>
</html>