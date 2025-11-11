<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/paymentC.php';
require_once __DIR__ . '/../Bd.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    if ($id > 0) {
        $paymentC = new PaymentC();
        $paymentC->supprimerPayment($id);
        header('Location: ../views/back end/backend.php?deleted=1');
        exit();
    } else {
        header('Location: ../views/back end/backend.php?deleted=0');
        exit();
    }
} else {
    header('Location: ../views/back end/backend.php?deleted=0');
    exit();
}
