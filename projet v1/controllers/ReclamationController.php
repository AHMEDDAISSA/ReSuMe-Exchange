<?php
include_once "../models/Reclamation.php";
include_once "../models/ReclamationC.php";
include_once "../bd.php";

class ReclamationController {
    private $reclamationC;

    public function __construct() {
        // Initialisation du gestionnaire de réclamations
        $this->reclamationC = new ReclamationC();
    }

    /**
     * ➕ Ajouter une réclamation
     */
    public function ajouter() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
            error_log("📥 Données reçues via POST : " . print_r($_POST, true));

        
            if (!empty($_POST['nom']) && !empty($_POST['mail']) && !empty($_POST['tel']) &&
                !empty($_POST['subject']) && !empty($_POST['message'])) {

            
                $nom = htmlspecialchars(trim($_POST['nom']));
                $mail = htmlspecialchars(trim($_POST['mail']));
                $tel = htmlspecialchars(trim($_POST['tel']));
                $subject = htmlspecialchars(trim($_POST['subject']));
                $message = htmlspecialchars(trim($_POST['message']));

                //  Création de l’objet Réclamation
                $reclamation = new Reclamation($nom, $mail, $tel, $subject, $message);

                
                error_log(" Objet Réclamation prêt à insérer : " . print_r($reclamation, true));

                $resultat = $this->reclamationC->ajouterReclamation($reclamation);
                error_log("📊 Résultat insertion : " . ($resultat ? "Succès ✅" : "Échec ❌"));

                if ($resultat) {
                    header("Location: ../views/front end/ajouter_reclamation.php?success=1");
                    exit;
                } else {
                    header("Location: ../views/front end/ajouter_reclamation.php?error=1");
                    exit;
                }

            } else {
            
                header("Location: ../views/front end/ajouter_reclamation.php?error=2");
                exit;
            }
        }
    }

   
    public function lister($search = null) {
        if ($search) {
            return $this->reclamationC->rechercherParSujet($search);
        } else {
            return $this->reclamationC->afficherReclamations();
        }
    }

    /**
     *  Supprimer une réclamation
     */
    public function supprimer($id) {
        if ($this->reclamationC->supprimerReclamation($id)) {
            header("Location: ../views/back end/liste_reclamation.php?deleted=1");
            exit;
        } else {
            header("Location: ../views/back end/liste_reclamation.php?error=delete");
            exit;
        }
    }

   
    public function modifier() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
            $id = $_POST['id'];
            $nom = htmlspecialchars($_POST['nom']);
            $mail = htmlspecialchars($_POST['mail']);
            $tel = htmlspecialchars($_POST['tel']);
            $subject = htmlspecialchars($_POST['subject']);
            $message = htmlspecialchars($_POST['message']);

            $reclamation = new Reclamation($nom, $mail, $tel, $subject, $message);
            $resultat = $this->reclamationC->modifierReclamation($id, $reclamation);

            if ($resultat) {
                header("Location: ../views/back end/liste_reclamation.php?updated=1");
                exit;
            } else {
                header("Location: ../views/back end/modifier_reclamation.php?id=$id&error=1");
                exit;
            }
        }
    }
    public function repondre() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id']) && isset($_POST['reponse'])) {
            $id = $_POST['id'];
            $reponse = htmlspecialchars(trim($_POST['reponse']));
    
            $resultat = $this->reclamationC->repondreReclamation($id, $reponse);
    
            if ($resultat) {
                header("Location: ../views/back end/liste_reclamation.php?reponse_success=1");
                exit;
            } else {
                header("Location: ../views/back end/liste_reclamation.php?reponse_error=1");
                exit;
            }
        }
    }
    
    
}

if (isset($_GET['action'])) {
    $controller = new ReclamationController();

    switch ($_GET['action']) {
        case 'ajouter':
            $controller->ajouter();
            break;
        case 'supprimer':
            if (isset($_GET['id'])) $controller->supprimer($_GET['id']);
            break;
        case 'modifier':
            $controller->modifier();
            break;
        case 'repondre':
             if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->repondre();
              }
        break;
                
            
    }
}
?>
