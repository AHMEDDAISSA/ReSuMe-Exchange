<?php
session_start();
require_once '../../controllers/vetementC.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = (int) $_GET['id'];

    try {
        $vetementController = new vetementC();
        $deleted = $vetementController->supprimerVetement($id);

        if ($deleted) {
            $_SESSION['success'] = "Vêtement supprimé avec succès !";
        } else {
            $_SESSION['error'] = "Impossible de supprimer ce vêtement.";
        }
    } catch (Exception $e) {
        $_SESSION['error'] = "Erreur : " . $e->getMessage();
    }
} else {
    $_SESSION['error'] = "Aucun ID de vêtement spécifié.";
}

header('Location: view_vetement.php');
exit;
?>
