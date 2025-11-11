<?php
session_start();
require_once '../../controllers/accessoiresC.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = (int) $_GET['id'];

    try {
        $accessoireController = new accessoiresC();
        $deleted = $accessoireController->supprimerAccessoire($id);

        if ($deleted) {
            $_SESSION['success'] = "Accessoire supprimé avec succès !";
        } else {
            $_SESSION['error'] = "Impossible de supprimer cet accessoire.";
        }
    } catch (Exception $e) {
        $_SESSION['error'] = "Erreur : " . $e->getMessage();
    }
} else {
    $_SESSION['error'] = "Aucun ID d'accessoire spécifié.";
}

header('Location: view_accessoires.php');
exit;
?>
