<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/CartC.php'; // ton controller/cart
require_once __DIR__ . '/../Bd.php'; // connexion à la BDD

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if ($id > 0) {
        $cartC = new CartC();
        $cartC->supprimerCart($id); 
        
        header('Location: ../views/back end/backendCart.php?deleted=1');
        exit();
    } else {
        header('Location: ../views/back end/backendCart.php?deleted=0');
        exit();
    }
} else {
    header('Location: ../views/back end/backendCart.php?deleted=0');
    exit();
}
