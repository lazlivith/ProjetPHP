<h2 style="text-align:center; margin-bottom:2rem;">Historique des Transactions</h2>

<div class="card" style="margin-bottom: 2rem;">
    <form action="/history" method="get" class="filter-form">
        <div class="form-group">
            <label for="customer_name">Filtrer par nom de client :</label>
            <input type="text" name="customer_name" id="customer_name" value="<?= htmlspecialchars($searchTerm ?? '') ?>" placeholder="Entrez un nom...">
        </div>
        <button type="submit" class="btn">Rechercher</button>
        <?php if (!empty($searchTerm)): ?>
            <a href="/history" class="btn btn-secondary">Réinitialiser</a>
        <?php endif; ?>
    </form>
</div>

<?php if (empty($transactions)): ?>
    <div class="card" style="text-align:center;">
        <?= !empty($searchTerm) ? 'Aucune transaction trouvée pour "' . htmlspecialchars($searchTerm) . '".' : 'Aucune transaction n\'a été enregistrée pour le moment.' ?>
    </div>
<?php else: ?>
    <div class="grid">
    <?php foreach ($transactions as $transaction): ?>
        <div class="transaction-card modern">
            <div class="card transaction-modern-card">
                <div class="transaction-header">
                    <h3>Commande #<?= (int)$transaction['id'] ?></h3>
                    <span class="transaction-date"><?= htmlspecialchars($transaction['created_at']) ?></span>
                </div>
                <div class="totals">
                    <span class="client-name">👤 <?= htmlspecialchars($transaction['customer_name']) ?></span><br>
                    <span class="client-type">👤 <?= htmlspecialchars($transaction['client_type']) ?></span><br>
                    <span class="status status-<?= str_replace(' ', '-', $transaction['status']) ?>">Statut : <?= htmlspecialchars(ucfirst($transaction['status'])) ?></span><br>
                    <span class="total-ttc">💰 <strong><?= number_format($transaction['total_ttc'], 2, ',', ' ') ?> DH</strong></span>
                </div>
                <a href="/details?id=<?= $transaction['id'] ?>" class="btn btn-secondary" style="margin-top:1rem;">Voir Détails</a>
            </div>
        </div>
    <?php endforeach; ?>
    </div>
<?php endif; ?>
