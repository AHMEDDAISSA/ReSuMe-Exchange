<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/cartC.php';
require_once __DIR__ . '/../models/cart.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $newUserName = isset($_POST['userName']) ? $_POST['userName'] : '';

    if ($id > 0 && $newUserName !== '') {
        $cart = new Cart($id, $newUserName); // créer un objet Cart
        $cart->setIdC($id);              // mettre l'id
        $cartC = new CartC();
        $cartC->modifierCart($cart);
        header('Location: ../views/back end/backendCart.php?updated=1');
        exit();
    } else {
        header('Location: ../views/back end/backendCart.php?updated=0');
        exit();
    }
}
