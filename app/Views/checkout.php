<?php

 // @var array $cart Le panier de l'utilisateur.
 // @var string $csrf_token Le jeton CSRF.


// Calcul simple du total HT pour affichage, la logique métier reste dans le modèle.
$totalHT = 0;
foreach ($cart as $item) {
    if (is_array($item) && isset($item['price'], $item['qty'])) {
        $totalHT += $item['price'] * $item['qty'];
    }
}
?>

<div class="grid-container">
    <div class="card modern-cart">
        <h2 style="margin-bottom:1.2rem;">🛒 Votre Panier</h2>
        <form action="/cart" method="post">
            <input type="hidden" name="update_cart" value="1">
            <table class="cart-table modern">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Prix Unitaire</th>
                        <th>Quantité</th>
                        <th>Sous-total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart as $index => $item): ?>
                        <?php if (!is_array($item)) continue; ?>
                        <tr>
                            <td><?= htmlspecialchars($item['name']) ?></td>
                            <td><?= number_format($item['price'], 2, ',', ' ') ?> DH</td>
                            <td>
                                <input type="number" name="qty[<?= $index ?>]" value="<?= (int)$item['qty'] ?>" min="0" class="qty-input">
                            </td>
                            <td><?= number_format($item['price'] * $item['qty'], 2, ',', ' ') ?> DH</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="cart-actions modern">
                <div class="cart-buttons-group">
                    <button type="submit" class="btn btn-secondary">Mettre à jour</button>
                    <a href="/empty-cart" class="btn btn-danger" onclick="return confirm('Voulez-vous vraiment vider votre panier ?');">Vider le panier</a>
                </div>
                <p class="total-ht">Total HT : <strong><?= number_format($totalHT, 2, ',', ' ') ?> DH</strong></p>
            </div>
        </form>
    </div>

    <div class="card modern-cart-info">
        <h2 style="margin-bottom:1.2rem;">👤 Informations Client & Promotion</h2>
        <form action="/calculate" method="post" class="client-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">

            <div class="form-group">
                <label for="customer_name">Votre Nom :</label>
                <input type="text" name="customer_name" id="customer_name" required placeholder="Entrez votre nom complet">
            </div>

            <div class="form-group">
                <label for="delivery_address">Adresse de livraison :</label>
                <textarea name="delivery_address" id="delivery_address" rows="3" required placeholder="Votre adresse complète"></textarea>
            </div>

            <div class="form-group">
                <label for="phone_number">Numéro de téléphone :</label>
                <input type="tel" name="phone_number" id="phone_number" required placeholder="Votre numéro de téléphone">
            </div>

            <div class="form-group">
                <label for="typeClient">Vous êtes :</label>
                <select name="typeClient" id="typeClient">
                    <option value="standard">Client Standard</option>
                    <option value="loyal">Client Fidèle (10% de remise)</option>
                    <option value="student">Étudiant (20% de remise)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="promoCode">Code Promotionnel :</label>
                <input type="text" name="promoCode" id="promoCode" placeholder="ex: WELCOME10">
            </div>

            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="freeShipping">
                    Je souhaite la livraison gratuite (si aucun code ne l'offre déjà)
                </label>
            </div>

            <button type="submit" class="btn btn-success">Calculer la facture</button>
        </form>
    </div>
</div>