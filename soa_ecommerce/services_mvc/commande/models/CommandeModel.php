<?php
require_once __DIR__ . '/../../config/db.php';

class CommandeModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function passerCommande($idProduit, $qte, $format = 'json') {
        $idProduit = (int)$idProduit;
        $qte = max(1, (int)$qte);

        try {
            $this->db->beginTransaction();

            // 1. Récupérer le produit depuis MySQL
            $stmt = $this->db->prepare("SELECT id, nom, prix, stock FROM produits WHERE id = :id FOR UPDATE");
            $stmt->execute(['id' => $idProduit]);
            $prod = $stmt->fetch();

            if (!$prod) {
                $this->db->rollBack();
                return [
                    "erreur" => "Produit introuvable (ID: $idProduit)",
                    "statut" => "Échouée"
                ];
            }

            if ((int)$prod['stock'] < $qte) {
                $this->db->rollBack();
                return [
                    "erreur" => "Stock insuffisant (Disponible: {$prod['stock']})",
                    "statut" => "Échouée"
                ];
            }

            $reference = "CMD-" . rand(1000, 9999);
            $total = (float)$prod['prix'] * $qte;
            $statut = "Confirmée";

            // 2. Insérer la commande dans la table `commandes`
            $insert = $this->db->prepare("
                INSERT INTO commandes (reference, produit_id, quantite, total, statut)
                VALUES (:reference, :produit_id, :quantite, :total, :statut)
            ");
            $insert->execute([
                'reference'  => $reference,
                'produit_id' => $prod['id'],
                'quantite'   => $qte,
                'total'      => $total,
                'statut'     => $statut
            ]);

            // 3. Mettre à jour le stock du produit
            $updateStock = $this->db->prepare("
                UPDATE produits SET stock = stock - :qte WHERE id = :id
            ");
            $updateStock->execute([
                'qte' => $qte,
                'id'  => $prod['id']
            ]);

            $this->db->commit();

            return [
                "id_commande" => $reference,
                "produit"     => $prod['nom'],
                "quantite"    => $qte,
                "total_dt"    => number_format($total, 2, '.', '') . " DT",
                "statut"      => $statut
            ];
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return [
                "erreur" => "Erreur base de données : " . $e->getMessage(),
                "statut" => "Erreur"
            ];
        }
    }
}