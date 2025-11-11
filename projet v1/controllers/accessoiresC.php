<?php
require_once __DIR__ . '/../bd.php';
require_once __DIR__ . '/../models/accessoires.php';

class accessoiresC {

    // 🔹 Ajouter un accessoire
    public function ajouterAccessoire($accessoire) {
        $sql = "INSERT INTO accessoires (nom, image_url, description, prix, etat, date_publication)
                VALUES (:nom, :image_url, :description, :prix, :etat, :date_publication)";
        try {
            $db = Bd::getConnexion();
            $req = $db->prepare($sql);
            $req->bindValue(':nom', $accessoire->getNom());
            $req->bindValue(':image_url', $accessoire->getImageUrl());
            $req->bindValue(':description', $accessoire->getDescription());
            $req->bindValue(':prix', $accessoire->getPrix());
            $req->bindValue(':etat', $accessoire->getEtat());
            $req->bindValue(':date_publication', $accessoire->getDatePublication());
            $req->execute();
            return true;
        } catch (Exception $e) {
            throw new Exception('Erreur lors de l\'ajout : ' . $e->getMessage());
        }
    }

    // 🔹 Afficher tous les accessoires
    public function afficherAccessoire() {
        $sql = "SELECT * FROM accessoires";
        try {
            $db = Bd::getConnexion();
            $liste = $db->query($sql);
            $accessoires = [];
            
            foreach ($liste as $row) {
                // Déterminer automatiquement les noms de colonnes
                $id = $this->findColumn($row, ['id', 'id_produit', 'ID', 'produit_id']);
                $nom = $this->findColumn($row, ['nom', 'name', 'product_name']);
                $image_url = $this->findColumn($row, ['image_url', 'image', 'img', 'photo']);
                $description = $this->findColumn($row, ['description', 'desc', 'detail']);
                $prix = $this->findColumn($row, ['prix', 'price', 'cost']);
                $etat = $this->findColumn($row, ['etat', 'état', 'state', 'condition']);
                $date_publication = $this->findColumn($row, ['date_publication', 'date', 'created_at', 'publication_date']);
                
                $accessoires[] = new accessoires(
                    $id ?? 0,
                    $nom ?? '',
                    $image_url ?? '',
                    $description ?? '',
                    $prix ?? 0,
                    $etat ?? 'Inconnu',
                    $date_publication ?? date('Y-m-d H:i:s')
                );
            }
            return $accessoires;
        } catch (Exception $e) {
            throw new Exception('Erreur lors de l\'affichage : ' . $e->getMessage());
        }
    }

    // 🔹 RECHERCHE SIMPLE - CORRIGÉE
    public function rechercherAccessoires($searchTerm) {
        $sql = "SELECT * FROM accessoires 
                WHERE nom LIKE :search1 
                   OR description LIKE :search2 
                   OR etat LIKE :search3";
        try {
            $db = Bd::getConnexion();
            $req = $db->prepare($sql);
            $searchPattern = '%' . $searchTerm . '%';
            
            // Binder chaque paramètre séparément
            $req->bindValue(':search1', $searchPattern);
            $req->bindValue(':search2', $searchPattern);
            $req->bindValue(':search3', $searchPattern);
            
            $req->execute();
            
            $accessoires = [];
            $results = $req->fetchAll();
            
            foreach ($results as $row) {
                // Déterminer automatiquement les noms de colonnes
                $id = $this->findColumn($row, ['id', 'id_produit', 'ID', 'produit_id']);
                $nom = $this->findColumn($row, ['nom', 'name', 'product_name']);
                $image_url = $this->findColumn($row, ['image_url', 'image', 'img', 'photo']);
                $description = $this->findColumn($row, ['description', 'desc', 'detail']);
                $prix = $this->findColumn($row, ['prix', 'price', 'cost']);
                $etat = $this->findColumn($row, ['etat', 'état', 'state', 'condition']);
                $date_publication = $this->findColumn($row, ['date_publication', 'date', 'created_at', 'publication_date']);
                
                $accessoires[] = new accessoires(
                    $id ?? 0,
                    $nom ?? '',
                    $image_url ?? '',
                    $description ?? '',
                    $prix ?? 0,
                    $etat ?? 'Inconnu',
                    $date_publication ?? date('Y-m-d H:i:s')
                );
            }
            return $accessoires;
        } catch (Exception $e) {
            throw new Exception('Erreur lors de la recherche : ' . $e->getMessage());
        }
    }

    public function supprimerAccessoire($id_accessoire) {
        try {
            $db = Bd::getConnexion();
            
            // Commencer une transaction
            $db->beginTransaction();
            
            // 1. Vérifier l'existence
            $sql_check = "SELECT id FROM accessoires WHERE id = :id";
            $req_check = $db->prepare($sql_check);
            $req_check->bindValue(':id', $id_accessoire, PDO::PARAM_INT);
            $req_check->execute();
            
            if ($req_check->rowCount() === 0) {
                $db->rollBack();
                return false;
            }
            
            // 2. Supprimer
            $sql_delete = "DELETE FROM accessoires WHERE id = :id";
            $req_delete = $db->prepare($sql_delete);
            $req_delete->bindValue(':id', $id_accessoire, PDO::PARAM_INT);
            $req_delete->execute();
            
            // 3. Valider la transaction
            $db->commit();
            
            return $req_delete->rowCount() > 0;
            
        } catch (Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            error_log("Erreur suppression: " . $e->getMessage());
            return false;
        }
    }

    // 🔹 Modifier un accessoire
    public function modifierAccessoire($accessoire) {
        $sql = "UPDATE accessoires 
                SET nom = :nom, image_url = :image_url, description = :description, 
                    prix = :prix, etat = :etat, date_publication = :date_publication
                WHERE id = :id";
        try {
            $db = Bd::getConnexion();
            $req = $db->prepare($sql);
            $req->bindValue(':id', $accessoire->getIdProduit());
            $req->bindValue(':nom', $accessoire->getNom());
            $req->bindValue(':image_url', $accessoire->getImageUrl());
            $req->bindValue(':description', $accessoire->getDescription());
            $req->bindValue(':prix', $accessoire->getPrix());
            $req->bindValue(':etat', $accessoire->getEtat());
            $req->bindValue(':date_publication', $accessoire->getDatePublication());
            $req->execute();
            return true;
        } catch (Exception $e) {
            throw new Exception('Erreur lors de la modification : ' . $e->getMessage());
        }
    }

    // 🔹 Récupérer les accessoires par catégorie
    public function getProduitsByCategorie($categorie) {
        $sql = "SELECT p.* 
                FROM produit p
                JOIN categorie c ON p.id_categorie = c.id_categorie
                WHERE LOWER(c.nom) = :categorie";
        try {
            $db = Bd::getConnexion();
            $req = $db->prepare($sql);
            $req->bindValue(':categorie', strtolower($categorie));
            $req->execute();
            return $req->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw new Exception('Erreur lors de la récupération par catégorie : ' . $e->getMessage());
        }
    }

    // 🔹 Récupérer un accessoire par ID
    public function getAccessoireById($id) {
        $sql = "SELECT * FROM accessoires WHERE id = :id";
        try {
            $db = Bd::getConnexion();
            $req = $db->prepare($sql);
            $req->bindValue(':id', $id);
            $req->execute();
            $row = $req->fetch();
            
            if ($row) {
                // Déterminer automatiquement les noms de colonnes
                $id = $this->findColumn($row, ['id', 'id_produit', 'ID', 'produit_id']);
                $nom = $this->findColumn($row, ['nom', 'name', 'product_name']);
                $image_url = $this->findColumn($row, ['image_url', 'image', 'img', 'photo']);
                $description = $this->findColumn($row, ['description', 'desc', 'detail']);
                $prix = $this->findColumn($row, ['prix', 'price', 'cost']);
                $etat = $this->findColumn($row, ['etat', 'état', 'state', 'condition']);
                $date_publication = $this->findColumn($row, ['date_publication', 'date', 'created_at', 'publication_date']);
                
                return new accessoires(
                    $id ?? 0,
                    $nom ?? '',
                    $image_url ?? '',
                    $description ?? '',
                    $prix ?? 0,
                    $etat ?? 'Inconnu',
                    $date_publication ?? date('Y-m-d H:i:s')
                );
            }
            return null;
        } catch (Exception $e) {
            throw new Exception('Erreur lors de la récupération : ' . $e->getMessage());
        }
    }

    // 🔹 Méthode utilitaire pour trouver les colonnes
    private function findColumn($row, $possibleNames) {
        foreach ($possibleNames as $name) {
            if (isset($row[$name])) {
                return $row[$name];
            }
        }
        return null;
    }

    // 🔹 Méthode pour debugger la structure de la table
    public function debugTableStructure() {
        try {
            $db = Bd::getConnexion();
            $stmt = $db->query("DESCRIBE accessoires");
            $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
            return $columns;
        } catch (Exception $e) {
            return "Erreur: " . $e->getMessage();
        }
    }
}
?>