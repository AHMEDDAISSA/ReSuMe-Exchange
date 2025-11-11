<?php
session_start();

// 🔴 ACTIVER L'AFFICHAGE DES ERREURS
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soumission de Question - Mode Debug</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ===== Global Styles (from forum-style.css) ===== */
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
            animation: fadeBody 1s ease-in-out;
            position: relative;
            min-height: 100vh;
            padding: 20px;
        }

        @keyframes fadeBody {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* ===== Background Animations ===== */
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

        .container {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        /* ===== Header ===== */
        .debug-header {
            background: var(--gold-gradient);
            color: white;
            padding: 40px 30px;
            text-align: center;
            margin-bottom: 40px;
            border-radius: 25px;
            box-shadow: 0 15px 40px rgba(255, 215, 0, 0.3);
            animation: fadeInUp 0.8s ease-out;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .debug-header h1 {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .debug-header p {
            font-size: 16px;
            opacity: 0.95;
        }

        /* ===== Debug Sections ===== */
        .debug-section {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 25px;
            box-shadow: var(--card-shadow);
            border: 2px solid var(--accent-yellow);
            animation: fadeInUp 0.6s ease-out;
            transition: all 0.3s ease;
        }

        .debug-section:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        }

        .section-title {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 20px;
            color: var(--text-dark);
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            font-size: 24px;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* ===== Status Messages ===== */
        .status-message {
            padding: 15px 20px;
            border-radius: 15px;
            margin: 15px 0;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .status-success {
            background: rgba(165, 214, 167, 0.3);
            border: 2px solid var(--success-green);
            color: #2e7d32;
        }

        .status-error {
            background: rgba(255, 107, 107, 0.2);
            border: 2px solid var(--danger-red);
            color: #c62828;
        }

        .status-info {
            background: rgba(227, 242, 253, 0.5);
            border: 2px solid #2196f3;
            color: #1565c0;
        }

        .status-icon {
            font-size: 24px;
        }

        /* ===== Data Display ===== */
        .data-box {
            background: rgba(249, 231, 159, 0.1);
            border: 2px solid var(--accent-yellow);
            border-radius: 15px;
            padding: 20px;
            margin: 15px 0;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            overflow-x: auto;
            transition: all 0.3s ease;
        }

        .data-box:hover {
            background: rgba(249, 231, 159, 0.2);
        }

        .data-box pre {
            margin: 0;
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        .data-list {
            list-style: none;
            padding: 0;
        }

        .data-list li {
            padding: 12px 15px;
            margin: 8px 0;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 10px;
            border-left: 4px solid var(--accent-yellow);
            transition: all 0.3s ease;
        }

        .data-list li:hover {
            background: rgba(249, 231, 159, 0.2);
            transform: translateX(5px);
        }

        .data-list li strong {
            color: var(--text-dark);
            font-weight: 600;
        }

        /* ===== Error List ===== */
        .error-list {
            list-style: none;
            padding: 0;
        }

        .error-list li {
            padding: 12px 15px;
            margin: 8px 0;
            background: rgba(255, 107, 107, 0.15);
            border-radius: 10px;
            border-left: 4px solid var(--danger-red);
            color: #c62828;
            font-weight: 500;
        }

        /* ===== Success Box ===== */
        .success-box {
            background: linear-gradient(135deg, #a5d6a7 0%, #81c784 100%);
            color: white;
            padding: 30px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(76, 175, 80, 0.3);
            animation: scaleIn 0.6s ease-out;
        }

        @keyframes scaleIn {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .success-box h3 {
            font-size: 28px;
            margin-bottom: 15px;
            text-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        .success-box .question-id {
            font-size: 42px;
            font-weight: 700;
            margin: 20px 0;
            text-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        /* ===== Buttons ===== */
        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 28px;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            background: var(--gold-gradient);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(255, 215, 0, 0.4);
        }

        .btn-success {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(76, 175, 80, 0.4);
        }

        .btn-info {
            background: linear-gradient(135deg, #2196F3, #1976D2);
            color: white;
        }

        .btn-info:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(33, 150, 243, 0.4);
        }

        .btn-link {
            background: rgba(255, 255, 255, 0.9);
            color: var(--text-dark);
            border: 2px solid var(--accent-yellow);
        }

        .btn-link:hover {
            background: rgba(249, 231, 159, 0.3);
            transform: translateY(-3px);
        }

        /* ===== Responsive Design ===== */
        @media (max-width: 768px) {
            .debug-header h1 {
                font-size: 28px;
            }

            .debug-section {
                padding: 20px;
            }

            .section-title {
                font-size: 18px;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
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

    <div class="container">
        <!-- Header -->
        <div class="debug-header">
            <h1><i class="fas fa-bug"></i> Mode Debug - Soumission de Question</h1>
            <p>Suivi détaillé du processus de soumission</p>
        </div>

        <?php
        // ✅ ÉTAPE 1 : Vérifier la connexion utilisateur
        echo "<div class='debug-section'>";
        echo "<h2 class='section-title'><i class='fas fa-user-check'></i> ÉTAPE 1 : Vérification Session</h2>";
        
        if (!isset($_SESSION['user_id'])) {
            echo "<div class='status-message status-error'>";
            echo "<i class='fas fa-times-circle status-icon'></i>";
            echo "<div><strong>ERREUR :</strong> Utilisateur non connecté</div>";
            echo "</div>";
            echo "<div class='data-box'><strong>Session data:</strong><pre>" . print_r($_SESSION, true) . "</pre></div>";
            echo "<div class='btn-group'><a href='login.php' class='btn btn-primary'><i class='fas fa-sign-in-alt'></i> Se connecter</a></div>";
            echo "</div></div></body></html>";
            exit();
        }
        
        echo "<div class='status-message status-success'>";
        echo "<i class='fas fa-check-circle status-icon'></i>";
        echo "<div><strong>Utilisateur connecté</strong> - ID : " . $_SESSION['user_id'] . "</div>";
        echo "</div>";
        echo "</div>";

        // ✅ ÉTAPE 2 : Vérifier la méthode de requête
        echo "<div class='debug-section'>";
        echo "<h2 class='section-title'><i class='fas fa-network-wired'></i> ÉTAPE 2 : Vérification Méthode HTTP</h2>";
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo "<div class='status-message status-error'>";
            echo "<i class='fas fa-times-circle status-icon'></i>";
            echo "<div><strong>ERREUR :</strong> Ce n'est pas une requête POST</div>";
            echo "</div>";
            echo "<div class='data-box'>Méthode utilisée : <strong>" . $_SERVER['REQUEST_METHOD'] . "</strong></div>";
            echo "</div></div></body></html>";
            exit();
        }
        
        echo "<div class='status-message status-success'>";
        echo "<i class='fas fa-check-circle status-icon'></i>";
        echo "<div><strong>Méthode POST confirmée</strong></div>";
        echo "</div>";
        echo "</div>";

        // ✅ ÉTAPE 3 : Afficher les données reçues
        echo "<div class='debug-section'>";
        echo "<h2 class='section-title'><i class='fas fa-database'></i> ÉTAPE 3 : Données POST Reçues</h2>";
        echo "<div class='data-box'><pre>" . print_r($_POST, true) . "</pre></div>";
        echo "</div>";

        // ✅ ÉTAPE 4 : Valider les champs requis
        echo "<div class='debug-section'>";
        echo "<h2 class='section-title'><i class='fas fa-check-double'></i> ÉTAPE 4 : Validation des Champs</h2>";
        
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $categoryId = intval($_POST['category_id'] ?? 0);
        $tags = trim($_POST['tags'] ?? '');

        echo "<ul class='data-list'>";
        echo "<li><strong>Titre :</strong> " . htmlspecialchars($title) . " <em>(" . strlen($title) . " caractères)</em></li>";
        echo "<li><strong>Contenu :</strong> " . htmlspecialchars(substr($content, 0, 100)) . "... <em>(" . strlen($content) . " caractères)</em></li>";
        echo "<li><strong>Category ID :</strong> $categoryId</li>";
        echo "<li><strong>Tags :</strong> " . htmlspecialchars($tags) . "</li>";
        echo "</ul>";

        $errors = [];

        if (empty($title) || strlen($title) < 10) {
            $errors[] = "Le titre doit contenir au moins 10 caractères.";
        }

        if (empty($content) || strlen($content) < 20) {
            $errors[] = "Le contenu doit contenir au moins 20 caractères.";
        }

        if ($categoryId <= 0) {
            $errors[] = "Catégorie invalide.";
        }

        if (!empty($errors)) {
            echo "<div class='status-message status-error'>";
            echo "<i class='fas fa-exclamation-triangle status-icon'></i>";
            echo "<div><strong>Erreurs de Validation</strong></div>";
            echo "</div>";
            echo "<ul class='error-list'>";
            foreach ($errors as $error) {
                echo "<li><i class='fas fa-times'></i> $error</li>";
            }
            echo "</ul>";
            echo "<div class='btn-group'><a href='new-question.php' class='btn btn-link'><i class='fas fa-arrow-left'></i> Retour au formulaire</a></div>";
            echo "</div></div></body></html>";
            exit();
        }

        echo "<div class='status-message status-success'>";
        echo "<i class='fas fa-check-circle status-icon'></i>";
        echo "<div><strong>Tous les champs sont valides</strong></div>";
        echo "</div>";
        echo "</div>";

        // ✅ ÉTAPE 5 : Tester la connexion à la base de données
        echo "<div class='debug-section'>";
        echo "<h2 class='section-title'><i class='fas fa-server'></i> ÉTAPE 5 : Test Connexion Base de Données</h2>";

        require_once __DIR__ . '/../../config/Database.php';

        try {
            $conn = Database::getConnection();
            echo "<div class='status-message status-success'>";
            echo "<i class='fas fa-check-circle status-icon'></i>";
            echo "<div><strong>Connexion à la base de données réussie</strong></div>";
            echo "</div>";
        } catch (Exception $e) {
            echo "<div class='status-message status-error'>";
            echo "<i class='fas fa-times-circle status-icon'></i>";
            echo "<div><strong>ERREUR de connexion :</strong> " . $e->getMessage() . "</div>";
            echo "</div>";
            echo "</div></div></body></html>";
            exit();
        }
        echo "</div>";

        // ✅ ÉTAPE 6 : Vérifier que la table existe
        echo "<div class='debug-section'>";
        echo "<h2 class='section-title'><i class='fas fa-table'></i> ÉTAPE 6 : Vérification Table forum_questions</h2>";

        try {
            $checkTable = $conn->query("SHOW TABLES LIKE 'forum_questions'");
            if ($checkTable->rowCount() === 0) {
                echo "<div class='status-message status-error'>";
                echo "<i class='fas fa-times-circle status-icon'></i>";
                echo "<div><strong>ERREUR :</strong> La table 'forum_questions' n'existe pas !</div>";
                echo "</div>";
                echo "</div></div></body></html>";
                exit();
            }
            echo "<div class='status-message status-success'>";
            echo "<i class='fas fa-check-circle status-icon'></i>";
            echo "<div><strong>Table 'forum_questions' existe</strong></div>";
            echo "</div>";
        } catch (Exception $e) {
            echo "<div class='status-message status-error'>";
            echo "<i class='fas fa-times-circle status-icon'></i>";
            echo "<div><strong>ERREUR :</strong> " . $e->getMessage() . "</div>";
            echo "</div>";
            echo "</div></div></body></html>";
            exit();
        }
        echo "</div>";

        // ✅ ÉTAPE 7 : Insérer la question
        echo "<div class='debug-section'>";
        echo "<h2 class='section-title'><i class='fas fa-save'></i> ÉTAPE 7 : Insertion dans la Base de Données</h2>";

        try {
            $query = "INSERT INTO forum_questions (user_id, category_id, title, content, tags, created_at) 
                      VALUES (:user_id, :category_id, :title, :content, :tags, NOW())";
            
            $stmt = $conn->prepare($query);
            
            echo "<div class='data-box'><strong>Requête SQL :</strong><pre>$query</pre></div>";
            
            $stmt->bindValue(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
            $stmt->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
            $stmt->bindValue(':title', $title, PDO::PARAM_STR);
            $stmt->bindValue(':content', $content, PDO::PARAM_STR);
            $stmt->bindValue(':tags', $tags, PDO::PARAM_STR);
            
            echo "<ul class='data-list'>";
            echo "<li><strong>user_id =</strong> " . $_SESSION['user_id'] . "</li>";
            echo "<li><strong>category_id =</strong> $categoryId</li>";
            echo "<li><strong>title =</strong> " . htmlspecialchars($title) . "</li>";
            echo "<li><strong>content =</strong> " . htmlspecialchars(substr($content, 0, 50)) . "...</li>";
            echo "<li><strong>tags =</strong> " . htmlspecialchars($tags) . "</li>";
            echo "</ul>";
            
            $result = $stmt->execute();
            
            if ($result) {
                $questionId = $conn->lastInsertId();
                
                echo "</div>"; // Close debug-section
                
                echo "<div class='success-box'>";
                echo "<h3><i class='fas fa-check-circle'></i> SUCCÈS !</h3>";
                echo "<p>Question insérée avec l'ID :</p>";
                echo "<div class='question-id'>#$questionId</div>";
                echo "</div>";
                
                // Vérifier immédiatement dans la base
                $checkQuery = $conn->prepare("SELECT * FROM forum_questions WHERE id = :id");
                $checkQuery->execute([':id' => $questionId]);
                $insertedQuestion = $checkQuery->fetch();
                
                echo "<div class='debug-section'>";
                echo "<h2 class='section-title'><i class='fas fa-clipboard-check'></i> Données vérifiées dans la base</h2>";
                echo "<div class='data-box'><pre>" . print_r($insertedQuestion, true) . "</pre></div>";
                echo "</div>";
                
                echo "<div class='btn-group'>";
                echo "<a href='forum.php' class='btn btn-success'><i class='fas fa-comments'></i> Voir le Forum</a>";
                echo "<a href='question-detail.php?id=$questionId' class='btn btn-info'><i class='fas fa-eye'></i> Voir la Question</a>";
                echo "</div>";
                
            } else {
                echo "<div class='status-message status-error'>";
                echo "<i class='fas fa-times-circle status-icon'></i>";
                echo "<div><strong>L'insertion a échoué sans erreur explicite</strong></div>";
                echo "</div>";
            }
            echo "</div>"; // Close last section if not closed
            
        } catch (Exception $e) {
            echo "<div class='status-message status-error'>";
            echo "<i class='fas fa-times-circle status-icon'></i>";
            echo "<div><strong>ERREUR lors de l'insertion :</strong> " . $e->getMessage() . "</div>";
            echo "</div>";
            echo "<div class='data-box'><pre>" . $e->getTraceAsString() . "</pre></div>";
            echo "</div></div></body></html>";
            exit();
        }
        ?>

    </div>
</body>
</html>