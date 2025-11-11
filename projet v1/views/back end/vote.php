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
    $votableType = $_POST['type'] ?? ''; // 'question' ou 'answer'
    $votableId = intval($_POST['id'] ?? 0);
    $voteType = intval($_POST['vote'] ?? 0); // 1 pour upvote, -1 pour downvote

    // Validation
    if (!in_array($votableType, ['question', 'answer'])) {
        echo json_encode(['success' => false, 'message' => 'Type invalide']);
        exit;
    }

    if ($votableId <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID invalide']);
        exit;
    }

    if (!in_array($voteType, [1, -1])) {
        echo json_encode(['success' => false, 'message' => 'Vote invalide']);
        exit;
    }

    // Voter
    $forumController = new ForumController();
    $result = $forumController->vote(getCurrentUserId(), $votableType, $votableId, $voteType);

    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Vote enregistré'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Erreur lors du vote'
        ]);
    }

} catch (Exception $e) {
    error_log("Error in vote.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Une erreur est survenue'
    ]);
}
?>