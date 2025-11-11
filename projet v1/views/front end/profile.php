<?php
require_once __DIR__ . '/../../bd.php';
$db = Bd::getConnexion();
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success_message = "";
$error_message = "";

// Récupérer les informations actuelles de l'utilisateur
$stmt = $db->prepare("SELECT * FROM account WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// Traitement de la modification des informations
if (isset($_POST['update_profile'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    
    // Vérifier si l'email existe déjà (sauf pour l'utilisateur actuel)
    $check = $db->prepare("SELECT id FROM account WHERE email = ? AND id != ?");
    $check->execute([$email, $user_id]);
    
    if ($check->fetch()) {
        $error_message = "Cet email est déjà utilisé par un autre compte";
    } else {
        $update_stmt = $db->prepare("UPDATE account SET Fname = ?, email = ? WHERE id = ?");
        if ($update_stmt->execute([$name, $email, $user_id])) {
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
            $success_message = "Profil mis à jour avec succès";
            // Recharger les informations
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
        } else {
            $error_message = "Erreur lors de la mise à jour du profil";
        }
    }
}

// Traitement du changement de mot de passe
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Vérifier le mot de passe actuel
    if ($user['pass'] != $current_password) {
        $error_message = "Mot de passe actuel incorrect";
    } elseif ($new_password != $confirm_password) {
        $error_message = "Les nouveaux mots de passe ne correspondent pas";
    } else {
        $update_stmt = $db->prepare("UPDATE account SET pass = ? WHERE id = ?");
        if ($update_stmt->execute([$new_password, $user_id])) {
            $success_message = "Mot de passe changé avec succès";
        } else {
            $error_message = "Erreur lors du changement de mot de passe";
        }
    }
}

// Traitement de la suppression du compte
if (isset($_POST['delete_account'])) {
    $confirm_email = $_POST['confirm_email'];
    
    if ($confirm_email != $user['email']) {
        $error_message = "L'email ne correspond pas à votre adresse email";
    } else {
        // Empêcher la suppression du compte admin
        if ($user['email'] == 'admin@admin.com') {
            $error_message = "Impossible de supprimer le compte administrateur";
        } else {
            $delete_stmt = $db->prepare("DELETE FROM account WHERE id = ?");
            if ($delete_stmt->execute([$user_id])) {
                session_destroy();
                header("Location: login.php");
                exit;
            } else {
                $error_message = "Erreur lors de la suppression du compte";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - ReUseMe</title>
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
            max-width: 1200px;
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

        /* === LAYOUT PROFIL MODERNISÉ === */
        .profile-container {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 30px;
        }

        @media (max-width: 968px) {
            .profile-container {
                grid-template-columns: 1fr;
            }
        }

        /* Sidebar Profile */
        .profile-sidebar {
            background: linear-gradient(135deg, #ffffff, #fffdf6);
            border-radius: 20px;
            padding: 30px;
            box-shadow: var(--card-shadow);
            border: 2px solid var(--main-yellow);
            height: fit-content;
            position: sticky;
            top: 30px;
            animation: slideInLeft 0.6s ease-out;
        }

        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            background: var(--gold-gradient);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: white;
            box-shadow: 0 8px 25px rgba(255, 215, 0, 0.3);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .profile-avatar:hover {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 12px 30px rgba(255, 215, 0, 0.4);
        }

        .profile-info h2 {
            text-align: center;
            font-size: 1.5rem;
            color: var(--text-dark);
            margin-bottom: 5px;
            font-weight: 600;
        }

        .profile-info p {
            text-align: center;
            color: var(--text-dark);
            opacity: 0.7;
            margin-bottom: 25px;
        }

        .profile-stats {
            display: flex;
            justify-content: space-around;
            margin: 25px 0;
            padding: 20px 0;
            border-top: 1px solid #FFE0B2;
            border-bottom: 1px solid #FFE0B2;
        }

        .stat {
            text-align: center;
        }

        .stat-number {
            display: block;
            font-size: 1.3rem;
            font-weight: 600;
            color: #d4ac0d;
        }

        .stat-label {
            font-size: 0.8rem;
            color: var(--text-dark);
            opacity: 0.7;
        }

        /* Content Area */
        .profile-content {
            display: flex;
            flex-direction: column;
            gap: 25px;
            animation: slideInRight 0.6s ease-out;
        }

        .content-card {
            background: linear-gradient(135deg, #ffffff, #fffdf6);
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            padding: 35px;
            border: 2px solid var(--main-yellow);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .content-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .section-title {
            font-size: 1.4rem;
            color: #d4ac0d;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #FFE0B2;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
        }

        .section-title i {
            font-size: 1.2rem;
        }

        /* Form Styles */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            margin-bottom: 20px;
            animation: slideInUp 0.6s ease-out;
        }

        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(30px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-dark);
        }

        .input-group {
            position: relative;
        }

        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #d4ac0d;
            font-size: 1.1rem;
        }

        .form-input {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border: 2px solid #FFE0B2;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #FFF8E1;
            font-family: 'Poppins', sans-serif;
        }

        .form-input:focus {
            border-color: #d4ac0d;
            box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.2);
            outline: none;
            background: white;
            transform: translateY(-2px);
        }

        /* Buttons */
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: var(--gold-gradient);
            color: var(--text-dark);
            box-shadow: 0 8px 25px rgba(255, 215, 0, 0.3);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger-red), #ff5252);
            color: white;
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.3);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #78909C, #546E7A);
            color: white;
            box-shadow: 0 8px 25px rgba(120, 144, 156, 0.3);
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.2);
        }

        .btn-full {
            width: 100%;
            justify-content: center;
        }

        /* Messages */
        .message {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .success {
            background: rgba(255, 245, 157, 0.3);
            border: 1px solid #FFF59D;
            color: #FF8F00;
        }

        .error {
            background: rgba(255, 107, 107, 0.2);
            border: 1px solid #FF6B6B;
            color: #c33;
        }

        /* Danger Zone */
        .danger-zone {
            border-color: #ff6b6b;
            background: rgba(255, 107, 107, 0.05);
        }

        .danger-zone .section-title {
            color: #ff6b6b;
        }

        .logout-section {
            text-align: center;
            margin-top: 20px;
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
                    <a href="list_accessoires"><i class="fas fa-couch"></i> Accessoires Maison</a>
                    <a href="list_vetement"><i class="fas fa-tshirt"></i> Vêtements</a>
                    <a href="list_electronique"><i class="fas fa-laptop"></i> Électroniques</a>
                </div>
            </li>
            <li><a href="echange.php" class="nav-link"><i class="fas fa-plus-circle"></i> vendre</a></li>
            <li><a href="#" class="nav-link"><i class="fas fa-comments"></i> Forum</a></li>
            <li><a href="ajouter_reclamation.php" class="nav-link"><i class="fas fa-exclamation-circle"></i> Réclamation</a></li>
            <li><a href="cartt.php" class="nav-link"><i class="fas fa-shopping-cart"></i> Panier</a></li>
            <li><a href="#" class="nav-link active"><i class="fas fa-user"></i> Profil</a></li>
            <?php if ($_SESSION['email'] == 'admin@admin.com'): ?>
                <li><a href="admin.php" class="nav-link"><i class="fas fa-cog"></i> Administration</a></li>
            <?php endif; ?>
        </ul>
    </div>

    <!-- CONTENU PRINCIPAL MODERNISÉ -->
    <div class="container">
        <!-- TITRE MODERNISÉ -->
        <div class="main-title">
            <div class="title-wrapper">
                <h1>Mon Profil</h1>
                <i class="fas fa-user-circle title-icon"></i>
            </div>
            <div class="title-decoration"></div>
        </div>

        <?php if ($success_message): ?>
            <div class="message success">
                <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="message error">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <div class="profile-container">
            <!-- Sidebar simplifiée -->
            <div class="profile-sidebar">
                <div class="profile-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="profile-info">
                    <h2><?php echo htmlspecialchars($user['Fname']); ?></h2>
                    <p><?php echo htmlspecialchars($user['email']); ?></p>
                </div>
                
                <div class="profile-stats">
                    <div class="stat">
                        <span class="stat-number">0</span>
                        <span class="stat-label">Articles</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">0</span>
                        <span class="stat-label">Achats</span>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="profile-content">
                <!-- Modification du profil -->
                <div class="content-card">
                    <h3 class="section-title">
                        <i class="fas fa-user-edit"></i>
                        Informations personnelles
                    </h3>
                    
                    <form method="post">
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Nom complet</label>
                                <div class="input-group">
                                    <i class="fas fa-user"></i>
                                    <input type="text" name="name" class="form-input" value="<?php echo htmlspecialchars($user['Fname']); ?>" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Adresse email</label>
                                <div class="input-group">
                                    <i class="fas fa-envelope"></i>
                                    <input type="email" name="email" class="form-input" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                </div>
                            </div>
                        </div>

                        <button type="submit" name="update_profile" class="btn btn-primary">
                            <i class="fas fa-save"></i> Mettre à jour le profil
                        </button>
                    </form>
                </div>

                <!-- Changement de mot de passe -->
                <div class="content-card">
                    <h3 class="section-title">
                        <i class="fas fa-lock"></i>
                        Sécurité du compte
                    </h3>
                    
                    <form method="post">
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Mot de passe actuel</label>
                                <div class="input-group">
                                    <i class="fas fa-key"></i>
                                    <input type="password" name="current_password" class="form-input" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Nouveau mot de passe</label>
                                <div class="input-group">
                                    <i class="fas fa-lock"></i>
                                    <input type="password" name="new_password" class="form-input" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Confirmer le mot de passe</label>
                                <div class="input-group">
                                    <i class="fas fa-lock"></i>
                                    <input type="password" name="confirm_password" class="form-input" required>
                                </div>
                            </div>
                        </div>

                        <button type="submit" name="change_password" class="btn btn-primary">
                            <i class="fas fa-key"></i> Changer le mot de passe
                        </button>
                    </form>
                </div>

                <!-- Zone de suppression du compte -->
                <div class="content-card danger-zone">
                    <h3 class="section-title">
                        <i class="fas fa-exclamation-triangle"></i>
                        Zone dangereuse
                    </h3>
                    
                    <form method="post" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible.');">
                        <div class="form-group">
                            <label class="form-label">Pour supprimer votre compte, veuillez taper votre email :</label>
                            <div class="input-group">
                                <i class="fas fa-envelope"></i>
                                <input type="email" name="confirm_email" class="form-input" placeholder="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                        </div>

                        <button type="submit" name="delete_account" class="btn btn-danger btn-full">
                            <i class="fas fa-trash"></i> Supprimer définitivement mon compte
                        </button>
                    </form>
                </div>

                <!-- Déconnexion -->
                <div class="logout-section">
                    <a href="login.php?logout=1" class="btn btn-secondary">
                        <i class="fas fa-sign-out-alt"></i> Se déconnecter
                    </a>
                </div>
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
        });
    </script>
</body>
</html>