<?php
session_start();
require_once __DIR__ . '/../../controllers/ForumController.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=new-question.php");
    exit();
}

$controller = new ForumController();
$categories = $controller->forumModel->getCategories();

// Get old input if validation failed
$oldInput = $_SESSION['old_input'] ?? [];
unset($_SESSION['old_input']);

// Get error/success messages
$error = $_SESSION['error'] ?? '';
$success = $_SESSION['success'] ?? '';
unset($_SESSION['error'], $_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poser une Question - Forum ReUseMe</title>
    <link rel="stylesheet" href="./css/forum-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .new-question-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }

        .page-header p {
            color: #666;
            font-size: 16px;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .form-card {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            margin-bottom: 30px;
        }

        .form-section {
            margin-bottom: 35px;
        }

        .form-section:last-child {
            margin-bottom: 0;
        }

        .form-section-title {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-section-title i {
            color: #FF9500;
        }

        .form-section-description {
            color: #666;
            font-size: 14px;
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #FF9500;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
            font-size: 15px;
        }

        .form-label .required {
            color: #f44336;
        }

        .form-input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            font-family: inherit;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .form-input:focus {
            outline: none;
            border-color: #FF9500;
            box-shadow: 0 0 0 3px rgba(255, 149, 0, 0.1);
        }

        .form-textarea {
            min-height: 250px;
            resize: vertical;
        }

        .char-counter {
            text-align: right;
            font-size: 13px;
            color: #999;
            margin-top: 5px;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }

        .category-option {
            position: relative;
        }

        .category-option input[type="radio"] {
            position: absolute;
            opacity: 0;
        }

        .category-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            padding: 20px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
        }

        .category-option input[type="radio"]:checked + .category-label {
            border-color: #FF9500;
            background: #fff5e6;
        }

        .category-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .category-name {
            font-weight: 600;
            font-size: 14px;
            color: #333;
            text-align: center;
        }

        .tags-input-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            min-height: 60px;
            transition: all 0.3s ease;
        }

        .tags-input-container:focus-within {
            border-color: #FF9500;
            box-shadow: 0 0 0 3px rgba(255, 149, 0, 0.1);
        }

        .tag-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            background: #FF9500;
            color: white;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
        }

        .tag-remove {
            cursor: pointer;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            transition: background 0.3s ease;
        }

        .tag-remove:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        .tag-input {
            flex: 1;
            min-width: 150px;
            border: none;
            outline: none;
            font-size: 14px;
            padding: 8px;
        }

        .tips-box {
            background: #e3f2fd;
            border: 2px solid #2196f3;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
        }

        .tips-box h4 {
            color: #1565c0;
            font-size: 16px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tips-box ul {
            list-style: none;
            padding-left: 0;
        }

        .tips-box li {
            color: #333;
            font-size: 14px;
            margin-bottom: 10px;
            padding-left: 25px;
            position: relative;
        }

        .tips-box li:before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #2196f3;
            font-weight: bold;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            padding-top: 30px;
            border-top: 2px solid #f0f0f0;
        }

        .btn-submit {
            flex: 1;
            padding: 16px 35px;
            background: #FF9500;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-submit:hover {
            background: #e68500;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 149, 0, 0.3);
        }

        .btn-cancel {
            padding: 16px 35px;
            background: white;
            color: #666;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-cancel:hover {
            border-color: #999;
            color: #333;
        }

        @media (max-width: 768px) {
            .form-card {
                padding: 25px;
            }

            .category-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .btn-submit, .btn-cancel {
                width: 100%;
            }
        }
    </style>
</head>
<body>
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
    <div class="new-question-container">
        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <a href="index.php">Accueil</a>
            <span>/</span>
            <a href="forum.php">Forum</a>
            <span>/</span>
            <span>Nouvelle Question</span>
        </div>

        <!-- Page Header -->
        <div class="page-header">
            <h1>Poser une Question</h1>
            <p>Partagez votre question avec la communauté ReUseMe</p>
        </div>

        <!-- Alert Messages -->
        <?php if ($error): ?>
        <div class="alert alert-error">
            <?= $error ?>
        </div>
        <?php endif; ?>

        <?php if ($success): ?>
        <div class="alert alert-success">
            <?= $success ?>
        </div>
        <?php endif; ?>

        <!-- Tips Box -->
        <div class="tips-box">
            <h4><i class="fas fa-lightbulb"></i> Conseils pour une bonne question</h4>
            <ul>
                <li>Soyez précis et clair dans votre titre</li>
                <li>Décrivez votre problème ou situation en détail</li>
                <li>Ajoutez des informations sur ce que vous avez déjà essayé</li>
                <li>Choisissez les bonnes catégories et tags pour faciliter les réponses</li>
                <li>Relisez votre question avant de la publier</li>
            </ul>
        </div>

        <!-- Question Form -->
        <form action="submit-question.php" method="POST">
            <div class="form-card">
                <!-- Title Section -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-heading"></i>
                        Titre de votre question
                    </div>
                    <div class="form-section-description">
                        Rédigez un titre clair et concis qui résume votre question. Un bon titre aide les autres membres à comprendre rapidement votre besoin.
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            Titre <span class="required">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="title"
                            id="titleInput"
                            class="form-input" 
                            placeholder="Ex: Comment réparer un écran de smartphone cassé ?"
                            maxlength="150"
                            value="<?= htmlspecialchars($oldInput['title'] ?? '') ?>"
                            required
                        >
                        <div class="char-counter" id="titleCounter">0 / 150 caractères</div>
                    </div>
                </div>

                <!-- Category Section -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-folder"></i>
                        Catégorie
                    </div>
                    <div class="form-section-description">
                        Sélectionnez la catégorie qui correspond le mieux à votre question.
                    </div>
                    <div class="category-grid">
                        <?php foreach ($categories as $category): ?>
                        <div class="category-option">
                            <input type="radio" 
                                   name="category_id" 
                                   id="cat-<?= $category['id'] ?>" 
                                   value="<?= $category['id'] ?>" 
                                   <?= (isset($oldInput['category_id']) && $oldInput['category_id'] == $category['id']) ? 'checked' : '' ?>
                                   required>
                            <label for="cat-<?= $category['id'] ?>" class="category-label">
                                <div class="category-icon" style="background: <?= htmlspecialchars($category['color']) ?>;">
                                    <?= $category['icon'] ?>
                                </div>
                                <span class="category-name"><?= htmlspecialchars($category['name']) ?></span>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Description Section -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-align-left"></i>
                        Description détaillée
                    </div>
                    <div class="form-section-description">
                        Décrivez votre question ou problème en détail. Plus vous fournissez d'informations, meilleures seront les réponses.
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            Votre question <span class="required">*</span>
                        </label>
                        <textarea 
                            name="content"
                            id="contentInput"
                            class="form-input form-textarea" 
                            placeholder="Décrivez votre question en détail...&#10;&#10;• Quel est le contexte ?&#10;• Qu'avez-vous déjà essayé ?&#10;• Quelles sont vos contraintes ?&#10;• Quels résultats espérez-vous ?"
                            required
                        ><?= htmlspecialchars($oldInput['content'] ?? '') ?></textarea>
                        <div class="char-counter" id="contentCounter">0 / 5000 caractères</div>
                    </div>
                </div>

                <!-- Tags Section -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-tags"></i>
                        Tags
                    </div>
                    <div class="form-section-description">
                        Ajoutez jusqu'à 5 tags pour faciliter la découverte de votre question (appuyez sur Entrée après chaque tag).
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            Tags (max 5)
                        </label>
                        <div class="tags-input-container" id="tagsContainer">
                            <input 
                                type="text" 
                                class="tag-input" 
                                id="tagInput"
                                placeholder="Ex: smartphone, écran, iPhone..."
                            >
                        </div>
                        <input type="hidden" name="tags" id="tagsHidden" value="<?= htmlspecialchars($oldInput['tags'] ?? '') ?>">
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i>
                        Publier ma question
                    </button>
                    <button type="button" class="btn-cancel" onclick="location.href='forum.php'">
                        Annuler
                    </button>
                </div>
            </div>
        </form>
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
        // Tags functionality
        const tagsContainer = document.getElementById('tagsContainer');
        const tagInput = document.getElementById('tagInput');
        const tagsHidden = document.getElementById('tagsHidden');
        let tags = [];
        const maxTags = 5;

        // Load existing tags if any
        if (tagsHidden.value) {
            tags = tagsHidden.value.split(',').filter(t => t.trim() !== '');
            renderTags();
        }

        tagInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && tagInput.value.trim() !== '') {
                e.preventDefault();
                addTag(tagInput.value.trim());
                tagInput.value = '';
            }
        });

        function addTag(tagText) {
            if (tags.length >= maxTags) {
                alert(`Vous ne pouvez ajouter que ${maxTags} tags maximum.`);
                return;
            }

            if (tags.includes(tagText)) {
                alert('Ce tag existe déjà.');
                return;
            }

            tags.push(tagText);
            updateHiddenInput();
            renderTags();
        }

        function removeTag(tagText) {
            tags = tags.filter(tag => tag !== tagText);
            updateHiddenInput();
            renderTags();
        }

        function updateHiddenInput() {
            tagsHidden.value = tags.join(',');
        }

        function renderTags() {
            // Remove all tags except input
            const existingTags = tagsContainer.querySelectorAll('.tag-item');
            existingTags.forEach(tag => tag.remove());

            // Add tags back
            tags.forEach(tag => {
                const tagElement = document.createElement('div');
                tagElement.className = 'tag-item';
                tagElement.innerHTML = `
                    ${tag}
                    <span class="tag-remove" onclick="removeTag('${tag}')">×</span>
                `;
                tagsContainer.insertBefore(tagElement, tagInput);
            });
        }

        // Character counters
        const titleInput = document.getElementById('titleInput');
        const titleCounter = document.getElementById('titleCounter');
        const contentInput = document.getElementById('contentInput');
        const contentCounter = document.getElementById('contentCounter');

        function updateCounter(input, counter, maxLength) {
            counter.textContent = `${input.value.length} / ${maxLength} caractères`;
        }

        titleInput.addEventListener('input', () => updateCounter(titleInput, titleCounter, 150));
        contentInput.addEventListener('input', () => updateCounter(contentInput, contentCounter, 5000));

        // Initialize counters
        updateCounter(titleInput, titleCounter, 150);
        updateCounter(contentInput, contentCounter, 5000);
    </script>
</body>
</html>