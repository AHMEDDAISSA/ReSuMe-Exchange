<?php
class electronique {
    // 🔹 Attributs
    private $id_produit;
    private $nom;
    private $image_url;
    private $description;
    private $prix;
    private $etat;
    private $date_publication;

    // 🔹 Constructeur
    public function __construct($id_produit, $nom, $image_url, $description, $prix, $etat, $date_publication) {
        $this->id_produit = $id_produit;
        $this->nom = $nom;
        $this->image_url = $image_url;
        $this->description = $description;
        $this->prix = $prix;
        $this->etat = $etat; 
        $this->date_publication = $date_publication;
        
    }

    // 🔹 Getters
    public function getIdProduit() {
        return $this->id_produit;
    }

    public function getNom() {
        return $this->nom;
    }
    public function getImageUrl() {
        return $this->image_url;
    }

    public function getDescription() {
        return $this->description;
    }

    public function getPrix() {
        return $this->prix;
    }

    public function getEtat() {
        return $this->etat;
    }
    public function getDatePublication() {
        return $this->date_publication;
    }


    // 🔹 Setters
    public function setIdProduit($id_produit) {
        $this->id_produit = $id_produit;
    }

    public function setNom($nom) {
        $this->nom = $nom;
    }
    public function setImageUrl($image_url) {
        $this->image_url = $image_url;
    }
    public function setDescription($description) {
        $this->description = $description;
    }

    public function setPrix($prix) {
        $this->prix = $prix;
    }

    public function setEtat($etat) {
        $this->etat = $etat;
    }
    public function setDatePublication($date_publication) {
        $this->date_publication = $date_publication;
    }

}
?>
