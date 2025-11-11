<?php
// edit-electronique.php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../../controllers/electroniqueC.php';
require_once '../../models/electronique.php';

$message = '';
$electronique = null;

// DEBUG: Afficher les données GET
echo "<!-- DEBUG GET: " . print_r($_GET, true) . " -->";

try {
    $electroniqueController = new electroniqueC();
    
    // Vérifier si l'ID est présent
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        // Rediriger vers la liste avec message d'erreur
        $_SESSION['error'] = "ID du produit électronique non spécifié";
        header('Location: view_electronique.php');
        exit();
    }
    
    $id_electronique = intval($_GET['id']);
    echo "<!-- DEBUG ID reçu: $id_electronique -->";
    
    if ($id_electronique <= 0) {
        throw new Exception("ID invalide: $id_electronique");
    }
    
    // Récupérer le produit électronique
    $electronique = $electroniqueController->getElectroniqueById($id_electronique);
    
    if (!$electronique) {
        $_SESSION['error'] = "Produit électronique non trouvé avec l'ID: $id_electronique";
        header('Location: view_electronique.php');
        exit();
    }
    
    echo "<!-- DEBUG Produit trouvé - ID: " . $electronique->getIdProduit() . ", Nom: " . $electronique->getNom() . " -->";
    
} catch (Exception $e) {
    $_SESSION['error'] = "Erreur: " . $e->getMessage();
    header('Location: view_electronique.php');
    exit();
}

// DEBUG: Afficher les données POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<!-- DEBUG POST: " . print_r($_POST, true) . " -->";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        echo "<!-- DEBUG: Formulaire soumis -->";
        
        // Validation des données
        $nom = htmlspecialchars($_POST['nom'] ?? '');
        $image_url = htmlspecialchars($_POST['image_url'] ?? '');
        $description = htmlspecialchars($_POST['description'] ?? '');
        $prix = floatval($_POST['prix'] ?? 0);
        $etat = htmlspecialchars($_POST['etat'] ?? '');
        
        echo "<!-- DEBUG: Données validées - Nom: $nom, Prix: $prix -->";
        
        if (empty($nom) || empty($description) || $prix <= 0) {
            throw new Exception('Veuillez remplir tous les champs obligatoires correctement');
        }
        
        // Mettre à jour le produit électronique
        $electronique->setNom($nom);
        $electronique->setImageUrl($image_url);
        $electronique->setDescription($description);
        $electronique->setPrix($prix);
        $electronique->setEtat($etat);
        
        $result = $electroniqueController->modifierElectronique($electronique);
        echo "<!-- DEBUG: Produit électronique modifié avec succès -->";
        
        // Redirection avec message de succès
        $_SESSION['success'] = "Produit électronique modifié avec succès!";
        header('Location: view_electronique.php');
        exit();
        
    } catch (Exception $e) {
        $message = '<div class="message error">Erreur : ' . $e->getMessage() . '</div>';
        echo "<!-- DEBUG: Erreur - " . $e->getMessage() . " -->";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un Produit Électronique - ReUseMe</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --main-orange: #FFA500;
            --accent-orange: #FF8C00;
            --light-orange: #FFF3E0;
            --text-dark: #5D4037;
            --card-shadow: 0 10px 30px rgba(0,0,0,0.08);
            --orange-gradient: linear-gradient(135deg, #FFA500, #FF8C00, #FF6B00);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--light-orange) 0%, #FFECB3 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 4px 30px rgba(255, 140, 0, 0.15);
            backdrop-filter: blur(15px);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }

        .navbar ul { 
            display: flex; 
            list-style: none; 
            gap: 20px; 
            align-items: center; 
            margin: 0; 
            padding: 0; 
        }

        .navbar ul li a {
            font-weight: 500;
            color: var(--text-dark);
            transition: 0.3s;
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
        }

        .navbar ul li a:hover {
            color: var(--main-orange);
            background: rgba(255, 165, 0, 0.1);
        }

        .main-container {
            max-width: 1200px;
            margin: 80px auto 30px;
            padding: 0 20px;
            width: 100%;
        }

        .content-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            padding: 40px;
            border: 2px solid var(--main-orange);
            max-width: 600px;
            margin: 0 auto;
        }

        .main-title {
            text-align: center;
            margin-bottom: 30px;
        }

        .main-title h1 {
            font-size: 2.3rem;
            font-weight: 700;
            background: var(--orange-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
        }

        .info-box {
            background: rgba(255, 248, 225, 0.8);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 25px;
            border-left: 4px solid var(--main-orange);
            text-align: center;
        }

        .info-box p {
            margin: 8px 0;
            color: var(--text-dark);
            font-size: 0.95rem;
            font-weight: 500;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.95rem;
        }

        input, textarea, select {
            width: 100%;
            padding: 14px;
            border: 2px solid #FFD180;
            border-radius: 12px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: var(--main-orange);
            box-shadow: 0 0 0 3px rgba(255, 165, 0, 0.1);
            transform: translateY(-2px);
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 16px;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            text-decoration: none;
            font-family: 'Poppins', sans-serif;
        }

        .btn-submit {
            background: var(--orange-gradient);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 140, 0, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255, 140, 0, 0.4);
        }

        .btn-cancel {
            background: linear-gradient(135deg, #95a5a6, #7f8c8d);
            color: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .btn-cancel:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.2);
        }

        .required {
            color: #ff4757;
        }

        .message {
            padding: 15px;
            margin: 20px 0;
            border-radius: 10px;
            text-align: center;
            font-weight: 500;
        }

        .message.error {
            background: #ffe6e6;
            border: 1px solid #ff4757;
            color: #ff4757;
        }

        .error-message {
            text-align: center;
            padding: 40px;
            color: var(--text-dark);
        }

        .error-message i {
            font-size: 3rem;
            color: #ff4757;
            margin-bottom: 20px;
            display: block;
        }

        .image-preview {
            margin-top: 10px;
            text-align: center;
        }

        .image-preview img {
            max-width: 200px;
            max-height: 200px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            display: none;
        }

        @media (max-width: 768px) {
            .main-container {
                margin: 70px auto 20px;
                padding: 0 15px;
            }
            
            .content-card {
                padding: 25px;
            }
            
            .btn-group {
                flex-direction: column;
            }
            
            .navbar {
                padding: 12px 20px;
            }
            
            .navbar ul {
                gap: 10px;
            }
        }

        @media (max-width: 480px) {
            .main-title h1 {
                font-size: 1.8rem;
            }
            
            .content-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <ul>
            <li><a href="index.html">Accueil</a></li>
            <li><a href="products.html">Produits</a></li>
            <li><a href="about.html">À propos</a></li>
            <li><a href="contact.html">Contact</a></li>
        </ul>
    </div>

    <div class="main-container">
        <div class="content-card">
            <div class="main-title">
                <h1><i class="fas fa-edit"></i> Modifier le Produit Électronique</h1>
            </div>
            
            <?php if (!$electronique): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h3>Produit électronique non trouvé</h3>
                    <p><a href="view_electronique.php" class="btn btn-cancel" style="display: inline-block; margin-top: 15px;">
                        <i class="fas fa-arrow-left"></i> Retour à la liste
                    </a></p>
                </div>
            <?php else: ?>
                <div class="info-box">
                    <p><strong><i class="fas fa-hashtag"></i> ID :</strong> <?php echo $electronique->getIdProduit(); ?></p>
                    <p><strong><i class="far fa-calendar"></i> Date de publication :</strong> <?php echo date('d/m/Y H:i', strtotime($electronique->getDatePublication())); ?></p>
                </div>
                
                <?php echo $message; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="nom">Nom du produit <span class="required">*</span>:</label>
                        <input type="text" id="nom" name="nom" required 
                               placeholder="Ex: iPhone 15, Samsung TV, MacBook Pro..."
                               value="<?php echo htmlspecialchars($electronique->getNom()); ?>">
                    </div>

                    <div class="form-group">
                        <label for="image_url">URL de l'image :</label>
                        <input type="url" id="image_url" name="image_url" 
                               placeholder="https://exemple.com/image.jpg"
                               value="<?php echo htmlspecialchars($electronique->getImageUrl()); ?>">
                        <div class="image-preview">
                            <img id="imagePreview" src="<?php echo htmlspecialchars($electronique->getImageUrl()); ?>" alt="Aperçu de l'image">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Description <span class="required">*</span>:</label>
                        <textarea id="description" name="description" required 
                                  placeholder="Décrivez le produit électronique..."><?php echo htmlspecialchars($electronique->getDescription()); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="prix">Prix (DTN) <span class="required">*</span>:</label>
                        <input type="number" id="prix" name="prix" step="0.01" min="0.01" required 
                               placeholder="499.99"
                               value="<?php echo htmlspecialchars($electronique->getPrix()); ?>">
                    </div>

                    <div class="form-group">
                        <label for="etat">État <span class="required">*</span>:</label>
                        <select id="etat" name="etat" required>
                            <option value="">Sélectionnez un état</option>
                            <option value="Neuf" <?php echo $electronique->getEtat() === 'Neuf' ? 'selected' : ''; ?>>Neuf</option>
                            <option value="Très bon état" <?php echo $electronique->getEtat() === 'Très bon état' ? 'selected' : ''; ?>>Très bon état</option>
                            <option value="Bon état" <?php echo $electronique->getEtat() === 'Bon état' ? 'selected' : ''; ?>>Bon état</option>
                            <option value="Reconditionné" <?php echo $electronique->getEtat() === 'Reconditionné' ? 'selected' : ''; ?>>Reconditionné</option>
                            <option value="En panne" <?php echo $electronique->getEtat() === 'En panne' ? 'selected' : ''; ?>>En panne</option>
                        </select>
                    </div>

                    <div class="btn-group">
                        <button type="submit" class="btn btn-submit">
                            <i class="fas fa-save"></i> Enregistrer les modifications
                        </button>
                        <a href="view_electronique.php" class="btn btn-cancel">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Validation côté client
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const prix = parseFloat(document.getElementById('prix').value);
                const nom = document.getElementById('nom').value.trim();
                const description = document.getElementById('description').value.trim();
                const etat = document.getElementById('etat').value;
                
                let errors = [];
                
                if (!nom) {
                    errors.push('Le nom est requis');
                }
                
                if (!description) {
                    errors.push('La description est requise');
                }
                
                if (!prix || prix <= 0) {
                    errors.push('Le prix doit être supérieur à 0');
                }
                
                if (!etat) {
                    errors.push('L\'état est requis');
                }
                
                if (errors.length > 0) {
                    e.preventDefault();
                    alert('Erreurs :\n' + errors.join('\n'));
                }
            });
        }

        // Aperçu de l'image en temps réel
        const imageInput = document.getElementById('image_url');
        if (imageInput) {
            imageInput.addEventListener('input', function(e) {
                const url = e.target.value;
                const preview = document.getElementById('imagePreview');
                
                if (url) {
                    preview.src = url;
                    preview.style.display = 'block';
                    preview.onerror = function() {
                        preview.style.display = 'none';
                        console.log('Image non trouvée');
                    };
                } else {
                    preview.style.display = 'none';
                }
            });
        }

        // Afficher l'image actuelle si elle existe
        document.addEventListener('DOMContentLoaded', function() {
            const currentImage = "<?php echo htmlspecialchars($electronique ? $electronique->getImageUrl() : ''); ?>";
            const preview = document.getElementById('imagePreview');
            
            if (currentImage && currentImage.trim() !== '') {
                preview.src = currentImage;
                preview.style.display = 'block';
                preview.onerror = function() {
                    preview.style.display = 'none';
                };
            }

            // Animation d'entrée des champs
            const inputs = document.querySelectorAll('input, textarea, select');
            inputs.forEach((input, index) => {
                input.style.opacity = '0';
                input.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    input.style.transition = 'all 0.5s ease';
                    input.style.opacity = '1';
                    input.style.transform = 'translateY(0)';
                }, index * 100);
            });

            // Focus sur le premier champ
            const nomInput = document.getElementById('nom');
            if (nomInput) {
                nomInput.focus();
            }
        });
    </script>
</body>
</html>