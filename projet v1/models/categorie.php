<?php
class Categorie {
    // 🔹 Attributs
    private $id_categorie;
    private $nom;
    private $description;

    // 🔹 Constructeur
    public function __construct($id_categorie, $nom, $description) {
        $this->id_categorie = $id_categorie;
        $this->nom = $nom;
        $this->description = $description;
    }

    // 🔹 Getters
    public function getIdCategorie() {
        return $this->id_categorie;
    }

    public function getNom() {
        return $this->nom;
    }

    public function getDescription() {
        return $this->description;
    }

    // 🔹 Setters
    public function setIdCategorie($id_categorie) {
        $this->id_categorie = $id_categorie;
    }

    public function setNom($nom) {
        $this->nom = $nom;
    }

    public function setDescription($description) {
        $this->description = $description;
    }
}
?>
<?php
class Produit {
    // 🔹 Attributs
    private $id_produit;
    private $nom;
    private $description;
    private $prix;
    private $etat;
    private $image_url;
    private $date_publication;
    private $disponible;
    private $id_categorie;
    private $id_utilisateur;

    // 🔹 Constructeur
    public function __construct($id_produit, $nom, $description, $prix, $etat, $image_url, $date_publication, $disponible, $id_categorie, $id_utilisateur) {
        $this->id_produit = $id_produit;
        $this->nom = $nom;
        $this->description = $description;
        $this->prix = $prix;
        $this->etat = $etat;
        $this->image_url = $image_url;
        $this->date_publication = $date_publication;
        $this->disponible = $disponible;
        $this->id_categorie = $id_categorie;
        $this->id_utilisateur = $id_utilisateur;
    }

    // 🔹 Getters
    public function getIdProduit() {
        return $this->id_produit;
    }

    public function getNom() {
        return $this->nom;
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

    public function getImageUrl() {
        return $this->image_url;
    }

    public function getDatePublication() {
        return $this->date_publication;
    }

    public function getDisponible() {
        return $this->disponible;
    }

    public function getIdCategorie() {
        return $this->id_categorie;
    }

    public function getIdUtilisateur() {
        return $this->id_utilisateur;
    }

    // 🔹 Setters
    public function setIdProduit($id_produit) {
        $this->id_produit = $id_produit;
    }

    public function setNom($nom) {
        $this->nom = $nom;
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

    public function setImageUrl($image_url) {
        $this->image_url = $image_url;
    }

    public function setDatePublication($date_publication) {
        $this->date_publication = $date_publication;
    }

    public function setDisponible($disponible) {
        $this->disponible = $disponible;
    }

    public function setIdCategorie($id_categorie) {
        $this->id_categorie = $id_categorie;
    }

    public function setIdUtilisateur($id_utilisateur) {
        $this->id_utilisateur = $id_utilisateur;
    }
}
?>
