<?php

include_once "../../models/reclamation.php";
include_once "../../models/reclamationC.php";


// Créer le contrôleur manuellement
class ReclamationController {
    private $reclamationC;

    public function __construct() {
        $this->reclamationC = new ReclamationC();
    }

    public function lister($search = null) {
      // Si un mot de recherche est présent, on filtre
      if ($search) {
          return $this->reclamationC->rechercherParSujet($search);
      }
      // Sinon, on affiche tout
      return $this->reclamationC->afficherReclamations();
  }
}
$search = $_GET['search'] ?? null;
// Utiliser le contrôleur
$controller = new ReclamationController();
$reclamations = $controller->lister();

// Calculer les statistiques
$totalReclamations = count($reclamations);
$reponses = 0;
$enCours = 0;

foreach ($reclamations as $r) {
    if (!empty($r['reponse'])) {
        $reponses++;
    } else {
        $enCours++;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Liste des Réclamations - OccazMarket</title>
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
      --sidebar-width: 280px;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, var(--light-yellow) 0%, #fff7cc 100%);
      color: var(--text-dark);
      overflow-x: hidden;
      animation: fadeBody 1s ease-in-out;
      display: flex;
      min-height: 100vh;
    }

    /* ANIMATIONS DE FOND */
    .background-animations {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -1;
      overflow: hidden;
    }

    .floating-object {
      position: absolute;
      border-radius: 50%;
      background: rgba(249, 231, 159, 0.15);
      animation: floatEnhanced 20s infinite ease-in-out;
      filter: blur(1px);
    }

    .floating-object:nth-child(1) {
      width: 120px;
      height: 120px;
      top: 10%;
      left: 5%;
      animation-delay: 0s;
      background: radial-gradient(circle, rgba(249, 231, 159, 0.3) 0%, rgba(249, 231, 159, 0) 70%);
    }

    .floating-object:nth-child(2) {
      width: 80px;
      height: 80px;
      top: 70%;
      left: 10%;
      animation-delay: 2s;
      background: radial-gradient(circle, rgba(247, 220, 111, 0.25) 0%, rgba(247, 220, 111, 0) 70%);
    }

    .floating-object:nth-child(3) {
      width: 150px;
      height: 150px;
      top: 20%;
      right: 8%;
      animation-delay: 4s;
      background: radial-gradient(circle, rgba(255, 215, 0, 0.2) 0%, rgba(255, 215, 0, 0) 70%);
    }

    .pulse-dots {
      position: absolute;
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--accent-yellow);
      animation: pulseEnhanced 4s infinite ease-in-out;
      box-shadow: 0 0 10px var(--accent-yellow);
    }

    .pulse-dots:nth-child(4) { top: 15%; left: 15%; animation-delay: 0.5s; }
    .pulse-dots:nth-child(5) { top: 80%; left: 25%; animation-delay: 1.5s; }
    .pulse-dots:nth-child(6) { top: 30%; right: 20%; animation-delay: 2.5s; }

    /* SIDEBAR */
    .sidebar {
      width: var(--sidebar-width);
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(15px);
      border-right: 2px solid var(--accent-yellow);
      padding: 30px 0;
      height: 100vh;
      position: fixed;
      left: 0;
      top: 0;
      overflow-y: auto;
      animation: slideInLeft 0.8s ease-out;
      box-shadow: 5px 0 25px rgba(0,0,0,0.1);
    }

    .sidebar-header {
      text-align: center;
      padding: 0 25px 30px;
      border-bottom: 2px solid var(--light-yellow);
      margin-bottom: 25px;
    }

    .sidebar-header img {
      height: 60px;
      width: auto;
      margin-bottom: 15px;
    }

    .sidebar-header h2 {
      font-size: 1.4rem;
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .nav-menu {
      list-style: none;
      padding: 0 20px;
    }

    .nav-item {
      margin-bottom: 8px;
    }

    .nav-link {
      display: flex;
      align-items: center;
      padding: 15px 20px;
      color: var(--text-dark);
      text-decoration: none;
      border-radius: 12px;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .nav-link::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(249, 231, 159, 0.3), transparent);
      transition: left 0.6s;
    }

    .nav-link:hover::before {
      left: 100%;
    }

    .nav-link:hover, .nav-link.active {
      background: var(--gold-gradient);
      color: white;
      transform: translateX(10px);
      box-shadow: 0 8px 20px rgba(255, 215, 0, 0.3);
    }

    .nav-link i {
      width: 25px;
      margin-right: 15px;
      font-size: 1.2rem;
      transition: transform 0.3s ease;
    }

    .nav-link:hover i {
      transform: scale(1.2) rotate(10deg);
    }

    .submenu {
      list-style: none;
      padding-left: 30px;
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.4s ease;
    }

    .submenu.show {
      max-height: 500px;
    }

    .submenu .nav-link {
      padding: 12px 20px;
      font-size: 0.9rem;
      background: rgba(249, 231, 159, 0.1);
    }

    .submenu .nav-link:hover {
      background: var(--gold-gradient);
    }

    /* CONTENT AREA */
    .content {
      flex: 1;
      margin-left: var(--sidebar-width);
      padding: 30px;
      animation: fadeInUp 0.8s ease-out;
    }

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

    @keyframes fadeBody {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes slideInLeft {
      from { opacity: 0; transform: translateX(-100%); }
      to { opacity: 1; transform: translateX(0); }
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideInStagger {
      from { opacity: 0; transform: translateY(30px) rotateX(45deg); }
      to { opacity: 1; transform: translateY(0) rotateX(0); }
    }

    @keyframes floatEnhanced {
      0%, 100% { transform: translateY(0) rotate(0deg) scale(1); opacity: 0.7; }
      25% { transform: translateY(-40px) rotate(90deg) scale(1.1); opacity: 1; }
      50% { transform: translateY(20px) rotate(180deg) scale(0.9); opacity: 0.8; }
      75% { transform: translateY(-20px) rotate(270deg) scale(1.05); opacity: 0.9; }
    }

    @keyframes pulseEnhanced {
      0%, 100% { transform: scale(1); opacity: 0.7; box-shadow: 0 0 10px var(--accent-yellow); }
      25% { transform: scale(1.8); opacity: 0.4; box-shadow: 0 0 20px var(--accent-yellow); }
      50% { transform: scale(1.2); opacity: 0.9; box-shadow: 0 0 15px var(--accent-yellow); }
      75% { transform: scale(1.6); opacity: 0.5; box-shadow: 0 0 25px var(--accent-yellow); }
    }

    @keyframes glowPulse {
      0%, 100% { box-shadow: 0 0 20px rgba(255, 215, 0, 0.3); }
      50% { box-shadow: 0 0 40px rgba(255, 215, 0, 0.6); }
    }

    /* === STATISTICS BOXES === */
    .stats-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
      margin-bottom: 40px;
    }

    .stat-box {
      background: linear-gradient(135deg, #ffffff, #fffdf6);
      border-radius: 20px;
      padding: 30px;
      text-align: center;
      box-shadow: var(--card-shadow);
      border: 2px solid transparent;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .stat-box::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: var(--gold-gradient);
    }

    .stat-box:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }

    .stat-box.total {
      border-color: var(--main-yellow);
    }

    .stat-box.repondues {
      border-color: var(--success-green);
    }

    .stat-box.encours {
      border-color: var(--accent-yellow);
    }

    .stat-icon {
      font-size: 2.5rem;
      margin-bottom: 15px;
      display: block;
    }

    .stat-box.total .stat-icon {
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .stat-box.repondues .stat-icon {
      color: var(--success-green);
    }

    .stat-box.encours .stat-icon {
      color: var(--accent-yellow);
    }

    .stat-number {
      font-size: 2.5rem;
      font-weight: 700;
      margin: 10px 0;
      display: block;
    }

    .stat-box.total .stat-number {
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .stat-box.repondues .stat-number {
      color: var(--success-green);
    }

    .stat-box.encours .stat-number {
      color: var(--accent-yellow);
    }

    .stat-label {
      font-size: 1rem;
      font-weight: 600;
      color: var(--text-dark);
      text-transform: uppercase;
      letter-spacing: 1px;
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

    /* === TABLEAU MODERNISÉ === */
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: var(--card-shadow);
      animation: slideInUp 0.6s ease-out;
    }

    th, td {
      padding: 15px;
      border-bottom: 1px solid #e0e0e0;
      vertical-align: top;
    }

    th {
      background: linear-gradient(135deg, var(--main-yellow), var(--accent-yellow));
      color: var(--text-dark);
      font-weight: 600;
      text-align: left;
    }

    tr {
      background: linear-gradient(135deg, #ffffff, #fffdf6);
      transition: all 0.3s ease;
    }

    tr:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      background: linear-gradient(135deg, #fffdf6, #fff9e6);
    }

    /* === CHAMP MESSAGE RÉDUIT === */
    .message-cell {
      max-width: 150px;
      word-wrap: break-word;
    }

    .message-content {
      max-height: 80px;
      overflow: hidden;
      position: relative;
      line-height: 1.4;
    }

    .message-content.expandable {
      cursor: pointer;
    }

    .message-content.expandable::after {
      content: '... Lire plus';
      position: absolute;
      bottom: 0;
      right: 0;
      background: linear-gradient(90deg, transparent, var(--light-yellow) 50%);
      padding-left: 20px;
      font-size: 0.8em;
      color: var(--accent-yellow);
      font-weight: 600;
    }

    .message-content.expanded {
      max-height: none;
    }

    .message-content.expanded::after {
      content: '... Réduire';
      position: static;
      background: none;
      padding-left: 0;
      display: block;
      margin-top: 5px;
      color: var(--accent-yellow);
    }

    textarea {
      width: 100%;
      min-height: 80px;
      border: 2px solid var(--accent-yellow);
      border-radius: 10px;
      padding: 12px;
      font-family: inherit;
      font-size: 14px;
      transition: all 0.3s ease;
      background: rgba(255, 255, 255, 0.9);
    }

    textarea:focus {
      outline: none;
      border-color: #f7d774;
      box-shadow: 0 0 15px rgba(249, 231, 159, 0.6);
      transform: translateY(-2px);
    }

    button {
      background: var(--gold-gradient);
      color: var(--text-dark);
      border: none;
      padding: 10px 16px;
      border-radius: 10px;
      cursor: pointer;
      margin-top: 5px;
      transition: all 0.3s ease;
      font-weight: 600;
      box-shadow: 0 4px 12px rgba(255, 215, 0, 0.3);
      display: flex;
      align-items: center;
      gap: 8px;
    }

    button:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 20px rgba(255, 215, 0, 0.4);
    }

    .delete-button {
      background: linear-gradient(135deg, var(--danger-red), #ff5252);
      color: white;
      box-shadow: 0 4px 12px rgba(255, 107, 107, 0.3);
    }

    .delete-button:hover {
      box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
    }

    .add-button {
      display: inline-block;
      background: var(--gold-gradient);
      color: var(--text-dark);
      padding: 12px 24px;
      border-radius: 12px;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(255, 215, 0, 0.3);
      margin-bottom: 20px;
    }

    .add-button:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 20px rgba(255, 215, 0, 0.4);
    }

    .export-button {
      display: inline-block;
      background: linear-gradient(135deg, #667eea, #764ba2);
      color: white;
      padding: 12px 24px;
      border-radius: 12px;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
      margin-bottom: 20px;
      margin-right: 15px;
    }

    .export-button:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    /* BOUTON MENU MOBILE */
    .mobile-menu-btn {
      display: none;
      position: fixed;
      top: 20px;
      left: 20px;
      z-index: 1001;
      background: var(--gold-gradient);
      border: none;
      padding: 10px 15px;
      border-radius: 8px;
      color: white;
      font-size: 1.2rem;
      cursor: pointer;
      box-shadow: 0 4px 12px rgba(255, 215, 0, 0.4);
    }

    /* RESPONSIVE */
    @media (max-width: 1024px) {
      .charts-grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
        z-index: 1000;
      }
      
      .sidebar.mobile-open {
        transform: translateX(0);
      }
      
      .content {
        margin-left: 0;
      }
      
      .mobile-menu-btn {
        display: block;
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
      
      table {
        display: block;
        overflow-x: auto;
      }
      
      .stats-container {
        grid-template-columns: 1fr;
        gap: 15px;
      }

      .stat-box {
        padding: 20px;
      }

      .stat-number {
        font-size: 2rem;
      }

      .message-cell {
        max-width: 150px;
      }
    }
  </style>
</head>
<body>

  <!-- ANIMATIONS DE FOND -->
  <div class="background-animations">
    <div class="floating-object"></div>
    <div class="floating-object"></div>
    <div class="floating-object"></div>
    <div class="pulse-dots"></div>
    <div class="pulse-dots"></div>
    <div class="pulse-dots"></div>
  </div>

  <!-- BOUTON MENU MOBILE -->
  <button class="mobile-menu-btn" onclick="toggleSidebar()">
    <i class="fas fa-bars"></i>
  </button>

  <!-- SIDEBAR -->
  <div class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <img src="../../assets/images/logoo.png" alt="Logo ReUseMe">
      <h2>Admin Dashboard</h2>
    </div>
    
    <ul class="nav-menu">
      <li class="nav-item">
        <a href="dashboard.php" class="nav-link" onclick="setActive(this)">
          <i class="fas fa-tachometer-alt"></i>
          <span>Tableau de Bord</span>
        </a>
      </li>
      
      <li class="nav-item">
        <a href="../front end/admin.php" class="nav-link" onclick="setActive(this)">
          <i class="fas fa-users"></i>
          <span>Gestion des Utilisateurs</span>
        </a>
      </li>
      
      <li class="nav-item">
        <a href="liste_reclamation.php" class="nav-link active" onclick="setActive(this)">
          <i class="fas fa-exclamation-circle"></i>
          <span>Gestion des Réclamations</span>
        </a>
      </li>
      
      <li class="nav-item">
        <a href="#" class="nav-link" onclick="toggleSubmenu(this)">
          <i class="fas fa-box"></i>
          <span>Gestion des Produits</span>
          <i class="fas fa-chevron-down ml-auto"></i>
        </a>
        <ul class="submenu">
          <li><a href="view_accessoires.php" class="nav-link">Gestion des Accessoires</a></li>
          <li><a href="view_vetement.php" class="nav-link">Gestion des Vêtements</a></li>
          <li><a href="view_electronique.php" class="nav-link">Gestion des Électroniques</a></li>
        </ul>
      </li>
      
      <li class="nav-item">
        <a href="#" class="nav-link" onclick="toggleSubmenu(this)">
          <i class="fas fa-shopping-cart"></i>
          <span>Gestion des Panier</span>
          <i class="fas fa-chevron-down ml-auto"></i>
        </a>
        <ul class="submenu">
          <li><a href="backend.php" class="nav-link">Gestion des Paiements</a></li>
          <li><a href="backendCartItem.php" class="nav-link">Gestion des CartItems</a></li>
          <li><a href="backendCart.php" class="nav-link">Gestion des Carts</a></li>
        </ul>
      </li>
      
      <li class="nav-item">
        <a href="#" class="nav-link" onclick="setActive(this)">
          <i class="fas fa-comments"></i>
          <span>Gestion des Forums</span>
        </a>
      </li>
      
      <li class="nav-item">
        <a href="../front end/signup.php" class="nav-link" onclick="setActive(this)">
          <i class="fas fa-sign-out-alt"></i>
          <span>Déconnexion</span>
        </a>
      </li>
    </ul>
  </div>

  <!-- CONTENU PRINCIPAL -->
  <div class="content">
    <div class="container">
      <!-- TITRE MODERNISÉ -->
      <div class="main-title">
        <div class="title-wrapper">
          <h1>Liste des Réclamations</h1>
          <i class="fas fa-exclamation-circle title-icon"></i>
        </div>
        <div class="title-decoration"></div>
      </div>

      <!-- BOÎTES DE STATISTIQUES -->
      <div class="stats-container">
        <div class="stat-box total">
          <i class="fas fa-clipboard-list stat-icon"></i>
          <span class="stat-number"><?= $totalReclamations ?></span>
          <span class="stat-label">Total des Réclamations</span>
        </div>
        
        <div class="stat-box repondues">
          <i class="fas fa-check-circle stat-icon"></i>
          <span class="stat-number"><?= $reponses ?></span>
          <span class="stat-label">Réponses Envoyées</span>
        </div>
        
        <div class="stat-box encours">
          <i class="fas fa-clock stat-icon"></i>
          <span class="stat-number"><?= $enCours ?></span>
          <span class="stat-label">En Attente de Réponse</span>
        </div>
      </div>

      <!-- RECHERCHE ET BOUTON EXCEL -->
      <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap; margin-bottom: 20px;">
        <a href="export_reclamations.php" class="export-button">
          <i class="fas fa-file-export"></i> Exporter Excel
        </a>

        <form method="GET" style="flex: 1; display: flex;">
          <input type="text" name="search" placeholder="Rechercher par sujet..." value="<?= htmlspecialchars($search ?? '') ?>" style="
            padding: 12px 16px;
            border-radius: 12px;
            border: 2px solid var(--accent-yellow);
            outline: none;
            font-size: 14px;
            flex: 1;
          ">
          <button type="submit" style="
            margin-left: 10px;
            padding: 10px 16px;
            border-radius: 10px;
            border: none;
            background: var(--gold-gradient);
            color: var(--text-dark);
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
          ">
            <i class="fas fa-search"></i> Rechercher
          </button>
        </form>
      </div>

      <!-- ✅ Messages de retour -->
      <?php if (isset($_GET['success'])): ?>
        <div class="success">
          <i class="fas fa-check-circle"></i> Réclamation ajoutée avec succès!
        </div>
      <?php endif; ?>
      <?php if (isset($_GET['reponse_success'])): ?>
        <div class="success">
          <i class="fas fa-check-circle"></i> Réponse envoyée avec succès!
        </div>
      <?php endif; ?>
      <?php if (isset($_GET['reponse_error'])): ?>
        <div class="error">
          <i class="fas fa-exclamation-triangle"></i> Erreur lors de l'envoi de la réponse.
        </div>
      <?php endif; ?>
      <?php if (isset($_GET['delete_success'])): ?>
        <div class="success">
          <i class="fas fa-check-circle"></i> Réclamation supprimée avec succès!
        </div>
      <?php endif; ?>
      <?php if (isset($_GET['delete_error'])): ?>
        <div class="error">
          <i class="fas fa-exclamation-triangle"></i> Erreur lors de la suppression de la réclamation.
        </div>
      <?php endif; ?>

      <?php if (empty($reclamations)): ?>
        <p style="text-align: center; padding: 40px; font-size: 1.1rem; color: var(--text-dark);">
          Aucune réclamation trouvée.
        </p>
      <?php else: ?>
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Nom</th>
              <th>Email</th>
              <th>Téléphone</th>
              <th>Sujet</th>
              <th>Message</th>
              <th>Réponse (Admin)</th>
              <th>Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($reclamations as $r): ?>
            <tr>
              <td><?= htmlspecialchars($r['id']) ?></td>
              <td><?= htmlspecialchars($r['nom']) ?></td>
              <td><?= htmlspecialchars($r['mail']) ?></td>
              <td><?= htmlspecialchars($r['tel']) ?></td>
              <td><?= htmlspecialchars($r['subject']) ?></td>
              <td class="message-cell">
                <div class="message-content expandable" onclick="toggleMessage(this)">
                  <?= htmlspecialchars($r['message']) ?>
                </div>
              </td>
              <td>
                <?php if (empty($r['reponse'])): ?>
                  <form action="../../controllers/ReclamationController.php?action=repondre" method="POST">
                    <input type="hidden" name="id" value="<?= $r['id']; ?>">
                    <textarea name="reponse" placeholder="Écrire la réponse..."><?= htmlspecialchars($r['reponse'] ?? '') ?></textarea>
                    <button type="submit">
                      <i class="fas fa-paper-plane"></i> Envoyer la réponse
                    </button>
                  </form>
                <?php else: ?>
                  <div style="background: rgba(249, 231, 159, 0.2); padding: 12px; border-radius: 10px; border: 1px solid var(--accent-yellow);">
                    <?= htmlspecialchars($r['reponse']) ?>
                  </div>
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($r['date_creation']) ?></td>
              <td>
                <form method="GET" action="../../controllers/ReclamationController.php" 
                  onsubmit="return confirm('Voulez-vous vraiment supprimer cette réclamation ?');">
                  <input type="hidden" name="action" value="supprimer">
                  <input type="hidden" name="id" value="<?= $r['id'] ?>">
                  <button type="submit" class="delete-button">
                    <i class="fas fa-trash"></i> Supprimer
                  </button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>

  <script>
    // Gestion du sidebar
    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      sidebar.classList.toggle('mobile-open');
    }

    function setActive(element) {
      document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('active');
      });
      element.classList.add('active');
    }

    function toggleSubmenu(element) {
      const submenu = element.nextElementSibling;
      submenu.classList.toggle('show');
      
      const icon = element.querySelector('.fa-chevron-down');
      icon.style.transform = submenu.classList.contains('show') ? 'rotate(180deg)' : 'rotate(0)';
    }

    // Fonction pour développer/réduire les messages
    function toggleMessage(element) {
      element.classList.toggle('expanded');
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
    });
  </script>
  
</body>
</html>