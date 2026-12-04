<?php
require_once __DIR__ . '/../models/ProduitModel.php';
require_once __DIR__ . '/../../views/format_view.php';

class ProduitController {
    public function handle() {
        $model = new ProduitModel();
        $format = $_GET['format'] ?? 'json';
        $data = isset($_GET['id']) ? $model->getById($_GET['id']) : $model->getAll();
        renderFormat($data, $format, 'produits', 'produit');
    }
}