<?php
require_once __DIR__ . '/../bd.php';
require_once __DIR__ . '/../models/payment.php';
require_once __DIR__ . '/paymentC.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['address'])) {
    $id = intval($_POST['id']);
    $newAddress = trim($_POST['address']);

    $paymentC = new PaymentC();
    $paymentC->updatePaymentAddress($id, $newAddress);

    header('Location: ../views/back end/backend.php');
    exit;
}
?>
