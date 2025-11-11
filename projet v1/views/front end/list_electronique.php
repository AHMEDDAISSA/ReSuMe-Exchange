<?php
// ===============================
//   Vue : list_electronique.php (Front Client)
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
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Électronique - ReUseMe</title>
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
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, var(--light-yellow) 0%, #fff7cc 100%);
            color: var(--text-dark);
            overflow-x: hidden;
            animation: fadeBody 1s ease-in-out;
            position: relative;
            min-height: 100vh;
        }

        /* Animations de fond */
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
            animation: float 15s infinite ease-in-out;
        }

        .floating-object:nth-child(1) {
            width: 120px;
            height: 120px;
            top: 10%;
            left: 5%;
            animation-delay: 0s;
            background: radial-gradient(circle, rgba(249, 231, 159, 0.2) 0%, rgba(249, 231, 159, 0) 70%);
        }

        .floating-object:nth-child(2) {
            width: 80px;
            height: 80px;
            top: 70%;
            left: 10%;
            animation-delay: 2s;
            background: radial-gradient(circle, rgba(247, 220, 111, 0.15) 0%, rgba(247, 220, 111, 0) 70%);
        }

        .floating-object:nth-child(3) {
            width: 150px;
            height: 150px;
            top: 20%;
            right: 8%;
            animation-delay: 4s;
            background: radial-gradient(circle, rgba(255, 215, 0, 0.1) 0%, rgba(255, 215, 0, 0) 70%);
        }

        .floating-object:nth-child(4) {
            width: 100px;
            height: 100px;
            top: 60%;
            right: 15%;
            animation-delay: 6s;
            background: radial-gradient(circle, rgba(255, 165, 0, 0.12) 0%, rgba(255, 165, 0, 0) 70%);
        }

        .floating-object:nth-child(5) {
            width: 60px;
            height: 60px;
            top: 40%;
            left: 20%;
            animation-delay: 8s;
            background: radial-gradient(circle, rgba(252, 243, 207, 0.2) 0%, rgba(252, 243, 207, 0) 70%);
        }

        .pulse-dots {
            position: absolute;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--accent-yellow);
            animation: pulse 3s infinite ease-in-out;
        }

        .pulse-dots:nth-child(6) {
            top: 15%;
            left: 15%;
            animation-delay: 0.5s;
        }

        .pulse-dots:nth-child(7) {
            top: 80%;
            left: 25%;
            animation-delay: 1.5s;
        }

        .pulse-dots:nth-child(8) {
            top: 30%;
            right: 20%;
            animation-delay: 2.5s;
        }

        .pulse-dots:nth-child(9) {
            top: 75%;
            right: 10%;
            animation-delay: 3.5s;
        }

        .pulse-dots:nth-child(10) {
            top: 50%;
            left: 10%;
            animation-delay: 4.5s;
        }

        .wave-animation {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100px;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23f9e79f" fill-opacity="0.1" d="M0,160L48,176C96,192,192,224,288,213.3C384,203,480,149,576,138.7C672,128,768,160,864,165.3C960,171,1056,149,1152,138.7C1248,128,1344,128,1392,128L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            animation: wave 20s linear infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            33% {
                transform: translateY(-30px) rotate(120deg);
            }
            66% {
                transform: translateY(15px) rotate(240deg);
            }
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                opacity: 0.7;
            }
            50% {
                transform: scale(1.5);
                opacity: 0.3;
            }
        }

        @keyframes wave {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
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

        /* === CONTENU PRINCIPAL === */
        .main-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .content-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            padding: 30px;
            border: 2px solid var(--accent-yellow);
            animation: fadeInUp 0.8s ease-out;
        }

        .main-title {
            text-align: center;
            margin-bottom: 30px;
        }

        .main-title h1 {
            font-size: 2.5rem;
            font-weight: 700;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* --- Barre de recherche --- */
        .search-bar {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
        }

        .search-bar input,
        .search-bar select {
            padding: 12px 15px;
            border: 2px solid var(--main-yellow);
            border-radius: 12px;
            font-size: 14px;
            outline: none;
            background: rgba(255, 255, 255, 0.9);
            transition: all 0.3s ease;
        }

        .search-bar input:focus,
        .search-bar select:focus {
            border-color: var(--accent-yellow);
            box-shadow: 0 0 0 3px rgba(249, 231, 159, 0.3);
        }

        .search-bar button {
            background: var(--gold-gradient);
            color: var(--text-dark);
            border: none;
            border-radius: 12px;
            padding: 12px 20px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-bar button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255, 215, 0, 0.4);
        }

        /* --- Grille produits --- */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .product-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            border: 2px solid var(--main-yellow);
            overflow: hidden;
            transition: all 0.3s ease;
            animation: fadeInUp 0.6s ease-out;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(255, 215, 0, 0.25);
        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .product-card:hover .product-image {
            transform: scale(1.05);
        }

        .product-info {
            padding: 20px;
        }

        .product-title {
            font-weight: 600;
            font-size: 1.2rem;
            color: var(--text-dark);
            margin-bottom: 10px;
        }

        .product-description {
            color: #7a6a00;
            font-size: 0.9rem;
            line-height: 1.5;
            margin-bottom: 15px;
            min-height: 60px;
        }

        .product-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .product-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-dark);
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .product-state {
            background: var(--gold-gradient);
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .product-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 500;
            text-align: center;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary {
            background: var(--gold-gradient);
            color: var(--text-dark);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 215, 0, 0.4);
        }

        .btn-success {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
        }

        /* --- État vide --- */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-dark);
            grid-column: 1 / -1;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
            color: var(--accent-yellow);
        }

        /* --- Filtres --- */
        .filters-section {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 20px 0;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 10px 20px;
            border: 2px solid var(--main-yellow);
            border-radius: 20px;
            background: white;
            color: var(--text-dark);
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: var(--gold-gradient);
            color: var(--text-dark);
            transform: translateY(-2px);
        }

        /* === ANIMATIONS GÉNÉRALES === */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* === RESPONSIVE === */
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
            
            .search-bar { 
                flex-direction: column; 
                gap: 10px; 
            }
            
            .products-grid {
                grid-template-columns: 1fr;
            }
            
            .filters-section {
                gap: 10px;
            }
            
            .filter-btn {
                padding: 8px 15px;
                font-size: 0.9rem;
            }
            
            .main-container {
                margin: 20px auto;
                padding: 0 15px;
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

  <!-- ANIMATIONS DE FOND -->
  <div class="background-animations">
    <div class="floating-object"></div>
    <div class="floating-object"></div>
    <div class="floating-object"></div>
    <div class="floating-object"></div>
    <div class="floating-object"></div>
    <div class="pulse-dots"></div>
    <div class="pulse-dots"></div>
    <div class="pulse-dots"></div>
    <div class="pulse-dots"></div>
    <div class="pulse-dots"></div>
    <div class="wave-animation"></div>
  </div>

  <!-- NAVBAR MODERNISÉE ET ANIMÉE -->
  <div class="navbar">
    <div class="logo">
      <img src="../../assets/images/logoo.png" alt="Logo ReUseMe">
    </div>
    <ul class="nav-menu">
      <li><a href="index.php" class="nav-link"><i class="fas fa-home"></i> Accueil</a></li>
      <li class="dropdown">
        <a href="#" class="nav-link active"><i class="fas fa-box"></i> Produits <i class="fas fa-chevron-down"></i></a>
        <div class="dropdown-content">
          <a href="list_accessoires.php"><i class="fas fa-couch"></i> Accessoires Maison</a>
          <a href="list_vetement.php"><i class="fas fa-tshirt"></i> Vêtements</a>
          <a href="list_electronique.php" class="active"><i class="fas fa-laptop"></i> Électroniques</a>
        </div>
      </li>
      <li><a href="echange.php" class="nav-link"><i class="fas fa-plus-circle"></i> Vendre</a></li>
      <li><a href="#" class="nav-link"><i class="fas fa-comments"></i> Forum</a></li>
      <li><a href="ajouter_reclamation.php" class="nav-link"><i class="fas fa-exclamation-circle"></i> Réclamation</a></li>
      <li><a href="cartt.php" class="nav-link"><i class="fas fa-shopping-cart"></i> Panier</a></li>
      <li><a href="profile.php" class="nav-link"><i class="fas fa-user"></i> User</a></li>
    </ul>
  </div>

  <div class="main-container">
    <div class="content-card">
        <div class="main-title">
            <h1><i class="fas fa-laptop"></i> Boutique Électronique</h1>
        </div>

        <!-- Barre de recherche -->
        <div class="search-bar">
            <form method="GET" action="" style="display:flex; align-items:center; gap:12px; width:100%; justify-content:center;">
                <input type="text" name="search" placeholder="🔍 Rechercher un produit électronique..." 
                       value="<?= htmlspecialchars($searchTerm) ?>" style="min-width: 300px;">
                <button type="submit"><i class="fas fa-search"></i> Rechercher</button>
            </form>
        </div>

        <!-- Grille de produits -->
        <div class="products-grid">
            <?php if (empty($electroniques)): ?>
                <div class="empty-state">
                    <i class="fas fa-mobile-alt"></i>
                    <?php if (!empty($searchTerm)): ?>
                        <h3>Aucun produit électronique trouvé</h3>
                        <p>Aucun résultat pour "<strong><?= htmlspecialchars($searchTerm) ?></strong>"</p>
                        <p>Essayez avec d'autres termes de recherche</p>
                    <?php else: ?>
                        <h3>Aucun produit électronique disponible</h3>
                        <p>Revenez bientôt pour découvrir nos nouvelles arrivées !</p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <?php foreach ($electroniques as $electronique): ?>
                    <div class="product-card">
                        <img src="<?= htmlspecialchars($electronique->getImageUrl() ?: 'https://via.placeholder.com/300x200/FFD700/fff?text=Électronique') ?>" 
                             alt="<?= htmlspecialchars($electronique->getNom()) ?>" 
                             class="product-image">
                        <div class="product-info">
                            <h3 class="product-title"><?= htmlspecialchars($electronique->getNom()) ?></h3>
                            <p class="product-description">
                                <?= htmlspecialchars(strlen($electronique->getDescription()) > 100 ? substr($electronique->getDescription(), 0, 100) . '...' : $electronique->getDescription()) ?>
                            </p>
                            <div class="product-details">
                                <div class="product-price"><?= number_format($electronique->getPrix(), 2, ',', ' ') ?> DNT</div>
                                <div class="product-state"><?= htmlspecialchars($electronique->getEtat()) ?></div>
                            </div>
                            <div class="product-actions">
                                <form method="POST" action="../../controllers/ajouterPanier.php" style="display: inline;">
                                   <input type="hidden" name="produit_id" value="<?= $electronique->getIdProduit() ?>">
                                   <input type="hidden" name="produit_nom" value="<?= htmlspecialchars($electronique->getNom()) ?>">
                                   <input type="hidden" name="produit_prix" value="<?= $electronique->getPrix() ?>">
                                   <input type="hidden" name="produit_image" value="<?= htmlspecialchars($electronique->getImageUrl()) ?>">
                                   <input type="hidden" name="produit_categorie" value="electronique">
                                   <button type="submit" class="btn btn-success" name="ajouter_panier">
                                     <i class="fas fa-shopping-cart"></i> Acheter
                                   </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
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

        // Filtres interactifs
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                // Ici vous pouvez ajouter la logique de filtrage AJAX
                console.log('Filtre sélectionné:', this.textContent);
            });
        });

        // Animation des cartes
        const cards = document.querySelectorAll('.product-card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
                card.style.transition = 'all 0.5s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });
</script>

</body>
</html>