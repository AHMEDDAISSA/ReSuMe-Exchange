<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum - ReUseMe</title>
    <link rel="stylesheet" href="./css/forum-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="background-animations">
        <div class="floating-object"></div>
        <div class="floating-object"></div>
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

    <!-- Forum Header -->
    <section class="forum-header">
        <div class="container">
            <h1>Forum Communautaire</h1>
            <p>Partagez vos idées, posez vos questions et aidez la communauté ReUseMe</p>
        </div>
    </section>

    <!-- Main Forum Content -->
    <div class="container forum-container">
        <div class="forum-layout">
            <!-- Sidebar -->
            <aside class="forum-sidebar">
                <div class="sidebar-section">
                    <h3>Navigation</h3>
                    <ul class="sidebar-menu">
                        <li><a href="forum.php" class="<?= empty($_GET['filter']) || $_GET['filter'] === 'all' ? 'active' : '' ?>"><i class="fas fa-home"></i> Accueil</a></li>
                        <li><a href="forum.php?filter=popular" class="<?= ($_GET['filter'] ?? '') === 'popular' ? 'active' : '' ?>"><i class="fas fa-fire"></i> Questions Populaires</a></li>
                        <li><a href="forum.php?filter=recent" class="<?= ($_GET['filter'] ?? '') === 'recent' ? 'active' : '' ?>"><i class="fas fa-clock"></i> Récentes</a></li>
                        <li><a href="forum.php?filter=solved" class="<?= ($_GET['filter'] ?? '') === 'solved' ? 'active' : '' ?>"><i class="fas fa-check"></i> Résolues</a></li>
                        <li><a href="forum.php?filter=unanswered" class="<?= ($_GET['filter'] ?? '') === 'unanswered' ? 'active' : '' ?>"><i class="fas fa-question-circle"></i> Sans Réponse</a></li>
                    </ul>
                </div>

                <div class="sidebar-section">
                    <h3>Catégories</h3>
                    <ul class="category-list">
                        <?php foreach ($categories as $category): ?>
                        <li>
                            <a href="forum.php?category=<?= htmlspecialchars($category['slug']) ?>">
                                <span class="cat-icon" style="background: <?= htmlspecialchars($category['color']) ?>;">
                                    <?= $category['icon'] ?>
                                </span>
                                <?= htmlspecialchars($category['name']) ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="sidebar-section stats-box">
                    <h3>Statistiques</h3>
                    <div class="stat-item">
    <span class="stat-number"><?= number_format($stats['total_questions']) ?></span>
    <span class="stat-label">Questions</span>
</div>
<div class="stat-item">
    <span class="stat-number"><?= number_format($stats['total_answers']) ?></span>
    <span class="stat-label">Réponses</span>
</div>
<div class="stat-item">
    <span class="stat-number"><?= number_format($stats['total_members']) ?></span>
    <span class="stat-label">Membres</span>
</div>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="forum-main">
                <!-- Action Bar -->
                <div class="action-bar">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Rechercher dans le forum..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                    </div>
                    <button class="btn-primary" onclick="location.href='new-question.php'">
                        <i class="fas fa-plus"></i> Poser une Question
                    </button>
                </div>

                <!-- Filter Tabs -->
                <div class="filter-tabs">
                    <button class="tab-btn <?= empty($_GET['filter']) || $_GET['filter'] === 'all' ? 'active' : '' ?>" onclick="location.href='forum.php'">Toutes</button>
                    <button class="tab-btn <?= ($_GET['filter'] ?? '') === 'recent' ? 'active' : '' ?>" onclick="location.href='forum.php?filter=recent'">Récentes</button>
                    <button class="tab-btn <?= ($_GET['filter'] ?? '') === 'popular' ? 'active' : '' ?>" onclick="location.href='forum.php?filter=popular'">Populaires</button>
                    <button class="tab-btn <?= ($_GET['filter'] ?? '') === 'unanswered' ? 'active' : '' ?>" onclick="location.href='forum.php?filter=unanswered'">Sans Réponse</button>
                    <button class="tab-btn <?= ($_GET['filter'] ?? '') === 'solved' ? 'active' : '' ?>" onclick="location.href='forum.php?filter=solved'">Résolues</button>
                </div>

                <!-- Questions List -->
                <div class="questions-list">
                    <?php if (empty($questions)): ?>
                        <div style="text-align: center; padding: 60px 20px; color: #666;">
                            <i class="fas fa-inbox" style="font-size: 64px; margin-bottom: 20px; opacity: 0.3;"></i>
                            <h3>Aucune question trouvée</h3>
                            <p>Soyez le premier à poser une question !</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($questions as $question): ?>
                       <article class="question-item">
                     <!-- ADD VOTING SECTION -->
                        <div class="vote-container">
                         <button class="vote-btn vote-up" 
                                    data-type="question" 
                                 data-id="<?= $question['id'] ?>" 
                                    data-vote="1"
                                  <?= isset($question['user_vote']) && $question['user_vote'] == 1 ? 'class="vote-btn vote-up voted"' : '' ?>>
                                <i class="fas fa-chevron-up"></i>
                            </button>
        
                            <span class="vote-count <?= $question['votes'] > 0 ? 'positive' : ($question['votes'] < 0 ? 'negative' : '') ?>">
                                <?= $question['votes'] ?>
                            </span>
        
                            <button class="vote-btn vote-down" 
                                    data-type="question" 
                                    data-id="<?= $question['id'] ?>" 
                                    data-vote="-1"
                                    <?= isset($question['user_vote']) && $question['user_vote'] == -1 ? 'class="vote-btn vote-down voted"' : '' ?>>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                        </div>

                            <div class="question-stats">
                                <div class="stat-box">
                                    <span class="stat-value"><?= $question['votes'] ?></span>
                                    <span class="stat-label">votes</span>
                                </div>
                                <div class="stat-box <?= $question['is_solved'] ? 'solved' : ($question['answer_count'] > 0 ? 'answered' : 'no-answer') ?>">
                                    <?php if ($question['is_solved']): ?>
                                        <i class="fas fa-check"></i>
                                    <?php endif; ?>
                                    <span class="stat-value"><?= $question['answer_count'] ?></span>
                                    <span class="stat-label">réponses</span>
                                </div>
                                <div class="stat-box">
                                    <span class="stat-value"><?= $question['views'] >= 1000 ? number_format($question['views'] / 1000, 1) . 'k' : $question['views'] ?></span>
                                    <span class="stat-label">vues</span>
                                </div>
                            </div>
                            <div class="question-content">
                                <h3 class="question-title">
                                    <a href="question-detail.php?id=<?= $question['id'] ?>"><?= htmlspecialchars($question['title']) ?></a>
                                </h3>
                                <p class="question-excerpt">
                     <?= htmlspecialchars(mb_substr(strip_tags($question['content'] ?? ''), 0, 200)) ?>...
</p>
                                <div class="question-footer">
                                    <div class="question-tags">
                                        <?php foreach ($question['tags'] as $tag): ?>
                                            <span class="tag"><?= htmlspecialchars($tag['name']) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="question-meta">
                                        <?php 
                                        $avatarUrl = !empty($question['avatar']) 
                                            ? htmlspecialchars($question['avatar']) 
                                            : "https://ui-avatars.com/api/?name=" . urlencode($question['username']) . "&background=FF9500&color=fff";
                                        ?>
                                        <img src="<?= $avatarUrl ?>" alt="<?= htmlspecialchars($question['username']) ?>" class="user-avatar">
                                        <span>Posté par <strong><?= htmlspecialchars($question['username']) ?></strong></span>
                                        <span class="meta-divider">•</span>
                                        <span class="time-ago"><?= getTimeAgo($question['created_at']) ?></span>
                                    </div>
                                </div>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <button class="page-btn" onclick="location.href='forum.php?page=<?= $page - 1 ?>&filter=<?= urlencode($filter) ?>&search=<?= urlencode($search) ?>'">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                    <?php else: ?>
                        <button class="page-btn" disabled><i class="fas fa-chevron-left"></i></button>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= min(5, $totalPages); $i++): ?>
                        <button class="page-btn <?= $i === $page ? 'active' : '' ?>" 
                                onclick="location.href='forum.php?page=<?= $i ?>&filter=<?= urlencode($filter) ?>&search=<?= urlencode($search) ?>'">
                            <?= $i ?>
                        </button>
                    <?php endfor; ?>
                    
                    <?php if ($totalPages > 5): ?>
                        <span class="page-dots">...</span>
                        <button class="page-btn" onclick="location.href='forum.php?page=<?= $totalPages ?>&filter=<?= urlencode($filter) ?>&search=<?= urlencode($search) ?>'">
                            <?= $totalPages ?>
                        </button>
                    <?php endif; ?>
                    
                    <?php if ($page < $totalPages): ?>
                        <button class="page-btn" onclick="location.href='forum.php?page=<?= $page + 1 ?>&filter=<?= urlencode($filter) ?>&search=<?= urlencode($search) ?>'">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    <?php else: ?>
                        <button class="page-btn" disabled><i class="fas fa-chevron-right"></i></button>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>À Propos</h4>
                    <p>ReUseMe est la plateforme d'échange et de vente d'objets d'occasion qui favorise la consommation responsable.</p>
                </div>
                <div class="footer-section">
                    <h4>Liens Rapides</h4>
                    <ul>
                        <li><a href="#">Produits</a></li>
                        <li><a href="#">Forum</a></li>
                        <li><a href="#">Contact</a></li>
                        <li><a href="#">CGU</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Nous Suivre</h4>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 ReUseMe. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const searchValue = this.value;
                window.location.href = 'forum.php?search=' + encodeURIComponent(searchValue);
            }
        });
    </script>
    <script>
    document.body.dataset.userLoggedIn = '<?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>';
</script>


<script src="./assets/js/forum-voting.js"></script>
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
        return date('d/m/Y', $timestamp);
    }
}
?>