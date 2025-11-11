<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($question['title']) ?> - Forum ReUseMe</title>
    <link rel="stylesheet" href="./css/forum-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            line-height: 1.6;
        }

        /* Navigation */
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 70px;
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            font-size: 24px;
            font-weight: 700;
        }

        .nav-logo img {
            height: 45px;
            width: auto;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 5px;
        }

        .nav-menu li a {
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .nav-menu li a:hover,
        .nav-menu li a.active {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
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
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
            font-size: 14px;
            color: #555;
            background: white;
            padding: 12px 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .breadcrumb a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .breadcrumb a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .breadcrumb span {
            color: #999;
        }

        /* Alert Messages */
        .alert {
            padding: 16px 24px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: none;
            animation: slideDown 0.4s ease;
            font-weight: 500;
        }

        .alert.show {
            display: block;
        }

        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-error {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            border-left: 4px solid #dc3545;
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

        /* Question Detail Card */
        .question-detail {
            background: white;
            border-radius: 16px;
            padding: 45px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .question-detail::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        }

        .question-header-section {
            display: flex;
            gap: 35px;
            margin-bottom: 30px;
        }

        /* Vote Section */
        .vote-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .vote-btn {
            width: 55px;
            height: 55px;
            border: 2px solid #e0e0e0;
            background: white;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #888;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .vote-btn:hover {
            border-color: #667eea;
            color: #667eea;
            transform: scale(1.15);
            box-shadow: 0 4px 16px rgba(102, 126, 234, 0.3);
        }

        .vote-btn:active {
            transform: scale(1.05);
        }

        .vote-btn.voted {
            border-color: #667eea;
            background: linear-gradient(135deg, #667eea15, #764ba215);
            color: #667eea;
        }

        .vote-count {
            font-size: 32px;
            font-weight: 800;
            color: #333;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        /* Question Content */
        .question-main-content {
            flex: 1;
        }

        .question-detail-title {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 24px;
            color: #2c3e50;
            line-height: 1.3;
        }

        .question-detail-meta {
            display: flex;
            gap: 24px;
            margin-bottom: 30px;
            padding-bottom: 24px;
            border-bottom: 2px solid #f0f0f0;
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #666;
            font-size: 15px;
            font-weight: 500;
        }

        .meta-item i {
            color: #667eea;
            font-size: 16px;
        }

        .meta-item strong {
            color: #333;
        }

        /* Tags */
        .question-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 30px;
        }

        .tag {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 18px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            text-transform: lowercase;
            box-shadow: 0 3px 10px rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
        }

        .tag:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        /* Question Body */
        .question-body {
            font-size: 17px;
            line-height: 1.9;
            color: #444;
            margin-bottom: 30px;
            white-space: pre-wrap;
            background: #f8f9fa;
            padding: 25px;
            border-radius: 12px;
            border-left: 4px solid #667eea;
        }

        .question-body p {
            margin-bottom: 15px;
        }

        .question-body ul {
            margin-left: 25px;
            margin-bottom: 15px;
        }

        .question-body li {
            margin-bottom: 8px;
        }

        /* Action Buttons */
        .question-actions {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            padding-top: 24px;
            border-top: 2px solid #f0f0f0;
        }

        .action-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            border: 2px solid #e0e0e0;
            background: white;
            border-radius: 10px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            color: #666;
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            border-color: #667eea;
            color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
        }

        /* Author Card */
        .question-author {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 25px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 20px;
            margin-top: 30px;
            border: 2px solid #e9ecef;
        }

        .author-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            border: 4px solid #667eea;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .author-info {
            flex: 1;
        }

        .author-name {
            font-weight: 700;
            font-size: 18px;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .author-stats {
            display: flex;
            gap: 20px;
            font-size: 14px;
            color: #666;
        }

        .author-stats span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .author-stats i {
            color: #667eea;
        }

        /* Answers Section */
        .answers-section {
            background: white;
            border-radius: 16px;
            padding: 45px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }

        .answers-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            padding-bottom: 24px;
            border-bottom: 3px solid #f0f0f0;
        }

        .answers-header h2 {
            font-size: 28px;
            font-weight: 800;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .answers-header h2::before {
            content: '';
            width: 5px;
            height: 32px;
            background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
        }

        .sort-select {
            padding: 10px 18px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            background: white;
            color: #666;
            transition: all 0.3s ease;
        }

        .sort-select:hover {
            border-color: #667eea;
        }

        /* Answer Items */
        .answer-item {
            display: flex;
            gap: 35px;
            padding: 35px 0;
            border-bottom: 2px solid #f0f0f0;
            transition: all 0.3s ease;
        }

        .answer-item:last-child {
            border-bottom: none;
        }

        .answer-item:hover {
            background: #fafbfc;
            margin: 0 -20px;
            padding: 35px 20px;
            border-radius: 12px;
        }

        .answer-content {
            flex: 1;
        }

        .answer-body {
            font-size: 16px;
            line-height: 1.9;
            color: #444;
            margin-bottom: 24px;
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
            color: #666;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: 3px solid #28a745;
        }

        .meta-divider {
            color: #ccc;
        }

        /* Accepted Answer */
        .accepted-answer {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 50%);
            padding: 35px;
            border-radius: 16px;
            border: 3px solid #28a745;
            position: relative;
            box-shadow: 0 6px 25px rgba(40, 167, 69, 0.15);
        }

        .accepted-badge {
            position: absolute;
            top: -15px;
            left: 25px;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);
        }

        /* Answer Form */
        .answer-form {
            background: white;
            border-radius: 16px;
            padding: 45px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }

        .answer-form h3 {
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 28px;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .answer-form h3::before {
            content: '✍️';
            font-size: 28px;
        }

        .form-group {
            margin-bottom: 28px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 12px;
            color: #333;
            font-size: 16px;
        }

        .form-group textarea {
            width: 100%;
            min-height: 220px;
            padding: 18px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 15px;
            font-family: inherit;
            resize: vertical;
            transition: all 0.3s ease;
            line-height: 1.6;
        }

        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .submit-btn {
            padding: 16px 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.5);
        }

        .submit-btn:active {
            transform: translateY(-1px);
        }

        .submit-btn:disabled {
            background: linear-gradient(135deg, #ccc 0%, #999 100%);
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .answer-form p {
            font-size: 16px;
            color: #666;
        }

        .answer-form a {
            color: #667eea;
            font-weight: 600;
            text-decoration: none;
        }

        .answer-form a:hover {
            text-decoration: underline;
        }

        /* Footer */
        .footer {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 50px 20px 30px;
            margin-top: 60px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 30px;
        }

        .footer-section h4 {
            font-size: 20px;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .footer-section p {
            line-height: 1.8;
            color: #bbb;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 12px;
        }

        .footer-section ul li a {
            color: #bbb;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-section ul li a:hover {
            color: white;
        }

        .social-links {
            display: flex;
            gap: 15px;
        }

        .social-links a {
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-3px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #bbb;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-menu {
                flex-wrap: wrap;
                justify-content: center;
            }

            .nav-menu li a {
                padding: 8px 12px;
                font-size: 13px;
            }

            .question-detail, 
            .answers-section, 
            .answer-form {
                padding: 25px;
            }

            .question-header-section {
                flex-direction: column;
                gap: 20px;
            }

            .vote-section {
                flex-direction: row;
                justify-content: center;
            }

            .question-detail-title {
                font-size: 26px;
            }

            .answer-item {
                flex-direction: column;
                gap: 20px;
            }

            .answers-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .question-author {
                flex-direction: column;
                text-align: center;
            }

            .author-stats {
                flex-direction: column;
                gap: 8px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Header -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <img src="../../assets/images/logoo.png" alt="ReUseMe">
                <span>ReUseMe</span>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php"><i class="fas fa-home"></i> Accueil</a></li>
                <li><a href="products.php"><i class="fas fa-box"></i> Produits</a></li>
                <li><a href="vendre.php"><i class="fas fa-tag"></i> Vendre</a></li>
                <li><a href="forum.php" class="active"><i class="fas fa-comments"></i> Forum</a></li>
                <li><a href="reclamation.php"><i class="fas fa-exclamation-circle"></i> Réclamation</a></li>
                <li><a href="panier.php"><i class="fas fa-shopping-cart"></i> Panier</a></li>
                <li><a href="user.php"><i class="fas fa-user"></i> User</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="question-detail-container">
        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <a href="index.php"><i class="fas fa-home"></i> Accueil</a>
            <span>/</span>
            <a href="forum.php"><i class="fas fa-comments"></i> Forum</a>
            <span>/</span>
            <span><i class="fas fa-question-circle"></i> Question</span>
        </div>

        <!-- Alert Messages -->
        <div id="alertMessage" class="alert"></div>

        <!-- Question Detail -->
        <div class="question-detail">
            <div class="question-header-section">
                <div class="vote-section">
                    <button class="vote-btn" onclick="handleVote('question', <?= $question['id'] ?>, 1)">
                        <i class="fas fa-chevron-up"></i>
                    </button>
                    <div class="vote-count" id="question-vote-count"><?= $question['votes'] ?></div>
                    <button class="vote-btn" onclick="handleVote('question', <?= $question['id'] ?>, -1)">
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
                            <i class="fas fa-share-alt"></i>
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
                        <?php 
                        $avatarUrl = !empty($question['avatar']) 
                            ? htmlspecialchars($question['avatar']) 
                            : "https://ui-avatars.com/api/?name=" . urlencode($question['username']) . "&background=667eea&color=fff&size=70";
                        ?>
                        <img src="<?= $avatarUrl ?>" alt="<?= htmlspecialchars($question['username']) ?>" class="author-avatar">
                        <div class="author-info">
                            <div class="author-name"><?= htmlspecialchars($question['username']) ?></div>
                            <div class="author-stats">
                                <span><i class="fas fa-medal"></i> <?= $question['points'] ?> points</span>
                                <span><i class="fas fa-question-circle"></i> <?= $question['user_questions'] ?> questions</span>
                                <span><i class="fas fa-comment-dots"></i> <?= $question['user_answers'] ?> réponses</span>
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
                
                <div class="vote-section">
                    <button class="vote-btn" onclick="handleVote('answer', <?= $answer['id'] ?>, 1)">
                        <i class="fas fa-chevron-up"></i>
                    </button>
                    <div class="vote-count" id="answer-vote-count-<?= $answer['id'] ?>"><?= $answer['votes'] ?></div>
                    <button class="vote-btn" onclick="handleVote('answer', <?= $answer['id'] ?>, -1)">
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
                            <span class="meta-divider">•</span>
                            <span class="time-ago"><?= getTimeAgo($answer['created_at']) ?></span>
                        </div>
                        
                        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $question['user_id'] && !$answer['is_accepted']): ?>
                        <button class="action-btn" onclick="acceptAnswer(<?= $answer['id'] ?>, <?= $question['id'] ?>)">
                            <i class="fas fa-check-circle"></i>
                            Accepter cette réponse
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Answer Form -->
        <?php if (isset($_SESSION['user_id'])): ?>
        <div class="answer-form">
            <h3>Votre Réponse</h3>
            <form id="answerForm">
                <input type="hidden" name="question_id" value="<?= $question['id'] ?>">
                <div class="form-group">
                    <label for="answer"><i class="fas fa-pen"></i> Partagez votre expérience et vos conseils</label>
                    <textarea id="answer" name="content" placeholder="Rédigez votre réponse ici...&#10;&#10;Soyez précis et détaillé dans vos explications.&#10;N'hésitez pas à partager des liens utiles ou des exemples concrets." required></textarea>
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
                <a href="login.php?redirect=question-detail.php?id=<?= $question['id'] ?>">
                    <i class="fas fa-sign-in-alt"></i> Se connecter
                </a> 
                ou 
                <a href="register.php">
                    <i class="fas fa-user-plus"></i> S'inscrire
                </a>
            </p>
        </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>🌱 À Propos</h4>
                    <p>ReUseMe est la plateforme d'échange et de vente d'objets d'occasion qui favorise la consommation responsable.</p>
                </div>
                <div class="footer-section">
                    <h4>🔗 Liens Rapides</h4>
                    <ul>
                        <li><a href="products.php">Produits</a></li>
                        <li><a href="forum.php">Forum</a></li>
                        <li><a href="#">Contact</a></li>
                        <li><a href="#">CGU</a></li>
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
                <p>&copy; 2025 ReUseMe. Tous droits réservés. Fait avec ❤️ pour l'environnement</p>
            </div>
        </div>
    </footer>

    <script>
        // Answer form submission
        <?php if (isset($_SESSION['user_id'])): ?>
        document.getElementById('answerForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submitAnswerBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Publication...';
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch('submit-answer.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showAlert(result.message, 'success');
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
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
        
        // Vote handling
        async function handleVote(type, id, vote) {
            <?php if (!isset($_SESSION['user_id'])): ?>
                showAlert('Vous devez être connecté pour voter.', 'error');
                return;
            <?php endif; ?>
            
            try {
                const formData = new FormData();
                formData.append('type', type);
                formData.append('id', id);
                formData.append('vote', vote);
                
                const response = await fetch('handle-vote.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    location.reload();
                } else {
                    showAlert(result.message, 'error');
                }
            } catch (error) {
                showAlert('Une erreur est survenue.', 'error');
            }
        }
        
        // Accept answer
        async function acceptAnswer(answerId, questionId) {
            if (!confirm('Voulez-vous marquer cette réponse comme acceptée ?')) {
                return;
            }
            
            try {
                const formData = new FormData();
                formData.append('answer_id', answerId);
                formData.append('question_id', questionId);
                
                const response = await fetch('accept-answer.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showAlert(result.message, 'success');
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    showAlert(result.message, 'error');
                }
            } catch (error) {
                showAlert('Une erreur est survenue.', 'error');
            }
        }
        
        function showAlert(message, type) {
            const alertDiv = document.getElementById('alertMessage');
            alertDiv.className = `alert alert-${type} show`;
            alertDiv.innerHTML = message;
            
            setTimeout(() => {
                alertDiv.classList.remove('show');
            }, 5000);
            
            alertDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    </script>
</body>
</html>

<?php
// Helper function for time ago
function getTimeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    
    if ($diff < 60) {
        return "Il y a quelques secondes";
    } elseif ($diff < 3600) {
        $minutes = floor($diff / 60);
        return "Il y a " . $minutes . " minute" . ($minutes > 1 ? 's' : '');
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return "Il y a " . $hours . " heure" . ($hours > 1 ? 's' : '');
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return "Il y a " . $days . " jour" . ($days > 1 ? 's' : '');
    } else {
        return date('d/m/Y à H:i', $timestamp);
    }
}
?>