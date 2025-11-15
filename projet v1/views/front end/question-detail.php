<?php
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../controllers/ForumController.php';
require_once __DIR__ . '/../../models/VoteModel.php';

$controller = new ForumController();
$questionId = $_GET['id'] ?? 0;

if (!$questionId) {
    header("Location: forum.php");
    exit();
}

$data = $controller->showQuestion($questionId);
$question = $data['question'];
$tags = $data['tags'];
$answers = $data['answers'];

// Get user votes if logged in
$userId = $_SESSION['user_id'] ?? null;
$questionUserVote = 0;
$answerVotes = [];

if ($userId) {
    $voteModel = new VoteModel();
    
    // Get question vote
    $voteData = $voteModel->getUserQuestionVote($userId, $questionId);
    if ($voteData) {
        $questionUserVote = $voteData['vote_type'];
    }
    
    // Get answer votes
    if (!empty($answers)) {
        $answerIds = array_column($answers, 'id');
        $answerVotes = $voteModel->getUserAnswerVotes($userId, $answerIds);
    }
}

// Helper function for time ago
function getTimeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    
    if ($diff < 60) return "Il y a quelques secondes";
    if ($diff < 3600) return "Il y a " . floor($diff / 60) . " minute" . (floor($diff / 60) > 1 ? 's' : '');
    if ($diff < 86400) return "Il y a " . floor($diff / 3600) . " heure" . (floor($diff / 3600) > 1 ? 's' : '');
    if ($diff < 604800) return "Il y a " . floor($diff / 86400) . " jour" . (floor($diff / 86400) > 1 ? 's' : '');
    return date('d/m/Y à H:i', $timestamp);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($question['title']) ?> - Forum ReUseMe</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../../css/forum-voting.css">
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

        .nav-logo img {
            height: 50px;
            width: auto;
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
            border: 1px solid var(--main-yellow);
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        .dropdown-content a {
            padding: 12px 20px;
            display: block;
        }

        .dropdown-content a:hover {
            background: rgba(249, 231, 159, 0.2);
            transform: translateX(5px);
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
        }

        /* Alert Messages */
        .alert {
            padding: 16px 24px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: none;
            animation: slideDown 0.4s ease;
        }

        .alert.show {
            display: block;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Question Detail */
        .question-detail {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px;
            box-shadow: var(--card-shadow);
            margin-bottom: 30px;
            border: 2px solid var(--accent-yellow);
        }

        .question-header-section {
            display: flex;
            gap: 30px;
            margin-bottom: 30px;
        }

        /* Vote Section - Override with voting system styles */
        .vote-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            min-width: 70px;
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

        .vote-btn:hover:not(:disabled) {
            background: var(--gold-gradient);
            color: white;
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(255, 215, 0, 0.4);
        }

        .vote-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .vote-btn.voted {
            background: var(--gold-gradient);
            color: white;
            border-color: #FF9500;
        }

        .vote-count {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .vote-count.positive {
            color: #28a745;
        }

        .vote-count.negative {
            color: #dc3545;
        }

        .question-main-content {
            flex: 1;
        }

        .question-detail-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--text-dark);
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
            border: 1px solid var(--accent-yellow);
        }

        .question-body {
            font-size: 16px;
            line-height: 1.8;
            color: #5a4b00;
            margin-bottom: 30px;
            white-space: pre-wrap;
        }

        .question-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid rgba(247, 220, 111, 0.3);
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
        }

        .action-btn:hover {
            background: var(--gold-gradient);
            color: white;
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
            border: 3px solid #FF9500;
        }

        .author-name {
            font-weight: 700;
            font-size: 16px;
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
            white-space: pre-wrap;
        }

        .answer-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .question-meta {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: 3px solid #28a745;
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
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 10px;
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
        }

        .form-group textarea:focus {
            outline: none;
            border-color: #FF9500;
            box-shadow: 0 0 0 3px rgba(255, 149, 0, 0.1);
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
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 8px 25px rgba(255, 215, 0, 0.3);
        }

        .submit-btn:hover {
            transform: translateY(-3px);
        }

        .submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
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
            max-width: 1400px;
            margin: 0 auto 30px;
            padding: 0 20px;
        }

        .footer-section h4 {
            font-size: 18px;
            margin-bottom: 20px;
            color: var(--main-yellow);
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
        }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .question-header-section,
            .answer-item {
                flex-direction: column;
            }

            .vote-container {
                flex-direction: row;
            }

            .nav-menu {
                flex-wrap: wrap;
            }

            .footer-content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body data-user-logged-in="<?= $userId ? 'true' : 'false' ?>">
    <!-- Background Animations -->
    <div class="background-animations">
        <div class="floating-object"></div>
        <div class="floating-object"></div>
        <div class="floating-object"></div>
    </div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <img src="../../assets/images/logoo.png" alt="Logo ReUseMe">
            </div>
            <ul class="nav-menu">
                <li><a href="index.php"><i class="fas fa-home"></i> Accueil</a></li>
                <li class="dropdown">
                    <a href="#"><i class="fas fa-box"></i> Produits <i class="fas fa-chevron-down"></i></a>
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
            <a href="index.php">Accueil</a>
            <span>/</span>
            <a href="forum.php">Forum</a>
            <span>/</span>
            <span>Question</span>
        </div>

        <!-- Alert Messages -->
        <div id="alertMessage" class="alert"></div>

        <!-- Question Detail -->
        <div class="question-detail">
            <div class="question-header-section">
                <!-- VOTING SECTION -->
                <div class="vote-container">
                    <button class="vote-btn vote-up <?= $questionUserVote == 1 ? 'voted' : '' ?>" 
                            data-type="question" 
                            data-id="<?= $question['id'] ?>" 
                            data-vote="1">
                        <i class="fas fa-chevron-up"></i>
                    </button>
                    
                    <span class="vote-count <?= $question['votes'] > 0 ? 'positive' : ($question['votes'] < 0 ? 'negative' : '') ?>">
                        <?= $question['votes'] ?>
                    </span>
                    
                    <button class="vote-btn vote-down <?= $questionUserVote == -1 ? 'voted' : '' ?>" 
                            data-type="question" 
                            data-id="<?= $question['id'] ?>" 
                            data-vote="-1">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>

                <div class="question-main-content">
                    <h1 class="question-detail-title"><?= htmlspecialchars($question['title']) ?></h1>
                    
                    <div class="question-detail-meta">
                        <div class="meta-item">
                            <i class="fas fa-user"></i>
                            <span>Posté par <strong><?= htmlspecialchars($question['username']) ?></strong></span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-clock"></i>
                            <span><?= getTimeAgo($question['created_at']) ?></span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-eye"></i>
                            <span><?= $question['views'] ?> vues</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-comment"></i>
                            <span><?= count($answers) ?> réponse<?= count($answers) > 1 ? 's' : '' ?></span>
                        </div>
                    </div>

                    <div class="question-tags">
                        <?php foreach ($tags as $tag): ?>
                            <span class="tag">#<?= htmlspecialchars($tag['name']) ?></span>
                        <?php endforeach; ?>
                    </div>

                    <div class="question-body">
<?= nl2br(htmlspecialchars($question['content'])) ?>
                    </div>

                    <div class="question-actions">
                        <button class="action-btn">
                            <i class="fas fa-share"></i> Partager
                        </button>
                        <button class="action-btn">
                            <i class="fas fa-bookmark"></i> Sauvegarder
                        </button>
                        <button class="action-btn">
                            <i class="fas fa-flag"></i> Signaler
                        </button>
                    </div>

                    <div class="question-author">
                        <?php 
                        $avatarUrl = !empty($question['avatar']) 
                            ? htmlspecialchars($question['avatar']) 
                            : "https://ui-avatars.com/api/?name=" . urlencode($question['username']) . "&background=FF9500&color=fff&size=60";
                        ?>
                        <img src="<?= $avatarUrl ?>" alt="<?= htmlspecialchars($question['username']) ?>" class="author-avatar">
                        <div class="author-info">
                            <div class="author-name"><?= htmlspecialchars($question['username']) ?></div>
                            <div class="author-stats">
                                <span><i class="fas fa-medal"></i> <?= $question['points'] ?? 0 ?> points</span>
                                <span><i class="fas fa-question"></i> <?= $question['user_questions'] ?? 0 ?> questions</span>
                                <span><i class="fas fa-comment"></i> <?= $question['user_answers'] ?? 0 ?> réponses</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Answers Section -->
        <?php if (!empty($answers)): ?>
        <div class="answers-section">
            <div class="answers-header">
                <h2><?= count($answers) ?> Réponse<?= count($answers) > 1 ? 's' : '' ?></h2>
            </div>

            <?php foreach ($answers as $answer): ?>
            <div class="answer-item <?= $answer['is_accepted'] ? 'accepted-answer' : '' ?>">
                <?php if ($answer['is_accepted']): ?>
                    <span class="accepted-badge">
                        <i class="fas fa-check-circle"></i>
                        Réponse acceptée
                    </span>
                <?php endif; ?>
                
                <!-- ANSWER VOTING -->
                <div class="vote-container">
                    <?php $answerUserVote = $answerVotes[$answer['id']] ?? 0; ?>
                    <button class="vote-btn vote-up <?= $answerUserVote == 1 ? 'voted' : '' ?>" 
                            data-type="answer" 
                            data-id="<?= $answer['id'] ?>" 
                            data-vote="1">
                        <i class="fas fa-chevron-up"></i>
                    </button>
                    
                    <span class="vote-count <?= $answer['votes'] > 0 ? 'positive' : ($answer['votes'] < 0 ? 'negative' : '') ?>">
                        <?= $answer['votes'] ?>
                    </span>
                    
                    <button class="vote-btn vote-down <?= $answerUserVote == -1 ? 'voted' : '' ?>" 
                            data-type="answer" 
                            data-id="<?= $answer['id'] ?>" 
                            data-vote="-1">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
                
                <div class="answer-content">
                    <div class="answer-body">
<?= nl2br(htmlspecialchars($answer['content'])) ?>
                    </div>
                    <div class="answer-footer">
                        <div class="question-meta">
                            <?php 
                            $answerAvatarUrl = !empty($answer['avatar']) 
                                ? htmlspecialchars($answer['avatar']) 
                                : "https://ui-avatars.com/api/?name=" . urlencode($answer['username']) . "&background=28a745&color=fff&size=45";
                            ?>
                            <img src="<?= $answerAvatarUrl ?>" alt="<?= htmlspecialchars($answer['username']) ?>" class="user-avatar">
                            <span>Répondu par <strong><?= htmlspecialchars($answer['username']) ?></strong></span>
                            <span> • </span>
                            <span><?= getTimeAgo($answer['created_at']) ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Answer Form -->
        <?php if ($userId): ?>
        <div class="answer-form">
            <h3>Votre Réponse</h3>
            <form id="answerForm">
                <input type="hidden" name="question_id" value="<?= $question['id'] ?>">
                <div class="form-group">
                    <label><i class="fas fa-pen"></i> Partagez votre expérience</label>
                    <textarea name="content" placeholder="Rédigez votre réponse ici..." required></textarea>
                </div>
                <button type="submit" class="submit-btn" id="submitAnswerBtn">
                    <i class="fas fa-paper-plane"></i>
                    Publier ma réponse
                </button>
            </form>
        </div>
        <?php else: ?>
        <div class="answer-form">
            <h3>🔒 Vous devez être connecté pour répondre</h3>
            <p>
                <a href="login.php?redirect=question-detail.php?id=<?= $question['id'] ?>">Se connecter</a> 
                ou 
                <a href="register.php">S'inscrire</a>
            </p>
        </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>🌱 À Propos</h4>
                <p>ReUseMe est la plateforme d'échange et de vente d'objets d'occasion qui favorise la consommation responsable.</p>
            </div>
            <div class="footer-section">
                <h4>🔗 Liens Rapides</h4>
                <ul>
                    <li><a href="#">Produits</a></li>
                    <li><a href="forum.php">Forum</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>📱 Nous Suivre</h4>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 ReUseMe. Tous droits réservés.</p>
        </div>
    </footer>

    <script src="../../assets/js/forum-voting.js"></script>
    <script>
        // Answer form submission
        <?php if ($userId): ?>
        document.getElementById('answerForm')?.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submitAnswerBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Publication...';
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch('../../controllers/submit-answer.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showAlert(result.message, 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showAlert(result.message, 'error');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Publier ma réponse';
                }
            } catch (error) {
                showAlert('Une erreur est survenue.', 'error');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Publier ma réponse';
            }
        });
        <?php endif; ?>
        
        function showAlert(message, type) {
            const alertDiv = document.getElementById('alertMessage');
            alertDiv.className = `alert alert-${type} show`;
            alertDiv.textContent = message;
            
            setTimeout(() => {
                alertDiv.classList.remove('show');
            }, 5000);
            
            alertDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    </script>
</body>
</html>
