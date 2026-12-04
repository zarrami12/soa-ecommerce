<?php
require_once __DIR__ . '/../../config/db.php';

class ProduitModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT id, nom, prix, stock, description AS `desc` FROM produits");
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT id, nom, prix, stock, description AS `desc` FROM produits WHERE id = :id");
        $stmt->execute(['id' => (int)$id]);
        $row = $stmt->fetch();
        return $row ?: ["erreur" => "Produit introuvable"];
    }
}