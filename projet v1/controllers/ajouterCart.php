<?php
// debug : afficher les erreurs pendant le dev
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/cartC.php';
require_once __DIR__ . '/../models/cart.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userName = $_POST['userName'];
    if (!empty($userName)) {
        $cart = new Cart(null, $userName);
        $cartC = new CartC();
        $ok = $cartC->ajouterCart($cart);
        if ($ok) {
            // redirection vers la page du panier (ajuste le chemin selon ton arborescence)
            header('Location: ../views/front end/cartt.php?cart_saved=1');
            exit();
        } else {
            echo "<script>alert('Erreur lors de l\'enregistrement du panier.')</script>";
        }
    } else {
        echo "<script>alert('⚠️ Veuillez entrer votre nom.');</script>";
    }
} else {
    echo "Méthode non autorisée.";
}
?>
