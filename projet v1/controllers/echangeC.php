<?php
require_once __DIR__ . '/../Bd.php';
require_once __DIR__ . '/../model/echange.php';

class echangeC {
    public function ajouterEchange(Echange $echange) {
        $sql = "INSERT INTO echange (titre, categorie, image_url, description, etat, date_ajout)
                VALUES (:titre, :categorie, :image_url, :description, :etat, :date_ajout)";
        $db = Bd::getConnexion();
        $query = $db->prepare($sql);
        $query->execute([
            'titre' => $echange->getTitre(),
            'categorie' => $echange->getCategorie(),
            'image_url' => $echange->getImageUrl(),
            'description' => $echange->getDescription(),
            'etat' => $echange->getEtat(),
            'date_ajout' => $echange->getDateAjout()
        ]);
    }

    public function afficherEchange() {
        $db = Bd::getConnexion();
        $query = $db->query("SELECT * FROM echange ORDER BY date_ajout DESC");
        return $query->fetchAll(PDO::FETCH_OBJ);
    }
}
?>
