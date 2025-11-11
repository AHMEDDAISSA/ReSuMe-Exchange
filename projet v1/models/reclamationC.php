<?php
include_once "reclamation.php";
include_once __DIR__ . '/../config/database.php';


class ReclamationC {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // 🔹 Ajouter une réclamation
    public function ajouterReclamation($reclamation) {
        $sql = "INSERT INTO reclamation (nom, mail, tel, subject, message, date_creation)
                VALUES (:nom, :mail, :tel, :subject, :message, NOW())";

        try {
            $req = $this->db->connect()->prepare($sql);
            $req->bindValue(':nom', $reclamation->getNom());
            $req->bindValue(':mail', $reclamation->getMail());
            $req->bindValue(':tel', $reclamation->getTel());
            $req->bindValue(':subject', $reclamation->getSubject());
            $req->bindValue(':message', $reclamation->getMessage());

            $result = $req->execute();

            if ($result) {
                error_log("✅ Réclamation ajoutée avec succès");
            } else {
                error_log("❌ Échec de l'ajout de la réclamation");
            }

            return $result;

        } catch (PDOException $e) {
            error_log("Erreur PDO (ajouterReclamation) : " . $e->getMessage());
            echo "<pre style='color:red;'>Erreur PDO : " . $e->getMessage() . "</pre>";
            return false;

        } catch (Exception $e) {
            echo "<pre style='color:red;'>Erreur SQL : " . $e->getMessage() . "</pre>";
            return false;
        }
    }

    // 🔹 Afficher toutes les réclamations
    public function afficherReclamations() {
        $sql = "SELECT * FROM reclamation ORDER BY id DESC";

        try {
            $req = $this->db->connect()->query($sql);
            return $req->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            echo "<pre style='color:red;'>Erreur PDO : " . $e->getMessage() . "</pre>";
            return [];

        } catch (Exception $e) {
            echo "<pre style='color:red;'>Erreur SQL : " . $e->getMessage() . "</pre>";
            return [];
        }
    }

    public function getReclamationById($id) {
        $sql = "SELECT * FROM reclamation WHERE id = :id";

        try {
            $req = $this->db->connect()->prepare($sql);
            $req->bindValue(':id', $id);
            $req->execute();
            return $req->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            echo "<pre style='color:red;'>Erreur PDO : " . $e->getMessage() . "</pre>";
            return false;

        } catch (Exception $e) {
            echo "<pre style='color:red;'>Erreur SQL : " . $e->getMessage() . "</pre>";
            return false;
        }
    }
    public function getReponsesByMail($mail) {
        $sql = "SELECT nom, reponse FROM reclamation 
                WHERE mail = :mail AND reponse IS NOT NULL 
                ORDER BY id DESC";
        $req = $this->db->connect()->prepare($sql);
        $req->bindValue(':mail', $mail);
        $req->execute();
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }
    

    // 🔹 Répondre à une réclamation
    public function repondreReclamation($id, $reponse) {
        $sql = "UPDATE reclamation SET reponse = :reponse WHERE id = :id";

        try {
            $req = $this->db->connect()->prepare($sql);
            $req->bindValue(':reponse', $reponse);
            $req->bindValue(':id', $id);
            $result = $req->execute();

            if ($result) {
                error_log("💬 Réponse ajoutée avec succès à la réclamation ID=$id");
            } else {
                error_log("⚠️ Échec de l'ajout de la réponse pour ID=$id");
            }

            return $result;

        } catch (PDOException $e) {
            error_log("Erreur PDO (repondreReclamation) : " . $e->getMessage());
            echo "<pre style='color:red;'>Erreur PDO : " . $e->getMessage() . "</pre>";
            return false;

        } catch (Exception $e) {
            echo "<pre style='color:red;'>Erreur SQL : " . $e->getMessage() . "</pre>";
            return false;
        }
    }

    // 🔹 Supprimer une réclamation
    public function supprimerReclamation($id) {
        $database = new Database();
        $db = $database->connect(); 
    
        $sql = "DELETE FROM reclamation WHERE id = :id";
    
        try {
            $query = $db->prepare($sql);
            $query->bindValue(':id', $id, PDO::PARAM_INT);
            return $query->execute(); 
        } catch (Exception $e) {
            echo 'Erreur: ' . $e->getMessage();
            return false;
        }
    }
    public function rechercherReclamation($search){
        $sql = "SELECT * FROM reclamation
            WHERE subject LIKE :search
               OR message LIKE :search
               OR nom LIKE :search
               OR mail LIKE :search
            ORDER BY id DESC";

        try {
        $db = $this->db->connect(); // ✅ ici c’est $this->db
        $stmt = $db->prepare($sql);
        $like = '%' . $search . '%';
        $stmt->bindValue(':search', $like, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Erreur PDO (rechercherReclamation) : " . $e->getMessage());
        return [];
    } catch (Exception $e) {
        error_log("Erreur (rechercherReclamation) : " . $e->getMessage());
        return [];
    }
}

    public function rechercherParSujet($search) {
        $all = $this->afficherReclamations();
        $search = strtolower($search);
        return array_filter($all, function($r) use ($search) {
            return strpos(strtolower($r['subject']), $search) !== false;
        });
    }
    
    
}
?>
