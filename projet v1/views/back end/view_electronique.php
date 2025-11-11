<?php
// ===============================
//   Vue : view_electronique.php
// ===============================

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Initialisation du contrôleur
try {
    require_once '../../controllers/electroniqueC.php';
    $electroniqueController = new electroniqueC();
    
    // Récupération des produits électroniques avec recherche si applicable
    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $electroniques = $electroniqueController->rechercherElectroniques($_GET['search']);
        $searchTerm = $_GET['search'];
    } else {
        $electroniques = $electroniqueController->afficherElectronique();
        $searchTerm = '';
    }
} catch (Exception $e) {
    die('Erreur lors du chargement des produits électroniques : ' . $e->getMessage());
}

// Gestion des messages
$success_message = $_SESSION['success'] ?? '';
$error_message = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Produits Électroniques - ReUseMe</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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

        .main-container {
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

        .main-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .main-title h1 {
            font-size: 2.3rem;
            font-weight: 700;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* --- Barre de recherche --- */
        .search-container {
            display: flex;
            justify-content: center;
            margin: 30px 0;
        }

        .search-form {
            display: flex;
            gap: 10px;
            max-width: 500px;
            width: 100%;
        }

        .search-input {
            flex: 1;
            padding: 12px 20px;
            border: 2px solid var(--accent-yellow);
            border-radius: 25px;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.9);
            transition: all 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.3);
            background: white;
        }

        .search-btn {
            padding: 12px 25px;
            background: var(--gold-gradient);
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
        }

        .reset-search {
            display: inline-block;
            margin-left: 15px;
            color: var(--accent-yellow);
            font-weight: 500;
            text-decoration: underline;
        }

        .search-results-info {
            text-align: center;
            margin: 20px 0;
            padding: 15px;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 15px;
            box-shadow: var(--card-shadow);
        }

        .search-results-info h3 {
            color: var(--text-dark);
            margin: 0;
            font-size: 1.1rem;
        }

        .search-results-info .search-term {
            color: var(--accent-yellow);
            font-weight: 600;
        }

        /* --- Cartes produit --- */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .product-card {
            background: rgba(255,255,255,0.95);
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            border: 2px solid var(--main-yellow);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(255, 215, 0, 0.25);
        }

        .product-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .product-info {
            padding: 20px;
        }

        .product-title {
            font-weight:600;
            font-size: 1.2rem;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .product-description {
            color: #7a6a00;
            font-size: 0.95rem;
            min-height: 50px;
            margin-bottom: 15px;
        }

        .product-details {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom: 12px;
        }

        .product-price {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--accent-yellow);
        }

        .product-state {
            background: var(--gold-gradient);
            color:white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
        }

        .actions {
            display:flex;
            gap: 10px;
        }

        .btn {
            flex: 1;
            padding: 8px 12px;
            border:none;
            border-radius:10px;
            cursor:pointer;
            transition:0.3s;
            font-size:0.9rem;
            font-weight:500;
        }

        .btn-edit {
            background: linear-gradient(135deg, var(--accent-yellow), #FFA500);
            color:white;
        }
        .btn-edit:hover { transform:translateY(-2px); }

        .btn-delete {
            background: linear-gradient(135deg, var(--danger-red), #ff5252);
            color:white;
        }
        .btn-delete:hover { transform:translateY(-2px); }

        .add-product-btn {
            display:block;
            width:250px;
            margin:30px auto;
            background: var(--gold-gradient);
            color:white;
            text-align:center;
            padding:12px 20px;
            border-radius:30px;
            font-weight:600;
            transition:0.3s;
        }

        .add-product-btn:hover {
            transform:scale(1.05);
            box-shadow:0 5px 15px rgba(255, 215, 0, 0.3);
        }

        .alert {
            padding: 12px;
            border-radius: 10px;
            margin: 20px auto;
            text-align:center;
            width: fit-content;
            min-width: 300px;
            font-weight: 500;
        }

        .alert-success {
            background: #E8F5E9;
            color: #2E7D32;
            border: 1px solid #C8E6C9;
        }

        .alert-error {
            background: #FFEBEE;
            color: #C62828;
            border: 1px solid #FFCDD2;
        }

        .empty-message {
            text-align: center;
            color: var(--text-dark);
            background: rgba(255,255,255,0.8);
            padding: 50px 20px;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
        }

        footer {
            text-align:center;
            padding:20px;
            color: var(--accent-yellow);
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

            .main-container {
                margin: 20px auto;
                padding: 25px;
            }
            
            .main-title h1 {
                font-size: 2rem;
            }
            
            .products-grid {
                grid-template-columns: 1fr;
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
        <a href="#" class="nav-link active" onclick="toggleSubmenu(this)">
          <i class="fas fa-box"></i>
          <span>Gestion des Produits</span>
          <i class="fas fa-chevron-down ml-auto"></i>
        </a>
        <ul class="submenu">
          <li><a href="view_accessoires.php" class="nav-link">Gestion des Accessoires</a></li>
          <li><a href="view_vetement.php" class="nav-link">Gestion des Vêtements</a></li>
          <li><a href="view_electronique.php" class="nav-link active">Gestion des Électroniques</a></li>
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
    <div class="main-container">
      <div class="main-title">
        <h1>📱 Produits Électroniques</h1>
      </div>

      <?php if ($success_message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success_message) ?></div>
      <?php endif; ?>

      <?php if ($error_message): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error_message) ?></div>
      <?php endif; ?>

      <!-- Barre de recherche -->
      <div class="search-container">
        <form method="GET" action="" class="search-form">
          <input type="text" 
                 name="search" 
                 placeholder="🔍 Rechercher un produit électronique par nom, description ou état..." 
                 value="<?= htmlspecialchars($searchTerm) ?>"
                 class="search-input">
          <button type="submit" class="search-btn">Rechercher</button>
        </form>
      </div>

      <?php if (!empty($searchTerm)): ?>
        <div class="search-results-info">
          <h3>
            Résultats de la recherche pour : "<span class="search-term"><?= htmlspecialchars($searchTerm) ?></span>"
            <a href="?" class="reset-search">Afficher tous les produits</a>
          </h3>
        </div>
      <?php endif; ?>

      <a href="add-electronique.php" class="add-product-btn"><i class="fas fa-plus"></i> Ajouter un produit électronique</a>

      <div class="products-grid">
        <?php if (empty($electroniques)): ?>
          <div class="empty-message">
            <?php if (!empty($searchTerm)): ?>
              <p>🔍 Aucun produit électronique trouvé pour "<strong><?= htmlspecialchars($searchTerm) ?></strong>"</p>
              <p>Essayez avec d'autres termes de recherche ou <a href="?">affichez tous les produits</a></p>
            <?php else: ?>
              <p>📭 Aucun produit électronique disponible pour le moment.</p>
              <p>Ajoutez votre premier produit électronique pour commencer !</p>
            <?php endif; ?>
          </div>
        <?php else: ?>
          <?php foreach ($electroniques as $electronique): ?>
            <div class="product-card">
              <img src="<?= htmlspecialchars($electronique->getImageUrl() ?: 'https://via.placeholder.com/300x200/f9e79f/5a4b00?text=Électronique') ?>" alt="Image" class="product-image">
              <div class="product-info">
                <div class="product-title"><?= htmlspecialchars($electronique->getNom()) ?></div>
                <p class="product-description">
                  <?= htmlspecialchars(strlen($electronique->getDescription()) > 80 ? substr($electronique->getDescription(), 0, 80) . '...' : $electronique->getDescription()) ?>
                </p>
                <div class="product-details">
                  <div class="product-price"><?= number_format($electronique->getPrix(), 2, ',', ' ') ?> DNT</div>
                  <div class="product-state"><?= htmlspecialchars($electronique->getEtat()) ?></div>
                </div>
                <div class="actions">
                  <a href="edit-electronique.php?id=<?= $electronique->getIdProduit(); ?>" class="btn btn-edit"><i class="fas fa-pen"></i> Modifier</a>
                  <a href="delete-electronique.php?id=<?= $electronique->getIdProduit(); ?>&confirm=yes" class="btn btn-delete" onclick="return confirm('Supprimer ce produit électronique ?');">
                    <i class="fas fa-trash"></i> Supprimer
                  </a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <footer>
        <p>© 2025 ReUseMe — Tous droits réservés.</p>
      </footer>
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
  </script>

</body>
</html>