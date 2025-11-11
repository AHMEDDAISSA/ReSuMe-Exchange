<?php
session_start();
include_once "../../models/ReclamationC.php";
$reclamationC = new ReclamationC();

// Récupérer les réponses pour l'utilisateur connecté
$reponses = [];
if (isset($_SESSION['email'])) {
    $reponses = $reclamationC->getReponsesByMail($_SESSION['email']);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ajouter une Réclamation - ReUseMe</title>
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
      min-height: 100vh;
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

    /* === USER AREA STYLISÉE === */
    .user-area {
      display: flex;
      align-items: center;
      gap: 20px;
      position: relative;
    }

    .user-welcome {
      font-weight: 500;
      color: var(--text-dark);
    }

    .login-button, .logout-button {
      padding: 10px 20px;
      background: var(--gold-gradient);
      color: var(--text-dark);
      border: none;
      border-radius: 10px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(255, 215, 0, 0.3);
      text-decoration: none;
      display: inline-block;
    }

    .login-button:hover, .logout-button:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(255, 215, 0, 0.4);
    }

    .mail-icon {
      font-size: 24px;
      color: var(--text-dark);
      cursor: pointer;
      transition: all 0.3s ease;
      position: relative;
    }

    .mail-icon:hover {
      color: #d4ac0d;
      transform: scale(1.1);
    }

    .tooltip-content {
      display: none;
      position: absolute;
      top: 45px;
      right: 0;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border: 2px solid var(--main-yellow);
      border-radius: 15px;
      padding: 20px;
      width: 300px;
      max-height: 300px;
      overflow: auto;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
      z-index: 1000;
      animation: dropdownFade 0.3s ease;
    }

    .user-area:hover .tooltip-content {
      display: block;
    }

    .tooltip-content h4 {
      margin: 0 0 15px 0;
      color: var(--text-dark);
      font-size: 1.1rem;
      text-align: center;
      border-bottom: 2px solid var(--accent-yellow);
      padding-bottom: 10px;
    }

    .response-item {
      padding: 12px;
      margin-bottom: 10px;
      background: rgba(249, 231, 159, 0.2);
      border-radius: 10px;
      border: 1px solid var(--accent-yellow);
    }

    .response-item:last-child {
      margin-bottom: 0;
    }

    .response-name {
      font-weight: 600;
      color: var(--text-dark);
      margin-bottom: 5px;
    }

    .response-text {
      color: #7a6a00;
      font-size: 0.9rem;
    }

    .no-responses {
      text-align: center;
      color: #7a6a00;
      font-style: italic;
      padding: 20px 0;
    }

    /* === CONTENU PRINCIPAL === */
    .main-content {
      padding: 40px 20px;
      min-height: calc(100vh - 140px);
      background: linear-gradient(135deg, var(--light-yellow) 0%, #fff7cc 100%);
    }

    /* === CONTAINER MODERNISÉ === */
    .container {
      max-width: 1200px;
      margin: 0 auto;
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

    /* === FORM + MAP CONTAINER === */
    .form-map-container {
      display: flex;
      gap: 40px;
      align-items: flex-start;
    }

    .map-container {
      flex: 1;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: var(--card-shadow);
      border: 2px solid var(--main-yellow);
      animation: slideInLeft 0.8s ease-out;
    }

    .map {
      width: 100%;
      height: 500px;
      border-radius: 18px;
    }

    .form-container {
      flex: 1;
      background: linear-gradient(135deg, #ffffff, #fffdf6);
      padding: 40px;
      border-radius: 20px;
      box-shadow: var(--card-shadow);
      border: 2px solid var(--main-yellow);
      animation: slideInRight 0.8s ease-out;
    }

    @keyframes slideInLeft {
      from { opacity: 0; transform: translateX(-30px); }
      to { opacity: 1; transform: translateX(0); }
    }

    @keyframes slideInRight {
      from { opacity: 0; transform: translateX(30px); }
      to { opacity: 1; transform: translateX(0); }
    }

    /* === MESSAGES DE RETOUR STYLISÉS === */
    .success {
      background: linear-gradient(135deg, var(--success-green), #81c784);
      border: 2px solid #b2f2bb;
      color: #2b9348;
      border-radius: 15px;
      padding: 20px;
      margin: 20px 0;
      font-weight: 600;
      box-shadow: 0 8px 25px rgba(165, 214, 167, 0.3);
      animation: slideInUp 0.6s ease-out;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .error {
      background: linear-gradient(135deg, var(--danger-red), #ff5252);
      border: 2px solid #ffa8a8;
      color: white;
      border-radius: 15px;
      padding: 20px;
      margin: 20px 0;
      font-weight: 600;
      box-shadow: 0 8px 25px rgba(255, 107, 107, 0.3);
      animation: slideInUp 0.6s ease-out;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    /* === FORMULAIRE MODERNISÉ === */
    .form-subtitle {
      text-align: center;
      color: var(--text-dark);
      margin-bottom: 30px;
      font-size: 1.1rem;
      opacity: 0.8;
    }

    .form-group {
      margin-bottom: 25px;
      animation: slideInUp 0.6s ease-out;
    }

    label {
      display: block;
      color: var(--text-dark);
      margin-bottom: 8px;
      font-weight: 600;
      font-size: 0.95rem;
    }

    input, textarea {
      width: 100%;
      padding: 14px;
      border: 2px solid var(--accent-yellow);
      border-radius: 10px;
      font-size: 15px;
      transition: all 0.3s ease;
      background: rgba(255, 255, 255, 0.9);
      font-family: 'Poppins', sans-serif;
    }

    input:focus, textarea:focus {
      outline: none;
      border-color: #f7d774;
      box-shadow: 0 0 15px rgba(249, 231, 159, 0.6);
      transform: translateY(-2px);
    }

    textarea {
      resize: vertical;
      min-height: 120px;
    }

    .submit-button {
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
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    .submit-button::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
      transition: left 0.5s;
    }

    .submit-button:hover::before {
      left: 100%;
    }

    .submit-button:hover {
      transform: translateY(-3px) scale(1.02);
      box-shadow: 0 12px 30px rgba(255, 215, 0, 0.4);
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
      
      .form-map-container {
        flex-direction: column-reverse;
      }
      
      .map-container {
        height: 300px;
      }
      
      .map {
        height: 300px;
      }
      
      .user-area {
        flex-direction: column;
        gap: 10px;
      }
      
      .tooltip-content {
        width: 250px;
        right: -50px;
      }
    }
  </style>
</head>
<body>

  <!-- NAVBAR MODERNISÉE ET ANIMÉE -->
  <div class="navbar">
    <div class="logo">
      <img src="../../assets/images/logoo.png" alt="Logo ReUseMe">
    </div>
    <ul class="nav-menu">
      <li><a href="index.php" class="nav-link"><i class="fas fa-home"></i> Accueil</a></li>
      <li class="dropdown">
        <a href="#" class="nav-link"><i class="fas fa-box"></i> Produits <i class="fas fa-chevron-down"></i></a>
        <div class="dropdown-content">
          <a href="list_accessoires.php"><i class="fas fa-couch"></i> Accessoires Maison</a>
          <a href="list_vetement.php"><i class="fas fa-tshirt"></i> Vêtements</a>
          <a href="list_electronique"><i class="fas fa-laptop"></i> Électroniques</a>
        </div>
      </li>
      <li><a href="echange.php" class="nav-link"><i class="fas fa-plus-circle"></i> vendre</a></li>
      <li><a href="#" class="nav-link"><i class="fas fa-comments"></i> Forum</a></li>
      <li><a href="ajouter_reclamation.php" class="nav-link active"><i class="fas fa-exclamation-circle"></i> Réclamation</a></li>
      <li><a href="cartt.php" class="nav-link"><i class="fas fa-shopping-cart"></i> Panier</a></li>
      <li><a href="profile.php" class="nav-link"><i class="fas fa-user"></i> User</a></li>
    </ul>
    
    <!-- USER AREA STYLISÉE -->
    <div class="user-area">
      <i class="fas fa-envelope mail-icon" title="Réponses reçues"></i>
      <div class="tooltip-content">
        <h4><i class="fas fa-reply"></i> Réponses Reçues</h4>
        <?php if (!empty($reponses)): ?>
          <?php foreach ($reponses as $r): ?>
            <div class="response-item">
              <div class="response-name"><?= htmlspecialchars($r['nom']) ?></div>
              <div class="response-text"><?= htmlspecialchars($r['reponse']) ?></div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="no-responses">
            <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 10px; opacity: 0.5;"></i>
            <div>Aucune réponse reçue</div>
          </div>
        <?php endif; ?>
      </div>

      <?php if (isset($_SESSION['fname'])): ?>
        <span class="user-welcome">Bienvenue, <strong><?= htmlspecialchars($_SESSION['fname']) ?></strong></span>
        <a href="logout.php" class="logout-button">
          <i class="fas fa-sign-out-alt"></i> Déconnexion
        </a>
      <?php else: ?>
        
      <?php endif; ?>
    </div>
  </div>

  <!-- CONTENU PRINCIPAL -->
  <div class="main-content">
    <div class="container">
      <!-- TITRE MODERNISÉ -->
      <div class="main-title">
        <div class="title-wrapper">
          <h1>Ajouter une Réclamation</h1>
          <i class="fas fa-plus-circle title-icon"></i>
        </div>
        <div class="title-decoration"></div>
      </div>

      <!-- FORM + MAP CONTAINER -->
      <div class="form-map-container">
        <!-- MAP -->
        <div class="map-container">
          <div id="map" class="map"></div>
        </div>

        <!-- FORMULAIRE -->
        <div class="form-container">
          <p class="form-subtitle">Remplissez tous les champs pour soumettre votre réclamation</p>

          <?php if (isset($_GET['error'])): ?>
            <div class="error">
              <i class="fas fa-exclamation-triangle"></i>
              <?php 
                if ($_GET['error'] == 1) echo "Erreur lors de l'ajout de la réclamation. Veuillez réessayer.";
                if ($_GET['error'] == 2) echo "Tous les champs sont obligatoires!";
              ?>
            </div>
          <?php endif; ?>

          <?php if (isset($_GET['success'])): ?>
            <div class="success">
              <i class="fas fa-check-circle"></i> Réclamation ajoutée avec succès!
            </div>
          <?php endif; ?>

          <form method="POST" action="../../controllers/ReclamationController.php?action=ajouter">
            <div class="form-group">
              <label for="nom"><i class="fas fa-user"></i> Nom complet *</label>
              <input type="text" id="nom" name="nom" required value="<?= isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : '' ?>">
            </div>

            <div class="form-group">
              <label for="mail"><i class="fas fa-envelope"></i> Email *</label>
              <input type="email" id="mail" name="mail" required value="<?= isset($_POST['mail']) ? htmlspecialchars($_POST['mail']) : '' ?>">
            </div>

            <div class="form-group">
              <label for="tel"><i class="fas fa-phone"></i> Téléphone *</label>
              <input type="tel" id="tel" name="tel" required value="<?= isset($_POST['tel']) ? htmlspecialchars($_POST['tel']) : '' ?>">
            </div>

            <div class="form-group">
              <label for="subject"><i class="fas fa-tag"></i> Sujet *</label>
              <input type="text" id="subject" name="subject" required value="<?= isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : '' ?>">
            </div>

            <div class="form-group">
              <label for="message"><i class="fas fa-comment"></i> Message *</label>
              <textarea id="message" name="message" required placeholder="Décrivez votre réclamation en détail..."><?= isset($_POST['message']) ? htmlspecialchars($_POST['message']) : '' ?></textarea>
            </div>

            <button type="submit" class="submit-button">
              <i class="fas fa-paper-plane"></i> Envoyer la réclamation
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Google Maps -->
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAxEI2cNh7HlKu4FMCs-MP2evK7uqcdY8g"></script>
  <script>
  function initMap() {
      var center = {lat: 35.7773, lng: 10.8262}; // Monastir
      var map = new google.maps.Map(document.getElementById('map'), {
          zoom: 13,
          center: center,
          styles: [
            {
              "featureType": "all",
              "elementType": "geometry",
              "stylers": [{"color": "#f5f5dc"}]
            },
            {
              "featureType": "all",
              "elementType": "labels.text.fill",
              "stylers": [{"color": "#5a4b00"}]
            }
          ]
      });
      var marker = new google.maps.Marker({
          position: center, 
          map: map,
          icon: {
            url: 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent('<svg width="32" height="32" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><path fill="%23FFD700" d="M16 0C10.477 0 6 4.477 6 10c0 10 10 22 10 22s10-12 10-22c0-5.523-4.477-10-10-10zm0 15a5 5 0 1 1 0-10 5 5 0 0 1 0 10z"/></svg>'),
            scaledSize: new google.maps.Size(32, 32)
          }
      });
  }
  initMap();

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
  });
  </script>

</body>
</html>