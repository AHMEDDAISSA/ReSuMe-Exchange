<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/CartItemC.php'; // ton controller de cartItem
require_once __DIR__ . '/../Bd.php';     // connexion à la BDD

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['idItem']) ? (int)$_POST['idItem'] : 0;

    if ($id > 0) {
        $cartItemC = new CartItemC();
        $cartItemC->supprimerCartItem($id);  // supprime l'article
        header('Location: ../views/back end/backendCartItem.php?deleted=1');
        exit();
    } else {
        header('Location: ../views/back end/backendCartItem.php?deleted=0');
        exit();
    }
} else {
    header('Location: ../views/back end/backendCartItem.php?deleted=0');
    exit();
}
