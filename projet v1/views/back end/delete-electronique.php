<?php
session_start();
require_once '../../controllers/electroniqueC.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = (int) $_GET['id'];

    try {
        $electroniqueController = new electroniqueC();
        $deleted = $electroniqueController->supprimerElectronique($id);

        if ($deleted) {
            $_SESSION['success'] = "Produit électronique supprimé avec succès !";
        } else {
            $_SESSION['error'] = "Impossible de supprimer ce produit électronique.";
        }
    } catch (Exception $e) {
        $_SESSION['error'] = "Erreur : " . $e->getMessage();
    }
} else {
    $_SESSION['error'] = "Aucun ID de produit électronique spécifié.";
}

header('Location: view_electronique.php');
exit;
?>
