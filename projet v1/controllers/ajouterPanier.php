<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // === AJOUTER AU PANIER ===
        if (isset($_POST['ajouter_panier'])) {
            $produit_id = $_POST['produit_id'] ?? null;
            $produit_nom = $_POST['produit_nom'] ?? null;
            $produit_prix = $_POST['produit_prix'] ?? null;
            $produit_image = $_POST['produit_image'] ?? null;
            $produit_categorie = $_POST['produit_categorie'] ?? null;
            $quantite = isset($_POST['quantite']) ? intval($_POST['quantite']) : 1;

            // Validation
            if (empty($produit_id) || empty($produit_nom) || empty($produit_prix)) {
                throw new Exception("Données du produit incomplètes");
            }

            // Initialiser le panier s'il n'existe pas
            if (!isset($_SESSION['panier'])) {
                $_SESSION['panier'] = [];
            }

            // Vérifier si le produit existe déjà dans le panier
            $produit_existe = false;
            foreach ($_SESSION['panier'] as &$item) {
                if ($item['id'] == $produit_id && $item['categorie'] == $produit_categorie) {
                    $item['quantite'] += $quantite;
                    $produit_existe = true;
                    break;
                }
            }

            // Ajouter si le produit n'existe pas
            if (!$produit_existe) {
                $_SESSION['panier'][] = [
                    'id' => $produit_id,
                    'nom' => $produit_nom,
                    'prix' => floatval($produit_prix),
                    'image' => $produit_image,
                    'categorie' => $produit_categorie,
                    'quantite' => $quantite
                ];
            }

            $_SESSION['success'] = "Produit ajouté au panier avec succès !";

            // Redirection intelligente selon la catégorie
            $referer = $_SERVER['HTTP_REFERER'] ?? '../../views/front end/cartt.php';
            if (!isset($_SERVER['HTTP_REFERER'])) {
                switch ($produit_categorie) {
                    case 'accessoire':
                        $referer = '../../views/front end/list_accessoires.php';
                        break;
                    case 'vetement':
                        $referer = '../../views/front end/list_vetement.php';
                        break;
                    case 'electronique':
                        $referer = '../../views/front end/list_electronique.php';
                        break;
                    default:
                        $referer = '../../views/front end/cartt.php';
                }
            }

            header("Location: $referer");
            exit();
        }

        // === METTRE À JOUR QUANTITÉ ===
        if (isset($_POST['action']) && $_POST['action'] === 'update_quantity') {
            $index = intval($_POST['index']);
            $quantite = intval($_POST['quantite']);

            if (isset($_SESSION['panier'][$index]) && $quantite > 0) {
                $_SESSION['panier'][$index]['quantite'] = $quantite;
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Quantité invalide']);
            }
            exit();
        }

        // === SUPPRIMER UN PRODUIT ===
        if (isset($_POST['action']) && $_POST['action'] === 'remove_item') {
            $index = intval($_POST['index']);

            if (isset($_SESSION['panier'][$index])) {
                unset($_SESSION['panier'][$index]);
                // Réindexer le tableau pour éviter les trous
                $_SESSION['panier'] = array_values($_SESSION['panier']);
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Produit non trouvé']);
            }
            exit();
        }

        // === VIDER LE PANIER ===
        if (isset($_POST['action']) && $_POST['action'] === 'clear_cart') {
            $_SESSION['panier'] = [];
            echo json_encode(['success' => true]);
            exit();
        }

    } catch (Exception $e) {
        $_SESSION['error'] = "Erreur : " . $e->getMessage();
        $referer = $_SERVER['HTTP_REFERER'] ?? '../../views/front end/cartt.php';
        header("Location: $referer");
        exit();
    }

} else {
    // === REDIRECTION PAR DÉFAUT EN GET ===
    if (isset($_GET['categorie'])) {
        switch ($_GET['categorie']) {
            case 'accessoires':
                header("Location: ../../views/front end/list_accessoires.php");
                break;
            case 'vetements':
                header("Location: ../../views/front end/list_vetements.php");
                break;
            case 'electronique':
                header("Location: ../../views/front end/list_electronique.php");
                break;
            default:
                header("Location: ../../views/front end/cartt.php");
        }
    } else {
        header("Location: ../../views/front end/cartt.php");
    }
    exit();
}
?>
