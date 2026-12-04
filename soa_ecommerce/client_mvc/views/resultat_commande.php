<?php if ($commande): ?>
    <hr>
    <h3>3. Confirmation Commande (via Service Commande)</h3>
    <table border="1" cellpadding="6" style="background:#eef9ee;">
        <tr><th>N° Commande</th><th>Produit</th><th>Quantité</th><th>Total</th><th>Statut</th></tr>
        <tr>
            <td><?= htmlspecialchars($commande['id_commande']) ?></td>
            <td><?= htmlspecialchars($commande['produit']) ?></td>
            <td><?= htmlspecialchars($commande['quantite']) ?></td>
            <td><?= htmlspecialchars($commande['total_dt']) ?></td>
            <td><b><?= htmlspecialchars($commande['statut']) ?></b></td>
        </tr>
    </table>

    <p><b>Flux brut reçu du Service Commande (<?= strtoupper($format) ?>) :</b></p>
    <pre style="background:#eef9ee;padding:8px;border:1px solid #8c8;"><?= htmlspecialchars($rawCommande) ?></pre>
<?php endif; ?>