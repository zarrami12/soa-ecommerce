<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>E-Commerce SOA (Client MVC + Services MVC)</title>
</head>
<body>
    <h2>Mini-Projet E-Commerce : Client MVC & Services MVC</h2>
    <p>
        Choisir le format d'échange SOA :
        <a href="index.php?format=json">[ JSON ]</a> |
        <a href="index.php?format=xml">[ XML ]</a>
        — Format actif : <b><?= strtoupper($format) ?></b>
    </p>
    <hr>

    <?php require __DIR__ . '/liste_produits.php'; ?>
    <?php require __DIR__ . '/fiche_produit.php'; ?>
    <?php require __DIR__ . '/resultat_commande.php'; ?>
</body>
</html>