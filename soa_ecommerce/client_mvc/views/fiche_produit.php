<?php if ($fiche): ?>
    <hr>
    <h3>2. Fiche Produit (via Service Affichage)</h3>
    <ul>
        <li><b>Nom :</b> <?= htmlspecialchars($fiche['nom']) ?></li>
        <li><b>Prix TTC :</b> <?= htmlspecialchars($fiche['prix_ttc']) ?></li>
        <li><b>Stock :</b> <?= htmlspecialchars($fiche['stock']) ?></li>
        <li><b>Description :</b> <?= htmlspecialchars($fiche['description']) ?></li>
    </ul>

    <p><b>Flux brut reçu du Service Affichage (<?= strtoupper($format) ?>) :</b></p>
    <pre style="background:#f4f4f4;padding:8px;border:1px solid #ccc;"><?= htmlspecialchars($rawFiche) ?></pre>
<?php endif; ?>