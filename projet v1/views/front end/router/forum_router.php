<?php
/**
 * ROUTEUR FORUM
 * Ce fichier doit être placé dans /views/front end/forum.php
 * Il agit comme un routeur entre le frontend et le controller
 */

session_start();

// Inclure le contrôleur
require_once __DIR__ . '/../../controllers/ForumController.php';

// Créer une instance du contrôleur
$controller = new ForumController();

// Récupérer l'action demandée
$action = $_GET['action'] ?? 'index';

// Router les requêtes vers les bonnes méthodes
switch ($action) {
    case 'show':
        // Afficher une question spécifique
        $id = intval($_GET['id'] ?? 0);
        if ($id > 0) {
            $controller->showQuestion($id);
        } else {
            header("Location: forum.php");
        }
        break;
    
    case 'new':
        // Afficher le formulaire de nouvelle question
        $controller->newQuestion();
        break;
    
    case 'submit':
        // Soumettre une nouvelle question (API)
        $controller->submitQuestion();
        break;
    
    case 'answer':
        // Soumettre une réponse (API)
        $controller->submitAnswer();
        break;
    
    case 'vote':
        // Voter (API)
        $controller->handleVote();
        break;
    
    case 'accept':
        // Accepter une réponse (API)
        $controller->acceptAnswer();
        break;
    
    default:
        // Page d'accueil du forum
        $controller->index();
}
?>