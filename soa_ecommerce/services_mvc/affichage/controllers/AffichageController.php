<?php
require_once __DIR__ . '/../models/AffichageModel.php';
require_once __DIR__ . '/../../views/format_view.php';

class AffichageController {
    public function handle() {
        $model = new AffichageModel();
        $format = $_GET['format'] ?? 'json';
        $action = $_GET['action'] ?? 'liste';

        if ($action === 'fiche' && isset($_GET['id'])) {
            $data = $model->preparerFiche((int)$_GET['id'], $format);
            renderFormat($data, $format, 'fiche_produit', 'fiche');
        } else {
            $data = $model->preparerListe($format);
            renderFormat($data, $format, 'catalogue', 'article');
        }
    }
}