<?php
require_once __DIR__ . '/../models/ClientDataModel.php';

class StoreController {
    public function run() {
        $model = new ClientDataModel();
        $format = $_GET['format'] ?? 'json';

        // 1. Toujours charger la liste via Service Affichage
        $listeData = $model->getListeAffichage($format);
        $produits = $listeData['items'];
        $rawListe = $listeData['raw'];

        // 2. Fiche produit si demandée
        $fiche = null;
        $rawFiche = null;
        if (isset($_GET['fiche'])) {
            $ficheData = $model->getFicheAffichage((int)$_GET['fiche'], $format);
            $fiche = $ficheData['fiche'];
            $rawFiche = $ficheData['raw'];
        }

        // 3. Commande si demandée
        $commande = null;
        $rawCommande = null;
        if (isset($_GET['commander'])) {
            $cmdData = $model->envoyerCommande((int)$_GET['commander'], 1, $format);
            $commande = $cmdData['commande'];
            $rawCommande = $cmdData['raw'];
        }

        // Charger la vue principale
        require __DIR__ . '/../views/layout.php';
    }
}