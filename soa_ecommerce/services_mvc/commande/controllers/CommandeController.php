<?php
require_once __DIR__ . '/../models/CommandeModel.php';
require_once __DIR__ . '/../../views/format_view.php';

class CommandeController {
    public function handle() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $qte = isset($_GET['qte']) ? (int)$_GET['qte'] : 1;
        $format = $_GET['format'] ?? 'json';

        $model = new CommandeModel();
        $commande = $model->passerCommande($id, $qte, $format);
        renderFormat($commande, $format, 'commande', 'commande');
    }
}