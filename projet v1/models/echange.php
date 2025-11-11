<?php
class Echange {
    private $id;
    private $titre;
    private $categorie;
    private $imageUrl;
    private $description;
    private $etat;
    private $dateAjout;

    public function __construct($id, $titre, $categorie, $imageUrl, $description, $etat, $dateAjout) {
        $this->id = $id;
        $this->titre = $titre;
        $this->categorie = $categorie;
        $this->imageUrl = $imageUrl;
        $this->description = $description;
        $this->etat = $etat;
        $this->dateAjout = $dateAjout;
    }

    // Getters
    public function getId() { return $this->id; }
    public function getTitre() { return $this->titre; }
    public function getCategorie() { return $this->categorie; }
    public function getImageUrl() { return $this->imageUrl; }
    public function getDescription() { return $this->description; }
    public function getEtat() { return $this->etat; }
    public function getDateAjout() { return $this->dateAjout; }
}
?>
