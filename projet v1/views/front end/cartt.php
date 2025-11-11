<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Inclusion des contrôleurs
require_once __DIR__ . '/../../controllers/paymentC.php';
require_once __DIR__ . '/../../models/payment.php';
require_once __DIR__ . '/../../bd.php';

$paymentC = new PaymentC();
$paymentC->traiterFormulaire();

// Récupérer les produits du panier
$panier = $_SESSION['panier'] ?? [];
$total_panier = 0;

foreach ($panier as $produit) {
    // S'assurer que le prix est bien un float
    $prix = floatval($produit['prix']);
    $quantite = intval($produit['quantite']);
    $total_panier += $prix * $quantite;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panier - ReUseMe</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --main-yellow: #f9e79f;
      --accent-yellow: #f7dc6f;
      --light-yellow: #fcf3cf;
      --soft-gray: #fdfaf3;
      --text-dark: #5a4b00;
      --card-shadow: 0 10px 30px rgba(0,0,0,0.08);
      --gold-gradient: linear-gradient(135deg, #FFD700, #FFA500, #FF8C00);
      --success-green: #a5d6a7;
      --danger-red: #ff6b6b;
    }

    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, var(--light-yellow) 0%, #fff7cc 100%);
      color: var(--text-dark);
      overflow-x: hidden;
      animation: fadeBody 1s ease-in-out;
    }

    @keyframes fadeBody {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    a { text-decoration: none; color: inherit; }

    /* === NAVBAR MODERNISÉE ET ANIMÉE === */
    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 40px;
      background: rgba(255, 255, 255, 0.98);
      box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
      position: sticky;
      top: 0;
      z-index: 1000;
      backdrop-filter: blur(15px);
      animation: slideDown 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      border-bottom: 2px solid transparent;
      background: linear-gradient(135deg, rgba(255,255,255,0.98) 0%, rgba(249, 231, 159, 0.1) 100%);
    }

    .navbar:hover {
      border-bottom: 2px solid var(--accent-yellow);
    }

    .navbar .logo img {
      height: 80px;
      width: 350px;
      object-fit: contain;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));
    }

    .navbar .logo img:hover {
      transform: scale(1.05) rotate(-1deg);
      filter: drop-shadow(0 6px 12px rgba(0,0,0,0.15));
    }

    .nav-menu {
      display: flex;
      list-style: none;
      gap: 30px;
      margin: 0;
      padding: 0;
      position: relative;
    }

    .nav-menu li {
      position: relative;
    }

    .nav-menu li a {
      font-weight: 500;
      color: var(--text-dark);
      transition: all 0.3s ease;
      padding: 12px 20px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      gap: 8px;
      position: relative;
      overflow: hidden;
    }

    .nav-menu li a::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(249, 231, 159, 0.3), transparent);
      transition: left 0.6s;
    }

    .nav-menu li a:hover::before {
      left: 100%;
    }

    .nav-menu li a:hover {
      color: #d4ac0d;
      background: rgba(249, 231, 159, 0.25);
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(249, 231, 159, 0.3);
    }

    .nav-menu li a.active {
      background: var(--gold-gradient);
      color: white;
      box-shadow: 0 6px 18px rgba(255, 215, 0, 0.4);
      transform: translateY(-2px);
    }

    .nav-menu li a i {
      font-size: 1.1em;
      transition: transform 0.3s ease;
    }

    .nav-menu li a:hover i {
      transform: scale(1.2) rotate(10deg);
    }

    /* Sous-menu pour Produits */
    .dropdown {
      position: relative;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      min-width: 220px;
      border-radius: 15px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
      padding: 10px 0;
      animation: dropdownFade 0.3s ease;
      border: 1px solid var(--main-yellow);
    }

    @keyframes dropdownFade {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .dropdown:hover .dropdown-content {
      display: block;
    }

    .dropdown-content a {
      padding: 12px 20px;
      display: block;
      transition: all 0.3s ease;
      border-radius: 0;
    }

    .dropdown-content a:hover {
      background: rgba(249, 231, 159, 0.2);
      transform: translateX(5px);
    }

    /* Indicateur de page active */
    .nav-menu li a::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 50%;
      width: 0;
      height: 3px;
      background: var(--gold-gradient);
      border-radius: 2px;
      transition: all 0.3s ease;
      transform: translateX(-50%);
    }

    .nav-menu li a.active::after,
    .nav-menu li a:hover::after {
      width: 80%;
    }

    /* Animation des éléments de la navbar */
    .nav-menu li {
      animation: slideInRight 0.6s ease-out forwards;
      opacity: 0;
      transform: translateX(20px);
    }

    .nav-menu li:nth-child(1) { animation-delay: 0.1s; }
    .nav-menu li:nth-child(2) { animation-delay: 0.2s; }
    .nav-menu li:nth-child(3) { animation-delay: 0.3s; }
    .nav-menu li:nth-child(4) { animation-delay: 0.4s; }
    .nav-menu li:nth-child(5) { animation-delay: 0.5s; }
    .nav-menu li:nth-child(6) { animation-delay: 0.6s; }
    .nav-menu li:nth-child(7) { animation-delay: 0.7s; }

    @keyframes slideInRight {
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    /* === CONTAINER MODERNISÉ === */
    .container {
      max-width: 950px;
      margin: 50px auto;
      background: rgba(255, 255, 255, 0.95);
      padding: 40px;
      border-radius: 25px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
      border: 2px solid var(--main-yellow);
      animation: fadeInUp 0.8s ease-out;
      backdrop-filter: blur(10px);
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideDown {
      from { opacity: 0; transform: translateY(-30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* === TITRE MODERNISÉ === */
    .main-title {
      text-align: center;
      margin-bottom: 40px;
      position: relative;
      padding: 20px 0;
    }

    .title-wrapper {
      display: inline-block;
      position: relative;
    }

    .main-title h1 {
      font-size: 2.5rem;
      font-weight: 700;
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin: 0;
      padding: 0;
      text-shadow: 0 4px 8px rgba(0,0,0,0.1);
      animation: titleGlow 3s ease-in-out infinite alternate;
      letter-spacing: 1px;
    }

    .title-icon {
      position: absolute;
      top: -15px;
      right: -40px;
      font-size: 2rem;
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: float 3s ease-in-out infinite;
    }

    .title-decoration {
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 200px;
      height: 4px;
      background: var(--gold-gradient);
      border-radius: 10px;
      animation: widthPulse 2s ease-in-out infinite;
    }

    @keyframes titleGlow {
      0% { text-shadow: 0 4px 8px rgba(0,0,0,0.1); }
      100% { text-shadow: 0 6px 20px rgba(255, 215, 0, 0.3); }
    }

    @keyframes float {
      0%, 100% { transform: translateY(0) rotate(0deg); }
      50% { transform: translateY(-10px) rotate(10deg); }
    }

    @keyframes widthPulse {
      0%, 100% { width: 200px; }
      50% { width: 220px; }
    }

    /* === PRODUITS MODERNISÉS === */
    .cart-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: linear-gradient(135deg, #ffffff, #fffdf6);
      padding: 20px;
      border-radius: 15px;
      margin-bottom: 20px;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      box-shadow: var(--card-shadow);
      border: 1px solid transparent;
      animation: slideInUp 0.6s ease-out;
    }

    .cart-item:hover {
      transform: translateY(-8px) scale(1.02);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
      border-color: var(--accent-yellow);
    }

    @keyframes slideInUp {
      from { opacity: 0; transform: translateY(30px) scale(0.95); }
      to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .cart-item img {
      width: 90px;
      height: 90px;
      border-radius: 12px;
      object-fit: cover;
      border: 2px solid var(--main-yellow);
      transition: transform 0.3s ease;
    }

    .cart-item:hover img {
      transform: scale(1.1);
    }

    .cart-item-details {
      flex: 1;
      margin-left: 20px;
    }

    .cart-item-details h3 {
      margin: 0;
      color: var(--text-dark);
      font-weight: 600;
      font-size: 1.2rem;
    }

    .cart-item-details p {
      margin: 8px 0;
      color: #7a6a00;
      font-size: 14px;
      font-weight: 500;
    }

    .cart-item input {
      width: 70px;
      padding: 8px;
      border: 2px solid var(--accent-yellow);
      border-radius: 8px;
      text-align: center;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .cart-item input:focus {
      outline: none;
      border-color: #f7d774;
      box-shadow: 0 0 10px rgba(249, 231, 159, 0.6);
      transform: scale(1.05);
    }

    .cart-item button {
      background: linear-gradient(135deg, var(--danger-red), #ff5252);
      color: white;
      border: none;
      padding: 12px 18px;
      border-radius: 10px;
      cursor: pointer;
      font-weight: 500;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(255, 107, 107, 0.3);
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .cart-item button:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
    }

    .total-price {
      text-align: right;
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--text-dark);
      margin-top: 30px;
      padding: 20px;
      background: linear-gradient(135deg, #ffffff, #fffdf6);
      border-radius: 15px;
      box-shadow: var(--card-shadow);
      animation: slideInUp 0.6s ease-out 0.2s both;
    }

    .buy-all {
      display: block;
      width: 100%;
      margin-top: 25px;
      padding: 18px;
      background: var(--gold-gradient);
      color: var(--text-dark);
      border: none;
      border-radius: 12px;
      font-size: 1.2rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      box-shadow: 0 8px 25px rgba(255, 215, 0, 0.3);
      position: relative;
      overflow: hidden;
    }

    .buy-all::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
      transition: left 0.5s;
    }

    .buy-all:hover::before {
      left: 100%;
    }

    .buy-all:hover {
      transform: translateY(-5px) scale(1.02);
      box-shadow: 0 12px 30px rgba(255, 215, 0, 0.4);
    }

    /* === FORMULAIRE MODERNISÉ === */
    form {
      margin-top: 30px;
      background: linear-gradient(135deg, #ffffff, #fffdf6);
      border-radius: 20px;
      padding: 30px;
      display: none;
      box-shadow: var(--card-shadow);
      border: 2px solid var(--main-yellow);
      animation: slideDown 0.5s ease-out;
    }

    form h2 {
      color: var(--text-dark);
      margin-bottom: 25px;
      text-align: center;
      font-weight: 700;
      font-size: 1.8rem;
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .form-group {
      margin-bottom: 20px;
      animation: slideInUp 0.6s ease-out;
    }

    label {
      display: block;
      color: var(--text-dark);
      margin-bottom: 8px;
      font-weight: 600;
      font-size: 0.95rem;
    }

    input {
      width: 100%;
      padding: 14px;
      border: 2px solid var(--accent-yellow);
      border-radius: 10px;
      font-size: 15px;
      transition: all 0.3s ease;
      background: rgba(255, 255, 255, 0.9);
      font-family: 'Poppins', sans-serif;
    }

    input:focus {
      outline: none;
      border-color: #f7d774;
      box-shadow: 0 0 15px rgba(249, 231, 159, 0.6);
      transform: translateY(-2px);
    }

    .submit-payment {
      width: 100%;
      padding: 16px;
      background: var(--gold-gradient);
      color: var(--text-dark);
      border: none;
      border-radius: 12px;
      font-size: 1.1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      box-shadow: 0 8px 25px rgba(255, 215, 0, 0.3);
      margin-top: 10px;
      position: relative;
      overflow: hidden;
    }

    .submit-payment::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
      transition: left 0.5s;
    }

    .submit-payment:hover::before {
      left: 100%;
    }

    .submit-payment:hover {
      transform: translateY(-3px) scale(1.02);
      box-shadow: 0 12px 30px rgba(255, 215, 0, 0.4);
    }

    .confirmation {
      text-align: center;
      margin-top: 20px;
      padding: 25px;
      background: linear-gradient(135deg, var(--success-green), #81c784);
      border: 2px solid #b2f2bb;
      color: #2b9348;
      border-radius: 15px;
      display: none;
      font-weight: 600;
      font-size: 1.1rem;
      box-shadow: 0 8px 25px rgba(165, 214, 167, 0.3);
      animation: slideInUp 0.6s ease-out;
    }

    .empty-cart {
      text-align: center;
      padding: 60px 20px;
      color: var(--text-dark);
    }

    .empty-cart i {
      font-size: 4rem;
      margin-bottom: 20px;
      opacity: 0.5;
      color: var(--accent-yellow);
    }

    /* Message de succès/erreur */
    .alert {
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 20px;
      text-align: center;
      font-weight: 500;
    }

    .alert-success {
      background: linear-gradient(135deg, var(--success-green), #81c784);
      color: #2b9348;
      border: 2px solid #b2f2bb;
    }

    .alert-error {
      background: linear-gradient(135deg, var(--danger-red), #ff5252);
      color: white;
      border: 2px solid #ff6b6b;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .navbar {
        padding: 15px 20px;
        flex-direction: column;
        gap: 15px;
      }
      
      .nav-menu {
        gap: 15px;
        flex-wrap: wrap;
        justify-content: center;
      }
      
      .container {
        margin: 20px auto;
        padding: 25px;
      }
      
      .main-title h1 {
        font-size: 2rem;
      }
      
      .title-icon {
        font-size: 1.5rem;
        right: -30px;
        top: -10px;
      }
      
      .cart-item {
        flex-direction: column;
        text-align: center;
        gap: 15px;
      }
      
      .cart-item-details {
        margin-left: 0;
      }
      
      .dropdown-content {
        position: static;
        box-shadow: none;
        background: rgba(255,255,255,0.8);
      }
    }
  </style>
</head>
<body>

  <!-- NAVBAR MODERNISÉE ET ANIMÉE -->
  <div class="navbar">
    <div class="logo">
      <img src="../../assets/images/logoo.png" alt="Logo">
    </div>
    <ul class="nav-menu">
      <li><a href="index.php" class="nav-link"><i class="fas fa-home"></i> Accueil</a></li>
      <li class="dropdown">
        <a href="#" class="nav-link"><i class="fas fa-box"></i> Produits <i class="fas fa-chevron-down"></i></a>
        <div class="dropdown-content">
          <a href="list_accessoires.php"><i class="fas fa-couch"></i> Accessoires Maison</a>
          <a href="list_vetement.php"><i class="fas fa-tshirt"></i> Vêtements</a>
          <a href="list_electronique.php"><i class="fas fa-laptop"></i> Électroniques</a>
        </div>
      </li>
      <li><a href="echange.php" class="nav-link"><i class="fas fa-plus-circle"></i> Vendre</a></li>
      <li><a href="#" class="nav-link"><i class="fas fa-comments"></i> Forum</a></li>
      <li><a href="ajouter_reclamation.php" class="nav-link"><i class="fas fa-exclamation-circle"></i> Réclamation</a></li>
      <li><a href="#" class="nav-link active"><i class="fas fa-shopping-cart"></i> Panier</a></li>
      <li><a href="profile.php" class="nav-link"><i class="fas fa-user"></i> User</a></li>
    </ul>
  </div>

  <!-- CONTENU PRINCIPAL MODERNISÉ -->
  <div class="container">
    <!-- TITRE MODERNISÉ -->
    <div class="main-title">
      <div class="title-wrapper">
        <h1>Mon Panier</h1>
        <i class="fas fa-shopping-bag title-icon"></i>
      </div>
      <div class="title-decoration"></div>
    </div>

    <!-- Messages d'alerte -->
    <?php if (isset($_SESSION['success'])): ?>
      <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> <?= $_SESSION['success'] ?>
      </div>
      <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
      <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i> <?= $_SESSION['error'] ?>
      </div>
      <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div id="confirmationMessage" class="confirmation">
      <i class="fas fa-check-circle"></i> ✅ Merci pour votre confiance ! Votre commande sera bientôt livrée.
    </div>

    <!-- Produits du panier -->
    <?php if (empty($panier)): ?>
      <div class="empty-cart">
        <i class="fas fa-shopping-cart"></i>
        <h3>Votre panier est vide</h3>
        <p>Ajoutez des produits pour les voir apparaître ici</p>
        <a href="list_electronique.php" class="btn btn-primary" style="display: inline-block; margin-top: 20px; padding: 12px 24px; background: var(--gold-gradient); color: var(--text-dark); border-radius: 12px; font-weight: 600; text-decoration: none;">
          <i class="fas fa-shopping-bag"></i> Découvrir nos produits
        </a>
      </div>
    <?php else: ?>
      <?php foreach ($panier as $index => $produit): ?>
        <div class="cart-item" id="produit-<?= $index ?>">
          <img src="<?= htmlspecialchars($produit['image']) ?: 'https://via.placeholder.com/90x90/FFD700/fff?text=Produit' ?>" 
               alt="<?= htmlspecialchars($produit['nom']) ?>">
          <div class="cart-item-details">
            <h3><?= htmlspecialchars($produit['nom']) ?></h3>
            <p>Prix: <span class="unit-price"><?= number_format($produit['prix'], 2, ',', ' ') ?></span> DNT</p>
            <p>Catégorie: <?= htmlspecialchars(ucfirst($produit['categorie'])) ?></p>
            <label>Qté: 
              <input type="number" value="<?= $produit['quantite'] ?>" min="1" class="quantity" 
                     onchange="updateQuantity(<?= $index ?>, this.value)">
            </label>
            <p>Sous-total: <span class="subtotal"><?= number_format($produit['prix'] * $produit['quantite'], 2, ',', ' ') ?></span> DNT</p>
          </div>
          <button onclick="removeFromCart(<?= $index ?>)">
            <i class="fas fa-trash"></i> Supprimer
          </button>
        </div>
      <?php endforeach; ?>

      <div class="total-price">
        Total: <span id="total"><?= number_format($total_panier, 2, ',', ' ') ?></span> DNT
      </div>

      <button class="buy-all" onclick="showPaymentForm()">
        <i class="fas fa-credit-card"></i> Procéder au paiement
      </button>

      <!-- FORMULAIRE MODERNISÉ -->
      <form id="paymentForm" method="POST" action="../../controllers/ajouterPayment.php">
        <h2><i class="fas fa-shipping-fast"></i> Informations de livraison</h2>

        <div class="form-group">
          <label><i class="fas fa-user"></i> Nom d'utilisateur</label>
          <input type="text" name="userName" id="userName" required>
        </div>

        <div class="form-group">
          <label><i class="fas fa-id-card"></i> Nom et Prénom</label>
          <input type="text" name="fullname" id="fullname" required>
        </div>

        <div class="form-group">
          <label><i class="fas fa-envelope"></i> Email</label>
          <input type="email" name="email" id="email" required>
        </div>

        <div class="form-group">
          <label><i class="fas fa-map-marker-alt"></i> Adresse</label>
          <input type="text" name="address" id="address" required>
        </div>

        <div class="form-group">
          <label><i class="fas fa-city"></i> Ville</label>
          <input type="text" name="city" id="city" required>
        </div>

        <div class="form-group">
          <label><i class="fas fa-mail-bulk"></i> Code postal</label>
          <input type="text" name="zipcode" id="zipcode" required>
        </div>

        <input type="hidden" name="total" id="totalInput" value="<?= $total_panier ?>">
        <input type="hidden" name="cartItems" id="cartItemsInput">

        <button class="submit-payment" type="submit">
          <i class="fas fa-check-circle"></i> Confirmer la commande
        </button>
      </form>
    <?php endif; ?>
  </div>

  <script>
    // Fonction pour formater correctement les nombres
    function parsePrice(priceText) {
        // Supprimer les espaces et remplacer la virgule par un point
        return parseFloat(priceText.replace(/\s/g, '').replace(',', '.'));
    }

    function formatPrice(price) {
        // Formater avec 2 décimales et virgule comme séparateur
        return price.toFixed(2).replace('.', ',');
    }

    function updateQuantity(index, quantity) {
        if (quantity < 1) {
            quantity = 1;
            document.querySelector(`#produit-${index} .quantity`).value = 1;
        }

        const formData = new FormData();
        formData.append('index', index);
        formData.append('quantite', quantity);
        formData.append('action', 'update_quantity');

        fetch('../../controllers/ajouterPanier.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Mettre à jour le sous-total pour cet article
                const item = document.getElementById(`produit-${index}`);
                const price = parsePrice(item.querySelector('.unit-price').textContent);
                const subtotal = price * quantity;
                item.querySelector('.subtotal').textContent = formatPrice(subtotal);
                
                updateTotal();
            }
        })
        .catch(error => console.error('Erreur:', error));
    }

    function removeFromCart(index) {
        if (!confirm('Êtes-vous sûr de vouloir supprimer ce produit du panier ?')) {
            return;
        }

        const formData = new FormData();
        formData.append('index', index);
        formData.append('action', 'remove_item');

        fetch('../../controllers/ajouterPanier.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const item = document.getElementById('produit-' + index);
                if (item) {
                    item.style.animation = 'slideInUp 0.4s ease-out reverse';
                    setTimeout(() => {
                        item.remove();
                        updateTotal();
                        // Recharger la page si le panier est vide
                        if (document.querySelectorAll('.cart-item').length === 0) {
                            location.reload();
                        }
                    }, 400);
                }
            }
        })
        .catch(error => console.error('Erreur:', error));
    }

    function updateTotal() {
        let total = 0;
        document.querySelectorAll('.cart-item').forEach(item => {
            const priceText = item.querySelector('.unit-price').textContent;
            const price = parsePrice(priceText);
            const qty = parseInt(item.querySelector('.quantity').value);
            
            if (!isNaN(price) && !isNaN(qty)) {
                total += price * qty;
            }
        });
        
        document.getElementById("total").textContent = formatPrice(total);
        document.getElementById("totalInput").value = total;
    }

    function prepareCartItems() {
        const items = [];
        document.querySelectorAll('.cart-item').forEach(item => {
            const product = item.querySelector('h3').textContent;
            const quantity = parseInt(item.querySelector('.quantity').value);
            const price = parsePrice(item.querySelector('.unit-price').textContent);
            items.push({ product, quantity, price });
        });
        document.getElementById("cartItemsInput").value = JSON.stringify(items);
    }

    function showPaymentForm() {
        document.getElementById("paymentForm").style.display = "block";
        updateTotal();
        prepareCartItems();
        
        // Animation de défilement vers le formulaire
        document.getElementById("paymentForm").scrollIntoView({ 
            behavior: 'smooth',
            block: 'center'
        });
    }

    // Animation pour la navbar
    document.addEventListener('DOMContentLoaded', function() {
        const navLinks = document.querySelectorAll('.nav-link');
        
        navLinks.forEach(link => {
            link.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-3px)';
            });
            
            link.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Initialiser le total au chargement
        updateTotal();
    });

    // Empêcher la saisie de valeurs négatives
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('quantity')) {
            if (e.target.value < 1) {
                e.target.value = 1;
            }
        }
    });

    // Mettre à jour les sous-totaux initiaux
    document.querySelectorAll('.cart-item').forEach(item => {
        const price = parsePrice(item.querySelector('.unit-price').textContent);
        const qty = parseInt(item.querySelector('.quantity').value);
        const subtotal = price * qty;
        item.querySelector('.subtotal').textContent = formatPrice(subtotal);
    });
  </script>
</body>
</html>