<?php
require_once __DIR__ . '/../models/payment.php';
require_once __DIR__ . '/paymentC.php';
require_once __DIR__ . '/../models/cart.php';
require_once __DIR__ . '/cartC.php';
require_once __DIR__ . '/../models/cartItem.php';
require_once __DIR__ . '/cartItemC.php';
require_once __DIR__ . '/../bd.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // --- Données du formulaire ---
    $userName = $_POST['userName'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $zipcode = $_POST['zipcode'];
    $total = $_POST['total'];
    $cartItems = json_decode($_POST['cartItems'], true); // <-- récupère les items envoyés par le JS

    // --- Vérification des champs ---
    if (empty($userName) || empty($fullname) || empty($email) || empty($address) || empty($city) || empty($zipcode)) {
        echo "<script>alert('⚠️ Veuillez remplir tous les champs du formulaire.'); history.back();</script>";
        exit;
    }

    // --- 1️⃣ Enregistrement du panier ---
    $cart = new Cart(null, $userName);
    $cartC = new CartC();
    $okCart = $cartC->ajouterCart($cart);

    // Récupérer l’ID du panier nouvellement créé
    $db = Bd::getConnexion();
    $cartId = $db->lastInsertId();

    // --- 2️⃣ Enregistrement des items ---
    $cartItemC = new CartItemC();
    $okItems = true;

    if (!empty($cartItems)) {
        foreach ($cartItems as $item) {
            $cartItem = new CartItem($item['product'], $item['quantity']);
            if (!$cartItemC->ajouterCartItem($cartId, $cartItem)) {
                $okItems = false;
            }
        }
    }

    // --- 3️⃣ Enregistrement du paiement ---
    $payment = new Payment($fullname, $email, $address, $city, $zipcode, $total);
    $paymentC = new PaymentC();
    $okPayment = $paymentC->ajouterPayment($payment);

    // --- 4️⃣ Vérification du succès ---
   if ($okCart !== false && $okPayment !== false) {
    header("Location: ../views/front end/cartt.php?success=1");
    exit;
} else {
    echo "<script>alert('❌ Une erreur est survenue lors de l\'enregistrement.'); history.back();</script>";
}

}
?>
