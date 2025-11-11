<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/ForumController.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

try {
    // Récupérer les données du formulaire
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category = $_POST['category'] ?? '';
    $tags = isset($_POST['tags']) ? json_decode($_POST['tags'], true) : [];

    // Validation
    $errors = [];

    if (empty($title)) {
        $errors[] = "Le titre est requis";
    } elseif (strlen($title) > 255) {
        $errors[] = "Le titre ne peut pas dépasser 255 caractères";
    }

    if (empty($content)) {
        $errors[] = "Le contenu est requis";
    }

    if (empty($category)) {
        $errors[] = "La catégorie est requise";
    }

    if (!empty($errors)) {
        echo json_encode(['success' => false, 'errors' => $errors]);
        exit;
    }

    // Récupérer l'ID de la catégorie
    $db = new Database();
    $conn = $db->getConnection();
    
    $stmt = $conn->prepare("SELECT id FROM forum_categories WHERE slug = :slug");
    $stmt->bindParam(':slug', $category);
    $stmt->execute();
    $categoryData = $stmt->fetch();

    if (!$categoryData) {
        echo json_encode(['success' => false, 'message' => 'Catégorie invalide']);
        exit;
    }

    // Créer la question
    $forumController = new ForumController();
    $questionData = [
        'user_id' => getCurrentUserId(),
        'category_id' => $categoryData['id'],
        'title' => $title,
        'content' => $content,
        'tags' => $tags
    ];

    $questionId = $forumController->createQuestion($questionData);

    if ($questionId) {
        echo json_encode([
            'success' => true,
            'message' => 'Question publiée avec succès',
            'question_id' => $questionId
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Erreur lors de la création de la question'
        ]);
    }

} catch (Exception $e) {
    error_log("Error in submit-question.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Une erreur est survenue. Veuillez réessayer.'
    ]);
}
?>