<div class="card confirm-card modern-confirm">
    <h2 style="margin-bottom:1.2rem;">3. Aperçu de la Facture</h2>

    <?php if (!empty($promo_message)): ?>
        <?php
            $message_class = (strpos($promo_message, 'invalide') !== false || strpos($promo_message, 'réservé') !== false) ? 'error' : 'success';
        ?>
        <div class="message <?= $message_class ?>">
            <?= htmlspecialchars($promo_message) ?>
        </div>
    <?php endif; ?>

    <ul class="invoice-details modern">
        <li>
            <span>Total HT</span>
            <span><?= number_format($invoice['totalHT'], 2, ',', ' ') ?> DH</span>
        </li>
        <li>
            <span>Remise (Profil & Panier &gt; 1000 DH)</span>
            <span class="text-red">- <?= number_format($invoice['discountAmount'], 2, ',', ' ') ?> DH</span>
        </li>
        <li>
            <span>Réduction Promotionnelle</span>
            <span class="text-red">- <?= number_format($invoice['promoAmount'], 2, ',', ' ') ?> DH</span>
        </li>
        <li>
            <span>Frais de livraison</span>
            <span><?= number_format($invoice['shipping'], 2, ',', ' ') ?> DH</span>
        </li>
        <li>
            <span>TVA (20%)</span>
            <span><?= number_format($invoice['tva'], 2, ',', ' ') ?> DH</span>
        </li>
        <li class="total-ttc">
            <span>TOTAL TTC</span>
            <strong><?= number_format($invoice['totalTTC'], 2, ',', ' ') ?> DH</strong>
        </li>
    </ul>

    <div class="confirm-actions modern">
        <form action="/confirm" method="post" style="display: inline;">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
            <button type="submit" class="btn btn-success">Confirmer la commande</button>
        </form>
        <a href="/reset" class="btn btn-secondary">Annuler & Recommencer</a>
    </div>
</div>