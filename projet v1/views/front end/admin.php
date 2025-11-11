<?php
require_once __DIR__ . '/../../bd.php';
$db = Bd::getConnexion();
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION['email'] != 'admin@admin.com') {
    echo "<script>alert('Accès réservé aux administrateurs');</script>";
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $check = $db->prepare("SELECT email FROM account WHERE id = ?");
    $check->execute([$id]);
    $user = $check->fetch();
    if ($user && $user['email'] != 'admin@admin.com') {
        $db->prepare("DELETE FROM account WHERE id = ?")->execute([$id]);
    }
    header("Location: admin.php");
    exit;
}

$accounts = $db->query("SELECT * FROM account ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Gestion des comptes - ReUseMe</title>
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

        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            box-shadow: var(--card-shadow);
            padding: 40px;
            border: 2px solid var(--main-yellow);
            animation: fadeInUp 0.8s ease-out;
            backdrop-filter: blur(10px);
        }

        .main-title {
            text-align: center;
            margin-bottom: 30px;
        }

        .main-title h1 {
            font-size: 2.3rem;
            font-weight: 700;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* --- barre recherche / tri --- */
        .search-bar {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
        }

        .search-bar input,
        .search-bar select {
            padding: 12px 16px;
            border: 2px solid var(--accent-yellow);
            border-radius: 12px;
            font-size: 14px;
            outline: none;
            background: rgba(255, 255, 255, 0.9);
            transition: all 0.3s ease;
        }

        .search-bar input:focus,
        .search-bar select:focus {
            box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.3);
            background: white;
        }

        .search-bar button {
            background: var(--gold-gradient);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px 20px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .search-bar button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
        }

        /* --- tableau --- */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(255, 215, 0, 0.2);
        }

        th, td {
            padding: 15px 18px;
            text-align: left;
            border-bottom: 1px solid var(--light-yellow);
        }

        th {
            background: var(--gold-gradient);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        tr:nth-child(even) { background-color: #fffdf5; }
        tr:hover { background-color: #fff6d2; }

        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 500;
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger-red), #ff5252);
            color: white;
        }

        .btn-disabled {
            background: #ccc;
            color: #666;
            cursor: not-allowed;
        }

        .btn-logout {
            background: var(--gold-gradient);
            color: white;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
        }

        .action-cell { text-align: center; }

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
            
            .search-bar { 
                flex-direction: column; 
                gap: 8px; 
            }

            table {
                display: block;
                overflow-x: auto;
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
        <a href="../front end/admin.php" class="nav-link active" onclick="setActive(this)">
          <i class="fas fa-tachometer-alt"></i>
          <span>Tableau de Bord</span>
        </a>
      </li>
      
      <li class="nav-item">
        <a href="../front end/admin.php" class="nav-link active" onclick="setActive(this)">
          <i class="fas fa-users"></i>
          <span>Gestion des Utilisateurs</span>
        </a>
      </li>
      
      <li class="nav-item">
        <a href="../back end/liste_reclamation.php" class="nav-link" onclick="setActive(this)">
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
          <li><a href="../back end/view_accessoires.php" class="nav-link">Gestion des Accessoires</a></li>
          <li><a href="../back end/view_vetement.php" class="nav-link">Gestion des Vêtements</a></li>
          <li><a href="../back end/view_electronique.php" class="nav-link">Gestion des Électroniques</a></li>
        </ul>
      </li>
      
      <li class="nav-item">
        <a href="#" class="nav-link" onclick="toggleSubmenu(this)">
          <i class="fas fa-shopping-cart"></i>
          <span>Gestion des Panier</span>
          <i class="fas fa-chevron-down ml-auto"></i>
        </a>
        <ul class="submenu">
          <li><a href="../back end/backend.php" class="nav-link">Gestion des Paiements</a></li>
          <li><a href="../back end/backendCartItem.php" class="nav-link">Gestion des CartItems</a></li>
          <li><a href="../back end/backendCart.php" class="nav-link">Gestion des Carts</a></li>
        </ul>
      </li>
      
      <li class="nav-item">
        <a href="#" class="nav-link" onclick="setActive(this)">
          <i class="fas fa-comments"></i>
          <span>Gestion des Forums</span>
        </a>
      </li>
      
      <li class="nav-item">
        <a href="?logout=1" class="nav-link">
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
        <h1>Gestion des comptes</h1>
      </div>

      <!-- Barre de recherche et tri -->
      <div class="search-bar">
        <form method="GET" action="admin.php" style="display:flex; align-items:center; gap:12px; flex-wrap: wrap;">
          <input type="text" name="search" placeholder="Rechercher un utilisateur..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
          <select name="sort">
            <option value="">Trier par</option>
            <option value="name_asc" <?php if(isset($_GET['sort']) && $_GET['sort']=='name_asc') echo 'selected'; ?>>Nom (A-Z)</option>
            <option value="name_desc" <?php if(isset($_GET['sort']) && $_GET['sort']=='name_desc') echo 'selected'; ?>>Nom (Z-A)</option>
            <option value="id_asc" <?php if(isset($_GET['sort']) && $_GET['sort']=='id_asc') echo 'selected'; ?>>ID croissant</option>
            <option value="id_desc" <?php if(isset($_GET['sort']) && $_GET['sort']=='id_desc') echo 'selected'; ?>>ID décroissant</option>
          </select>
          <button type="submit"><i class="fas fa-filter"></i> Appliquer</button>
        </form>
      </div>

      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>NOM</th>
            <th>EMAIL</th>
            <th>MOT DE PASSE</th>
            <th class="action-cell">ACTION</th>
          </tr>
        </thead>
        <tbody>
          <?php
          // filtre simple si demandé
          if (isset($_GET['search']) && $_GET['search'] !== '') {
            $keyword = strtolower($_GET['search']);
            $accounts = array_filter($accounts, function($acc) use ($keyword) {
              return str_contains(strtolower($acc['Fname']), $keyword) || str_contains(strtolower($acc['email']), $keyword);
            });
          }

          if (isset($_GET['sort'])) {
            switch ($_GET['sort']) {
              case 'name_asc': usort($accounts, fn($a, $b) => strcmp($a['Fname'], $b['Fname'])); break;
              case 'name_desc': usort($accounts, fn($a, $b) => strcmp($b['Fname'], $a['Fname'])); break;
              case 'id_asc': usort($accounts, fn($a, $b) => $a['id'] <=> $b['id']); break;
              case 'id_desc': usort($accounts, fn($a, $b) => $b['id'] <=> $a['id']); break;
            }
          }

          foreach ($accounts as $acc): ?>
            <tr>
              <td><?= $acc['id'] ?></td>
              <td><?= htmlspecialchars($acc['Fname']) ?></td>
              <td><?= htmlspecialchars($acc['email']) ?></td>
              <td><?= htmlspecialchars($acc['pass']) ?></td>
              <td class="action-cell">
                <?php if ($acc['email'] != 'admin@admin.com'): ?>
                  <a href="?delete=<?= $acc['id'] ?>" onclick="return confirm('Supprimer cet utilisateur ?')">
                    <button class="btn btn-danger"><i class="fas fa-trash"></i> Supprimer</button>
                  </a>
                <?php else: ?>
                  <button class="btn btn-disabled" disabled><i class="fas fa-crown"></i> Admin</button>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <div style="text-align: center; margin-top: 30px;">
        <a href="?logout=1" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
      </div>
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