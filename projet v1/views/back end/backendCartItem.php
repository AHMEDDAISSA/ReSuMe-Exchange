<?php
require_once __DIR__ . '/../../bd.php'; 

try {
    $pdo = Bd::getConnexion(); // connexion à la base
} catch (Exception $e) {
    die('Erreur de connexion : ' . $e->getMessage());
}

// Récupérer tous les cart_items avec leur cartId
$query = "SELECT * FROM cart_item ORDER BY idItem DESC";
$stmt = $pdo->query($query);
$cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Gestion des Articles du Panier</title>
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
            max-width: 1000px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            border: 2px solid var(--main-yellow);
            animation: fadeInUp 0.8s ease-out;
        }

        @keyframes fadeBody {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* STYLE DU TITRE IDENTIQUE */
        .main-title {
            text-align: center;
            margin-bottom: 50px;
            position: relative;
            padding: 20px 0;
        }

        .title-wrapper {
            display: inline-block;
            position: relative;
        }

        .main-title h1 {
            font-size: 2.8rem;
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

        .title-decoration::before,
        .title-decoration::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 12px;
            height: 12px;
            background: var(--gold-gradient);
            border-radius: 50%;
            transform: translateY(-50%);
        }

        .title-decoration::before {
            left: -20px;
            animation: bounce 2s ease-in-out infinite;
        }

        .title-decoration::after {
            right: -20px;
            animation: bounce 2s ease-in-out infinite reverse;
        }

        .title-subtext {
            font-size: 1rem;
            color: #7a6a00;
            margin-top: 10px;
            font-weight: 500;
            opacity: 0.8;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* Animations spécifiques au titre */
        @keyframes titleGlow {
            0% {
                text-shadow: 0 4px 8px rgba(0,0,0,0.1);
            }
            100% {
                text-shadow: 0 6px 20px rgba(255, 215, 0, 0.3);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-10px) rotate(10deg);
            }
        }

        @keyframes widthPulse {
            0%, 100% {
                width: 200px;
            }
            50% {
                width: 220px;
            }
        }

        @keyframes bounce {
            0%, 100% {
                transform: translateY(-50%) scale(1);
            }
            50% {
                transform: translateY(-50%) scale(1.2);
            }
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: linear-gradient(135deg, #ffffff, #fffdf6);
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            box-shadow: var(--card-shadow);
            border: 2px solid transparent;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            animation: slideInUp 0.6s ease-out;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--main-yellow), var(--accent-yellow));
        }

        .stat-card:nth-child(1) {
            animation-delay: 0.1s;
        }

        .stat-card:nth-child(2) {
            animation-delay: 0.2s;
        }

        .stat-card:nth-child(3) {
            animation-delay: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            border-color: var(--accent-yellow);
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            display: block;
            animation: bounceIn 1s ease-out;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--text-dark);
            display: block;
            margin: 10px 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
            animation: countUp 1.5s ease-out;
        }

        .stat-label {
            font-size: 1rem;
            color: #7a6a00;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .stat-progress {
            height: 6px;
            background: #f0f0f0;
            border-radius: 3px;
            margin-top: 15px;
            overflow: hidden;
        }

        .stat-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--main-yellow), var(--accent-yellow));
            border-radius: 3px;
            transition: width 1.5s ease-in-out;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(249, 231, 159, 0.2);
            animation: slideIn 0.6s ease-out;
        }

        table th, table td {
            padding: 15px 18px;
            border: none;
            text-align: left;
            transition: background 0.3s ease, transform 0.3s ease;
        }

        table th {
            background: linear-gradient(135deg, var(--main-yellow), var(--accent-yellow));
            color: #5a4b00;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        table tr:nth-child(even) {
            background-color: #fffdf5;
        }

        table tr:hover {
            background-color: #fff6d2;
            transform: scale(1.01);
            box-shadow: 0 4px 12px rgba(249, 231, 159, 0.25);
        }

        .btn {
            border: none;
            padding: 10px 18px;
            border-radius: 10px;
            cursor: pointer;
            color: #5a4b00;
            background: linear-gradient(135deg, var(--main-yellow), var(--accent-yellow));
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 0.85rem;
            box-shadow: 0 4px 12px rgba(249, 231, 159, 0.4);
            position: relative;
            overflow: hidden;
            margin: 2px;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 18px rgba(249, 231, 159, 0.6);
        }

        .delete-btn {
            background: linear-gradient(135deg, #ffb3b3, #ff8080);
            color: white;
        }

        .edit-btn {
            background: linear-gradient(135deg, #ffe082, #ffd54f);
        }

        .validate-btn {
            background: linear-gradient(135deg, #a5d6a7, #81c784);
            color: white;
        }

        .save-btn {
            background: linear-gradient(135deg, #a5d6a7, #81c784);
        }

        .cancel-btn {
            background: linear-gradient(135deg, #e0e0e0, #bdbdbd);
        }

        .edit-form-container {
            background: linear-gradient(135deg, #fff9e6, #fffaf0);
            border-radius: 15px;
            padding: 20px;
            margin: 10px 0;
            border-left: 4px solid var(--accent-yellow);
            animation: slideDown 0.4s ease-out;
        }

        label {
            font-weight: 500;
            color: var(--text-dark);
        }

        input[type="text"], input[type="number"] {
            padding: 10px 14px;
            border: 2px solid var(--accent-yellow);
            border-radius: 10px;
            background: white;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }

        input[type="text"]:focus, input[type="number"]:focus {
            outline: none;
            border-color: #f7d774;
            box-shadow: 0 0 10px rgba(249, 231, 159, 0.6);
        }

        .status-validated {
            color: #2e7d32;
            font-weight: 600;
        }

        .status-pending {
            color: #f57c00;
            font-weight: 600;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        /* ANIMATIONS */
        @keyframes fadeBody {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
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

        /* Animations générales */
        @keyframes slideIn {
            from { 
                opacity: 0; 
                transform: translateX(-30px); 
            }
            to { 
                opacity: 1; 
                transform: translateX(0); 
            }
        }

        @keyframes slideDown {
            from { 
                opacity: 0; 
                transform: translateY(-20px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3);
            }
            50% {
                opacity: 1;
                transform: scale(1.05);
            }
            70% {
                transform: scale(0.9);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes countUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
            100% {
                transform: scale(1);
            }
        }

        .pulse {
            animation: pulse 2s infinite;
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
            }

            .main-title h1 {
                font-size: 2.2rem;
            }
            
            .title-icon {
                font-size: 1.5rem;
                right: -30px;
                top: -10px;
            }
            
            .title-decoration {
                width: 150px;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .stat-card {
                padding: 20px;
            }
            
            .stat-number {
                font-size: 2.5rem;
            }
            
            .actions {
                flex-direction: column;
                align-items: center;
            }
            
            input[type="number"] {
                width: 80px;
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
        <a href="liste_reclamation.php" class="nav-link" onclick="setActive(this)">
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
        <a href="#" class="nav-link active" onclick="toggleSubmenu(this)">
          <i class="fas fa-shopping-cart"></i>
          <span>Gestion des Panier</span>
          <i class="fas fa-chevron-down ml-auto"></i>
        </a>
        <ul class="submenu">
          <li><a href="backend.php" class="nav-link">Gestion des Paiements</a></li>
          <li><a href="backendCartItem.php" class="nav-link active">Gestion des CartItems</a></li>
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
      <!-- TITRE AVEC STYLE IDENTIQUE -->
      <div class="main-title">
        <div class="title-wrapper">
          <h1>Gestion des Articles du Panier</h1>
          <i class="fas fa-shopping-basket title-icon"></i>
        </div>
        <div class="title-decoration"></div>
        <div class="title-subtext">Tableau de bord administratif</div>
      </div>

      <!-- Section des statistiques identique -->
      <div class="stats-container">
        <div class="stat-card">
          <i class="fas fa-boxes stat-icon" style="color: #f7dc6f;"></i>
          <span class="stat-number"><?= count($cartItems) ?></span>
          <span class="stat-label">Total Articles</span>
          <div class="stat-progress">
            <div class="stat-progress-bar" style="width: 100%"></div>
          </div>
        </div>
        
        <div class="stat-card">
          <i class="fas fa-shopping-cart stat-icon pulse" style="color: #81c784;"></i>
          <span class="stat-number"><?= count(array_unique(array_column($cartItems, 'cartId'))) ?></span>
          <span class="stat-label">Paniers Actifs</span>
          <div class="stat-progress">
            <div class="stat-progress-bar" style="width: 100%"></div>
          </div>
        </div>
        
        <div class="stat-card">
          <i class="fas fa-cube stat-icon" style="color: #ffb74d;"></i>
          <span class="stat-number"><?= count(array_unique(array_column($cartItems, 'product'))) ?></span>
          <span class="stat-label">Produits Uniques</span>
          <div class="stat-progress">
            <div class="stat-progress-bar" style="width: 100%"></div>
          </div>
        </div>
      </div>

      <table>
        <thead>
          <tr>
            <th>ID Article</th>
            <th>ID Panier</th>
            <th>Produit</th>
            <th>Quantité</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($cartItems) > 0): ?>
            <?php foreach ($cartItems as $item): ?>
            <tr>
              <td><?= htmlspecialchars($item['idItem']) ?></td>
              <td><?= htmlspecialchars($item['cartId']) ?></td>
              <td><?= htmlspecialchars($item['product']) ?></td>
              <td><?= htmlspecialchars($item['quantity']) ?></td>
              <td>
                <div class="actions">
                  <!-- Formulaire pour supprimer l'article -->
                  <form method="POST" action="../../controllers/deleteCartItem.php" style="display:inline;">
                    <input type="hidden" name="idItem" value="<?= htmlspecialchars($item['idItem']) ?>">
                    <button type="submit" class="btn delete-btn" onclick="return confirm('Voulez-vous vraiment supprimer cet article ?')">
                      <i class="fas fa-trash"></i> Supprimer
                    </button>
                  </form>

                  <!-- Formulaire pour modifier la quantité -->
                  <form method="POST" action="../../controllers/updateCartItem.php" style="display:inline;">
                    <input type="hidden" name="idItem" value="<?= htmlspecialchars($item['idItem']) ?>">
                    <input type="number" name="quantity" value="<?= htmlspecialchars($item['quantity']) ?>" min="1" style="width:80px;">
                    <button type="submit" class="btn edit-btn">
                      <i class="fas fa-edit"></i> Modifier
                    </button>
                  </form>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="5" style="text-align:center;">🌼 Aucun article trouvé</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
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

    // Animation au chargement de la page
    document.addEventListener('DOMContentLoaded', function() {
      const statNumbers = document.querySelectorAll('.stat-number');
      statNumbers.forEach((number, index) => {
        setTimeout(() => {
          number.style.animation = 'countUp 1.5s ease-out';
        }, index * 200);
      });
    });
  </script>

</body>
</html>