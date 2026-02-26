<div class="card modern-details">
    <h2 style="margin-bottom:0.7rem;">📝 Détails Commande #<?= $transaction['id'] ?></h2>
    <div class="details-header">
        <span class="details-client">👤 <?= htmlspecialchars($transaction['customer_name']) ?></span>
        <span class="details-date">📅 <?= $transaction['created_at'] ?></span>
        <span class="details-client">👤 <?= htmlspecialchars($transaction['client_type']) ?></span>
        <span class="details-status status-<?= str_replace(' ', '-', $transaction['status']) ?>">Statut : <?= htmlspecialchars(ucfirst($transaction['status'])) ?></span>
    </div>

    <div class="customer-info">
        <h4 style="margin-top:1rem; margin-bottom:0.5rem;">Informations de livraison</h4>
        <p><strong>Adresse :</strong><br><?= nl2br(htmlspecialchars($transaction['delivery_address'])) ?></p>
        <p><strong>Téléphone :</strong> <?= htmlspecialchars($transaction['phone_number']) ?></p>
    </div>

    <h3 style="margin-top:1.5rem;">Articles</h3>
    <table class="details-table">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Prix Unitaire</th>
                <th>Qté</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($transaction['items'] as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= number_format($item['price'], 2) ?> DH</td>
                <td><?= $item['qty'] ?></td>
                <td><?= number_format($item['price'] * $item['qty'], 2) ?> DH</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h3 style="margin-top:1.5rem;">Résumé Financier</h3>
    <ul class="financial-summary modern">
        <li>Total HT : <span><?= number_format($transaction['total_ht'], 2) ?> DH</span></li>
        <li>Remise totale : <span class="text-red">-<?= number_format($transaction['discount_amount'], 2) ?> DH</span></li>
        <li>Livraison : <span><?= number_format($transaction['shipping_cost'], 2) ?> DH</span></li>
        <li class="total-row"><strong>Total TTC :</strong> <span><strong><?= number_format($transaction['total_ttc'], 2) ?> DH</strong></span></li>
    </ul>

    <div class="actions details-actions">
        <a href="/history" class="btn btn-secondary">Retour à l'historique</a>
    </div>
</div>