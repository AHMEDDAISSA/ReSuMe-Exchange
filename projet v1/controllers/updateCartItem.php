<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/CartItemC.php';
require_once __DIR__ . '/../models/CartItem.php';
require_once __DIR__ . '/../Bd.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idItem = isset($_POST['idItem']) ? (int)$_POST['idItem'] : 0;
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;

    if ($idItem > 0 && $quantity > 0) {
        $cartItem = new CartItem(null, $quantity); // le product n'est pas modifié
        $cartItemC = new CartItemC();
        $cartItemC->modifierCartItem($idItem, $cartItem);

        header('Location: ../views/back end/backendCartItem.php?updated=1');
        exit();
    } else {
        header('Location: ../views/back end/backendCartItem.php?updated=0');
        exit();
    }
} else {
    header('Location: ../views/back end/backendCartItem.php?updated=0');
    exit();
}
