<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Question - Forum ReUseMe</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
            line-height: 1.6;
            overflow-x: hidden;
            position: relative;
        }

        /* Background Animations */
        .background-animations {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
            pointer-events: none;
        }

        .floating-object {
            position: absolute;
            border-radius: 50%;
            animation: float 15s infinite ease-in-out;
        }

        .floating-object:nth-child(1) {
            width: 120px;
            height: 120px;
            top: 10%;
            left: 5%;
            background: radial-gradient(circle, rgba(249, 231, 159, 0.2) 0%, rgba(249, 231, 159, 0) 70%);
            animation-delay: 0s;
        }

        .floating-object:nth-child(2) {
            width: 80px;
            height: 80px;
            top: 70%;
            left: 10%;
            background: radial-gradient(circle, rgba(247, 220, 111, 0.15) 0%, rgba(247, 220, 111, 0) 70%);
            animation-delay: 2s;
        }

        .floating-object:nth-child(3) {
            width: 150px;
            height: 150px;
            top: 20%;
            right: 8%;
            background: radial-gradient(circle, rgba(255, 215, 0, 0.1) 0%, rgba(255, 215, 0, 0) 70%);
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            33% { transform: translateY(-30px) rotate(120deg); }
            66% { transform: translateY(15px) rotate(240deg); }
        }

        /* Navigation */
        .navbar {
            background: linear-gradient(135deg, rgba(255,255,255,0.98) 0%, rgba(249, 231, 159, 0.1) 100%);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(15px);
            border-bottom: 2px solid var(--accent-yellow);
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.4s ease;
        }

        .nav-logo:hover {
            transform: scale(1.05);
        }

        .logo-text {
            font-size: 24px;
            font-weight: bold;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 5px;
        }

        .nav-menu li a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            text-decoration: none;
            color: var(--text-dark);
            border-radius: 12px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .nav-menu li a:hover {
            background: rgba(249, 231, 159, 0.25);
            color: #d4ac0d;
            transform: translateY(-3px);
        }

        .nav-menu li a.active {
            background: var(--gold-gradient);
            color: white;
            box-shadow: 0 6px 18px rgba(255, 215, 0, 0.4);
        }

        /* Container */
        .question-detail-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* Breadcrumb */
        .breadcrumb {
            display: flex;
            gap: 8px;
            margin-bottom: 30px;
            font-size: 14px;
            color: #7a6a00;
            padding: 12px 20px;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }

        .breadcrumb a {
            color: #FF9500;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .breadcrumb a:hover {
            color: #d4ac0d;
        }

        /* Question Detail Card */
        .question-detail {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px;
            box-shadow: var(--card-shadow);
            margin-bottom: 30px;
            border: 2px solid var(--accent-yellow);
            transition: all 0.3s ease;
        }

        .question-detail:hover {
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        }

        .question-header-section {
            display: flex;
            gap: 30px;
            margin-bottom: 30px;
        }

        /* Vote Section */
        .vote-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .vote-btn {
            width: 50px;
            height: 50px;
            border: 2px solid var(--accent-yellow);
            background: rgba(249, 231, 159, 0.2);
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: var(--text-dark);
            transition: all 0.3s ease;
        }

        .vote-btn:hover {
            background: var(--gold-gradient);
            color: white;
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(255, 215, 0, 0.4);
        }

        .vote-count {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-dark);
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .question-main-content {
            flex: 1;
        }

        .question-detail-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--text-dark);
            line-height: 1.3;
        }

        .question-detail-meta {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid rgba(247, 220, 111, 0.3);
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #7a6a00;
            font-size: 14px;
            padding: 6px 12px;
            background: rgba(249, 231, 159, 0.2);
            border-radius: 10px;
        }

        .meta-item i {
            color: #FF9500;
        }

        .question-tags {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .tag {
            padding: 8px 16px;
            background: rgba(249, 231, 159, 0.3);
            color: var(--text-dark);
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 1px solid var(--accent-yellow);
        }

        .tag:hover {
            background: var(--gold-gradient);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 215, 0, 0.3);
        }

        .question-body {
            font-size: 16px;
            line-height: 1.8;
            color: #5a4b00;
            margin-bottom: 30px;
        }

        .question-body p {
            margin-bottom: 15px;
        }

        .question-body ul {
            margin: 15px 0;
            padding-left: 30px;
        }

        .question-body li {
            margin-bottom: 10px;
        }

        .question-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid rgba(247, 220, 111, 0.3);
            flex-wrap: wrap;
        }

        .action-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border: 2px solid var(--accent-yellow);
            background: rgba(249, 231, 159, 0.2);
            border-radius: 12px;
            cursor: pointer;
            font-size: 14px;
            color: var(--text-dark);
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .action-btn:hover {
            background: var(--gold-gradient);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 215, 0, 0.3);
        }

        .question-author {
            background: linear-gradient(135deg, rgba(249, 231, 159, 0.2), rgba(247, 220, 111, 0.3));
            padding: 20px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 20px;
            border: 2px solid var(--accent-yellow);
        }

        .author-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: 3px solid var(--gold-gradient);
        }

        .author-name {
            font-weight: 700;
            font-size: 16px;
            color: var(--text-dark);
            margin-bottom: 5px;
        }

        .author-stats {
            display: flex;
            gap: 15px;
            font-size: 13px;
            color: #7a6a00;
        }

        /* Answers Section */
        .answers-section {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px;
            box-shadow: var(--card-shadow);
            margin-bottom: 30px;
            border: 2px solid var(--accent-yellow);
        }

        .answers-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid rgba(247, 220, 111, 0.3);
        }

        .answers-header h2 {
            font-size: 24px;
            font-weight: 700;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .sort-select {
            padding: 10px 15px;
            border: 2px solid var(--accent-yellow);
            border-radius: 12px;
            font-size: 14px;
            cursor: pointer;
            background: rgba(249, 231, 159, 0.2);
            color: var(--text-dark);
            font-weight: 500;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
        }

        .sort-select:focus {
            outline: none;
            border-color: #FF9500;
            box-shadow: 0 0 0 3px rgba(255, 149, 0, 0.1);
        }

        .answer-item {
            display: flex;
            gap: 30px;
            padding: 30px 0;
            border-bottom: 2px solid rgba(247, 220, 111, 0.2);
        }

        .answer-item:last-child {
            border-bottom: none;
        }

        .answer-content {
            flex: 1;
        }

        .answer-body {
            font-size: 16px;
            line-height: 1.8;
            color: #5a4b00;
            margin-bottom: 20px;
        }

        .answer-body p {
            margin-bottom: 15px;
        }

        .answer-body ul {
            margin: 15px 0;
            padding-left: 30px;
        }

        .answer-body li {
            margin-bottom: 10px;
        }

        .answer-body strong {
            color: var(--text-dark);
        }

        .answer-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .accepted-answer {
            background: linear-gradient(135deg, rgba(165, 214, 167, 0.2), rgba(129, 199, 132, 0.3));
            padding: 30px;
            border-radius: 15px;
            border: 2px solid var(--success-green);
            position: relative;
        }

        .accepted-badge {
            position: absolute;
            top: -12px;
            left: 20px;
            background: linear-gradient(135deg, #4caf50, #66bb6a);
            color: white;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
            box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
        }

        /* Answer Form */
        .answer-form {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px;
            box-shadow: var(--card-shadow);
            border: 2px solid var(--accent-yellow);
        }

        .answer-form h3 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 25px;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--text-dark);
        }

        .form-group textarea {
            width: 100%;
            min-height: 200px;
            padding: 15px;
            border: 2px solid var(--accent-yellow);
            border-radius: 15px;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            resize: vertical;
            background: rgba(252, 243, 207, 0.2);
            color: var(--text-dark);
            transition: all 0.3s ease;
        }

        .form-group textarea:focus {
            outline: none;
            border-color: #FF9500;
            box-shadow: 0 0 0 3px rgba(255, 149, 0, 0.1);
            background: white;
        }

        .submit-btn {
            padding: 14px 35px;
            background: var(--gold-gradient);
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            box-shadow: 0 8px 25px rgba(255, 215, 0, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(255, 215, 0, 0.4);
        }

        /* Footer */
        .footer {
            background: var(--text-dark);
            color: white;
            padding: 50px 0 20px;
            margin-top: 60px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
            margin-bottom: 30px;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .footer-section h4 {
            font-size: 18px;
            margin-bottom: 20px;
            color: var(--main-yellow);
        }

        .footer-section p {
            color: #ddd;
            line-height: 1.8;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 10px;
        }

        .footer-section ul li a {
            color: #ddd;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-section ul li a:hover {
            color: var(--main-yellow);
            transform: translateX(5px);
        }

        .social-links {
            display: flex;
            gap: 15px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-radius: 50%;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: var(--gold-gradient);
            transform: translateY(-5px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #aaa;
            max-width: 1400px;
            margin: 30px auto 0;
            padding: 20px;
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


        /* Responsive */
        @media (max-width: 768px) {
            .question-detail, .answers-section, .answer-form {
                padding: 20px;
            }

            .question-header-section {
                flex-direction: column;
                gap: 20px;
            }

            .vote-section {
                flex-direction: row;
            }

            .question-detail-title {
                font-size: 24px;
            }

            .answer-item {
                flex-direction: column;
                gap: 15px;
            }

            .nav-menu {
                flex-wrap: wrap;
                gap: 5px;
            }

            .nav-menu li a {
                padding: 8px 12px;
                font-size: 13px;
            }

            .footer-content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Background Animations -->
    <div class="background-animations">
        <div class="floating-object"></div>
        <div class="floating-object"></div>
        <div class="floating-object"></div>
    </div>

    <!-- Navigation Header -->
   <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <img src="../../assets/images/logoo.png" alt="Logo ReUseMe">
            </div>
            <ul class="nav-menu">
                <li><a href="index.php"><i class="fas fa-home"></i> Accueil</a></li>
                <li class="dropdown">
                    <a href="#" class="nav-link"><i class="fas fa-box"></i> Produits <i class="fas fa-chevron-down"></i></a>
                    <div class="dropdown-content">
                        <a href="list_accessoires.php"><i class="fas fa-couch"></i> Accessoires Maison</a>
                        <a href="list_vetement.php"><i class="fas fa-tshirt"></i> Vêtements</a>
                        <a href="list_electronique.php"><i class="fas fa-laptop"></i> Électroniques</a>
                    </div>
                </li>
                <li><a href="echange.php"><i class="fas fa-plus-circle"></i> Vendre</a></li>
                <li><a href="forum.php" class="active"><i class="fas fa-comments"></i> Forum</a></li>
                <li><a href="ajouter_reclamation.php"><i class="fas fa-exclamation-circle"></i> Réclamation</a></li>
                <li><a href="cartt.php"><i class="fas fa-shopping-cart"></i> Panier</a></li>
                <li><a href="profile.php"><i class="fas fa-user"></i> User</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="question-detail-container">
        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <a href="#">Accueil</a>
            <span>/</span>
            <a href="#">Forum</a>
            <span>/</span>
            <span>Question</span>
        </div>

        <!-- Question Detail -->
        <div class="question-detail">
            <div class="question-header-section">
                <div class="vote-section">
                    <button class="vote-btn">
                        <i class="fas fa-chevron-up"></i>
                    </button>
                    <div class="vote-count">15</div>
                    <button class="vote-btn">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>

                <div class="question-main-content">
                    <h1 class="question-detail-title">Comment réparer un écran de smartphone cassé ?</h1>
                    
                    <div class="question-detail-meta">
                        <div class="meta-item">
                            <i class="fas fa-user"></i>
                            <span>Posté par <strong>Marie Dubois</strong></span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-clock"></i>
                            <span>Il y a 2 heures</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-eye"></i>
                            <span>234 vues</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-comment"></i>
                            <span>3 réponses</span>
                        </div>
                    </div>

                    <div class="question-tags">
                        <span class="tag">réparation</span>
                        <span class="tag">smartphone</span>
                        <span class="tag">écran</span>
                    </div>

                    <div class="question-body">
                        <p>Bonjour à tous,</p>
                        <p>J'ai un iPhone 11 dont l'écran s'est fissuré suite à une chute. L'écran fonctionne encore mais les fissures sont vraiment gênantes et je crains qu'elles s'aggravent.</p>
                        <p>J'aimerais savoir si quelqu'un a déjà tenté de réparer un écran de smartphone soi-même. Voici mes questions :</p>
                        <ul>
                            <li>Est-ce que c'est réellement faisable pour quelqu'un sans expérience ?</li>
                            <li>Quels outils spécifiques sont nécessaires ?</li>
                            <li>Où puis-je trouver des pièces de rechange de bonne qualité ?</li>
                            <li>Y a-t-il des tutoriels vidéo recommandés ?</li>
                            <li>Combien de temps prend généralement cette réparation ?</li>
                        </ul>
                        <p>Le devis dans un magasin de réparation est assez élevé (environ 200€), donc je me demande si ça vaut le coup d'essayer par moi-même.</p>
                        <p>Merci d'avance pour vos conseils et retours d'expérience !</p>
                    </div>

                    <div class="question-actions">
                        <button class="action-btn">
                            <i class="fas fa-share"></i>
                            Partager
                        </button>
                        <button class="action-btn">
                            <i class="fas fa-bookmark"></i>
                            Sauvegarder
                        </button>
                        <button class="action-btn">
                            <i class="fas fa-flag"></i>
                            Signaler
                        </button>
                    </div>

                    <div class="question-author">
                        <img src="https://ui-avatars.com/api/?name=Marie+Dubois&background=FF9500&color=fff&size=60" alt="Marie" class="author-avatar">
                        <div class="author-info">
                            <div class="author-name">Marie Dubois</div>
                            <div class="author-stats">
                                <span><i class="fas fa-medal"></i> 245 points</span>
                                <span><i class="fas fa-question"></i> 12 questions</span>
                                <span><i class="fas fa-comment"></i> 38 réponses</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Answers Section -->
        <div class="answers-section">
            <div class="answers-header">
                <h2>3 Réponses</h2>
                <select class="sort-select">
                    <option>Plus récentes</option>
                    <option>Plus votées</option>
                    <option>Plus anciennes</option>
                </select>
            </div>

            <!-- Accepted Answer -->
            <div class="answer-item accepted-answer">
                <span class="accepted-badge">
                    <i class="fas fa-check-circle"></i>
                    Réponse acceptée
                </span>
                <div class="vote-section">
                    <button class="vote-btn">
                        <i class="fas fa-chevron-up"></i>
                    </button>
                    <div class="vote-count">28</div>
                    <button class="vote-btn">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
                <div class="answer-content">
                    <div class="answer-body">
                        <p>Bonjour Marie,</p>
                        <p>J'ai déjà réparé plusieurs écrans d'iPhone, dont un iPhone 11 comme le tien. C'est tout à fait faisable, même pour un débutant, mais il faut être méticuleux.</p>
                        <p><strong>Voici ce dont tu auras besoin :</strong></p>
                        <ul>
                            <li><strong>Kit d'outils</strong> : ventouses, tournevis de précision (Pentalobe et Phillips), spatules en plastique</li>
                            <li><strong>Écran de remplacement</strong> : je recommande iFixit ou Amazon (vérifie les avis)</li>
                            <li><strong>Tapis magnétique</strong> : pour ne pas perdre les vis (elles sont minuscules !)</li>
                        </ul>
                        <p><strong>Tutoriels recommandés :</strong></p>
                        <p>Le site iFixit a un excellent guide pas à pas spécifique pour l'iPhone 11. Il y a aussi d'excellentes vidéos YouTube de "JerryRigEverything" et "REWA Technology".</p>
                        <p><strong>Temps de réparation :</strong> Compte environ 1h30-2h pour une première fois.</p>
                        <p><strong>Conseil important :</strong> Fais très attention à la nappe de l'écran et aux connexions Face ID. Si tu endommages le module Face ID, seul Apple peut le réparer.</p>
                    </div>