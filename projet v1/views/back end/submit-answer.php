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
    $questionId = intval($_POST['question_id'] ?? 0);
    $content = trim($_POST['content'] ?? '');

    // Validation
    if ($questionId <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID de question invalide']);
        exit;
    }

    if (empty($content)) {
        echo json_encode(['success' => false, 'message' => 'Le contenu est requis']);
        exit;
    }

    // Créer la réponse
    $forumController = new ForumController();
    $answerData = [
        'question_id' => $questionId,
        'user_id' => getCurrentUserId(),
        'content' => $content
    ];

    $result = $forumController->createAnswer($answerData);

    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Réponse publiée avec succès'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Erreur lors de la création de la réponse'
        ]);
    }

} catch (Exception $e) {
    error_log("Error in submit-answer.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Une erreur est survenue. Veuillez réessayer.'
    ]);
}
?>