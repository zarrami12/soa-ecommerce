<?php
class ClientDataModel {
    private $baseServices = "http://localhost/soa_ecommerce/services_mvc";

    public function getListeAffichage($format) {
        $url = "{$this->baseServices}/affichage/service.php?action=liste&format=$format";
        $raw = file_get_contents($url);
        $items = [];

        if ($format === 'xml') {
            $xml = simplexml_load_string($raw);
            foreach ($xml->article as $a) {
                $items[] = [
                    "id" => (string)$a->id,
                    "titre_affiche" => (string)$a->titre_affiche,
                    "prix_dt" => (string)$a->prix_dt,
                    "disponibilite" => (string)$a->disponibilite
                ];
            }
        } else {
            $items = json_decode($raw, true) ?: [];
        }
        return ["items" => $items, "raw" => $raw];
    }

    public function getFicheAffichage($id, $format) {
        $url = "{$this->baseServices}/affichage/service.php?action=fiche&id=$id&format=$format";
        $raw = file_get_contents($url);

        if ($format === 'xml') {
            $xml = simplexml_load_string($raw);
            $fiche = [
                "id" => (string)$xml->id,
                "nom" => (string)$xml->nom,
                "prix_ttc" => (string)$xml->prix_ttc,
                "stock" => (string)$xml->stock,
                "description" => (string)$xml->description
            ];
        } else {
            $fiche = json_decode($raw, true) ?: [];
        }
        return ["fiche" => $fiche, "raw" => $raw];
    }

    public function envoyerCommande($id, $qte, $format) {
        $url = "{$this->baseServices}/commande/service.php?id=$id&qte=$qte&format=$format";
        $raw = file_get_contents($url);

        if ($format === 'xml') {
            $xml = simplexml_load_string($raw);
            $cmd = [
                "id_commande" => (string)$xml->id_commande,
                "produit" => (string)$xml->produit,
                "quantite" => (string)$xml->quantite,
                "total_dt" => (string)$xml->total_dt,
                "statut" => (string)$xml->statut
            ];
        } else {
            $cmd = json_decode($raw, true) ?: [];
        }
        return ["commande" => $cmd, "raw" => $raw];
    }
}