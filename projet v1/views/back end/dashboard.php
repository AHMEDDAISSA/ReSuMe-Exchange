<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tableau de Bord Admin - ReUseMe</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 40px;
      padding-bottom: 20px;
      border-bottom: 2px solid var(--light-yellow);
    }

    .header h1 {
      font-size: 2.5rem;
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .user-info {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .user-avatar {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: var(--gold-gradient);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 1.2rem;
    }

    /* STATS GRID */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
      margin-bottom: 40px;
    }

    .stat-card {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 20px;
      padding: 30px;
      text-align: center;
      box-shadow: var(--card-shadow);
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      border: 2px solid transparent;
      opacity: 0;
      transform: translateY(30px);
      animation: slideInStagger 0.6s ease-out forwards;
    }

    .stat-card:nth-child(1) { animation-delay: 0.1s; }
    .stat-card:nth-child(2) { animation-delay: 0.2s; }
    .stat-card:nth-child(3) { animation-delay: 0.3s; }
    .stat-card:nth-child(4) { animation-delay: 0.4s; }

    .stat-card:hover {
      transform: translateY(-10px) scale(1.02);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
      border-color: var(--accent-yellow);
      animation: glowPulse 2s infinite;
    }

    .stat-icon {
      width: 70px;
      height: 70px;
      background: var(--gold-gradient);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      font-size: 1.8rem;
      color: white;
      transition: all 0.3s ease;
    }

    .stat-card:hover .stat-icon {
      transform: rotate(15deg) scale(1.1);
    }

    .stat-number {
      font-size: 2.5rem;
      font-weight: 700;
      margin-bottom: 10px;
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .stat-label {
      color: #7a6a00;
      font-size: 1rem;
      font-weight: 600;
    }

    /* CHARTS SECTION */
    .charts-grid {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 30px;
      margin-bottom: 40px;
    }

    .chart-card {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 20px;
      padding: 30px;
      box-shadow: var(--card-shadow);
      transition: all 0.3s ease;
      border: 2px solid transparent;
    }

    .chart-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
      border-color: var(--accent-yellow);
    }

    .chart-card h3 {
      margin-bottom: 20px;
      color: var(--text-dark);
      font-size: 1.3rem;
    }

    .chart-container {
      position: relative;
      height: 300px;
    }

    /* RECENT ACTIVITY */
    .activity-card {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 20px;
      padding: 30px;
      box-shadow: var(--card-shadow);
      transition: all 0.3s ease;
      border: 2px solid transparent;
    }

    .activity-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
      border-color: var(--accent-yellow);
    }

    .activity-card h3 {
      margin-bottom: 20px;
      color: var(--text-dark);
      font-size: 1.3rem;
    }

    .activity-list {
      list-style: none;
    }

    .activity-item {
      display: flex;
      align-items: center;
      padding: 15px 0;
      border-bottom: 1px solid var(--light-yellow);
      animation: fadeInUp 0.5s ease-out;
    }

    .activity-item:last-child {
      border-bottom: none;
    }

    .activity-icon {
      width: 40px;
      height: 40px;
      background: var(--gold-gradient);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      margin-right: 15px;
      font-size: 1rem;
    }

    .activity-content {
      flex: 1;
    }

    .activity-content p {
      margin: 0;
      color: var(--text-dark);
    }

    .activity-time {
      color: #7a6a00;
      font-size: 0.9rem;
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
        <a href="dashboard.php" class="nav-link active" onclick="setActive(this)">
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
    <div class="header">
      <h1>Tableau de Bord Admin</h1>
      <div class="user-info">
        <div class="user-avatar">
          <i class="fas fa-user-shield"></i>
        </div>
        <div>
          <strong>Administrateur</strong>
          <div style="color: #7a6a00; font-size: 0.9rem;">Dernière connexion: <?php echo date('d/m/Y H:i'); ?></div>
        </div>
      </div>
    </div>

    <!-- STATISTIQUES RAPIDES -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon">
          <i class="fas fa-users"></i>
        </div>
        <div class="stat-number" data-target="12543">0</div>
        <div class="stat-label">Utilisateurs Totaux</div>
      </div>
      
      <div class="stat-card">
        <div class="stat-icon">
          <i class="fas fa-shopping-cart"></i>
        </div>
        <div class="stat-number" data-target="3789">0</div>
        <div class="stat-label">Commandes du Mois</div>
      </div>
      
      <div class="stat-card">
        <div class="stat-icon">
          <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="stat-number" data-target="23">0</div>
        <div class="stat-label">Réclamations en Cours</div>
      </div>
      
      <div class="stat-card">
        <div class="stat-icon">
          <i class="fas fa-chart-line"></i>
        </div>
        <div class="stat-number" data-target="42.5">0</div>
        <div class="stat-label">Croissance (%)</div>
      </div>
    </div>

    <!-- GRAPHIQUES -->
    <div class="charts-grid">
      <div class="chart-card">
        <h3>Activité des Utilisateurs (30 derniers jours)</h3>
        <div class="chart-container">
          <canvas id="userActivityChart"></canvas>
        </div>
      </div>
      
      <div class="chart-card">
        <h3>Répartition des Produits</h3>
        <div class="chart-container">
          <canvas id="productsChart"></canvas>
        </div>
      </div>
    </div>

    <!-- ACTIVITÉ RÉCENTE -->
    <div class="activity-card">
      <h3>Activité Récente</h3>
      <ul class="activity-list">
        <li class="activity-item">
          <div class="activity-icon">
            <i class="fas fa-user-plus"></i>
          </div>
          <div class="activity-content">
            <p>Nouvel utilisateur inscrit: Marie Dupont</p>
            <div class="activity-time">Il y a 5 minutes</div>
          </div>
        </li>
        <li class="activity-item">
          <div class="activity-icon">
            <i class="fas fa-shopping-cart"></i>
          </div>
          <div class="activity-content">
            <p>Nouvelle commande #78945 traitée</p>
            <div class="activity-time">Il y a 15 minutes</div>
          </div>
        </li>
        <li class="activity-item">
          <div class="activity-icon">
            <i class="fas fa-exclamation-circle"></i>
          </div>
          <div class="activity-content">
            <p>Réclamation résolue: #RC-456</p>
            <div class="activity-time">Il y a 1 heure</div>
          </div>
        </li>
        <li class="activity-item">
          <div class="activity-icon">
            <i class="fas fa-box"></i>
          </div>
          <div class="activity-content">
            <p>Nouveau produit ajouté: iPhone 13</p>
            <div class="activity-time">Il y a 2 heures</div>
          </div>
        </li>
      </ul>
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

    // Animation des statistiques
    function animateStats() {
      const statNumbers = document.querySelectorAll('.stat-number');
      
      statNumbers.forEach(stat => {
        const target = parseFloat(stat.getAttribute('data-target'));
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;
        
        const timer = setInterval(() => {
          current += step;
          if (current >= target) {
            current = target;
            clearInterval(timer);
          }
          
          if (stat.getAttribute('data-target').includes('.')) {
            stat.textContent = current.toFixed(1);
          } else {
            stat.textContent = Math.floor(current).toLocaleString();
          }
        }, 16);
      });
    }

    // Graphiques
    function initCharts() {
      // Graphique d'activité des utilisateurs
      const userActivityCtx = document.getElementById('userActivityChart').getContext('2d');
      const userActivityChart = new Chart(userActivityCtx, {
        type: 'line',
        data: {
          labels: ['1', '5', '10', '15', '20', '25', '30'],
          datasets: [{
            label: 'Nouveaux Utilisateurs',
            data: [12, 19, 8, 15, 22, 18, 25],
            borderColor: '#FFD700',
            backgroundColor: 'rgba(255, 215, 0, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4
          }, {
            label: 'Commandes',
            data: [8, 12, 6, 10, 15, 20, 18],
            borderColor: '#FFA500',
            backgroundColor: 'rgba(255, 165, 0, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              position: 'top',
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              grid: {
                color: 'rgba(0,0,0,0.1)'
              }
            },
            x: {
              grid: {
                color: 'rgba(0,0,0,0.1)'
              }
            }
          }
        }
      });

      // Graphique de répartition des produits
      const productsCtx = document.getElementById('productsChart').getContext('2d');
      const productsChart = new Chart(productsCtx, {
        type: 'doughnut',
        data: {
          labels: ['Accessoires', 'Vêtements', 'Électroniques', 'Autres'],
          datasets: [{
            data: [35, 25, 30, 10],
            backgroundColor: [
              '#FFD700',
              '#FFA500',
              '#FF8C00',
              '#F7DC6F'
            ],
            borderWidth: 2,
            borderColor: '#fff'
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              position: 'bottom'
            }
          }
        }
      });
    }

    // Initialisation
    document.addEventListener('DOMContentLoaded', function() {
      animateStats();
      initCharts();
      
      // Observer pour animations au scroll
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
          }
        });
      }, { threshold: 0.1 });
      
      document.querySelectorAll('.stat-card, .chart-card, .activity-card').forEach(card => {
        observer.observe(card);
      });
    });
  </script>
</body>
</html>