<?php
class AffichageModel {
    private $produitServiceUrl = "http://localhost/soa_ecommerce/services_mvc/produit/service.php";

    public function preparerListe($format) {
        $raw = file_get_contents("{$this->produitServiceUrl}?format=$format");
        $items = $this->parseList($raw, $format);
        $resultat = [];
        foreach ($items as $p) {
            $resultat[] = [
                "id" => $p['id'],
                "titre_affiche" => $p['nom'] . " (" . $p['prix'] . " DT)",
                "prix_dt" => $p['prix'] . " DT",
                "disponibilite" => ((int)$p['stock'] > 0) ? "En stock (" . $p['stock'] . ")" : "Rupture"
            ];
        }
        return $resultat;
    }

    public function preparerFiche($id, $format) {
        $raw = file_get_contents("{$this->produitServiceUrl}?id=$id&format=$format");
        $p = $this->parseSingle($raw, $format);
        return [
            "id" => $p['id'] ?? $id,
            "nom" => $p['nom'] ?? "Inconnu",
            "prix_ttc" => ($p['prix'] ?? 0) . " DT",
            "stock" => ($p['stock'] ?? 0) . " unités",
            "description" => $p['desc'] ?? ""
        ];
    }

    private function parseList($raw, $format) {
        if ($format === 'xml') {
            $xml = simplexml_load_string($raw);
            $list = [];
            foreach ($xml->produit as $p) {
                $list[] = [
                    "id" => (string)$p->id,
                    "nom" => (string)$p->nom,
                    "prix" => (string)$p->prix,
                    "stock" => (string)$p->stock
                ];
            }
            return $list;
        }
        return json_decode($raw, true) ?: [];
    }

    private function parseSingle($raw, $format) {
        if ($format === 'xml') {
            $xml = simplexml_load_string($raw);
            return [
                "id" => (string)$xml->id,
                "nom" => (string)$xml->nom,
                "prix" => (string)$xml->prix,
                "stock" => (string)$xml->stock,
                "desc" => (string)$xml->desc
            ];
        }
        return json_decode($raw, true) ?: [];
    }
}