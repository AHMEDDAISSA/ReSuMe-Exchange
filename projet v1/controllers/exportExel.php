<?php
require_once __DIR__ . '/paymentC.php';
require_once __DIR__ . '/../bd.php';

$paymentC = new PaymentC();
$payments = $paymentC->afficherPayments();

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=paiements_" . date('Y-m-d') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "<table border='1'>";
echo "<tr>
        <th>ID</th>
        <th>Nom et Prénom</th>
        <th>Email</th>
        <th>Adresse</th>
        <th>Ville</th>
        <th>Code Postal</th>
      </tr>";

foreach ($payments as $payment) {
    echo "<tr>
            <td>" . htmlspecialchars($payment->getId()) . "</td>
            <td>" . htmlspecialchars($payment->getFullname()) . "</td>
            <td>" . htmlspecialchars($payment->getEmail()) . "</td>
            <td>" . htmlspecialchars($payment->getAddress()) . "</td>
            <td>" . htmlspecialchars($payment->getCity()) . "</td>
            <td>" . htmlspecialchars($payment->getZipcode()) . "</td>
          </tr>";
}
echo "</table>";
exit;
?>
