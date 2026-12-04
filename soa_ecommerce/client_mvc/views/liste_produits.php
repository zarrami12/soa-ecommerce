<h3>1. Liste des Produits (via Service Affichage)</h3>
<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Produit</th>
        <th>Prix</th>
        <th>Disponibilité</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($produits as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['id']) ?></td>
            <td><?= htmlspecialchars($p['titre_affiche']) ?></td>
            <td><?= htmlspecialchars($p['prix_dt']) ?></td>
            <td><?= htmlspecialchars($p['disponibilite']) ?></td>
            <td>
                <a href="index.php?fiche=<?= $p['id'] ?>&format=<?= $format ?>">Voir Fiche</a> |
                <a href="index.php?commander=<?= $p['id'] ?>&format=<?= $format ?>">Commander</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<p><b>Flux brut reçu du Service Affichage (<?= strtoupper($format) ?>) :</b></p>
<pre style="background:#f4f4f4;padding:8px;border:1px solid #ccc;"><?= htmlspecialchars($rawListe) ?></pre>