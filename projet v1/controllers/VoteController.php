<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/VoteModel.php';

/**
 * VoteController - Handles AJAX voting requests
 * 
 * Security measures:
 * - Session validation
 * - CSRF token validation (recommended to add)
 * - Input sanitization
 * - Rate limiting (can be added)
 */
class VoteController {
    private $voteModel;
    
    public function __construct() {
        $this->voteModel = new VoteModel();
    }
    
    /**
     * Handle vote request (AJAX endpoint)
     */
    public function handleVote() {
        // Set JSON response header
        header('Content-Type: application/json');
        
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            echo json_encode([
                'success' => false,
                'message' => 'Vous devez être connecté pour voter',
                'redirect' => 'login.php'
            ]);
            exit();
        }
        
        // Validate request method
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode([
                'success' => false,
                'message' => 'Méthode non autorisée'
            ]);
            exit();
        }
        
        // Get and validate input
        $type = $_POST['type'] ?? ''; // 'question' or 'answer'
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $voteType = filter_input(INPUT_POST, 'vote', FILTER_VALIDATE_INT);
        
        // Validate inputs
        if (!$id || !$voteType || ($voteType !== 1 && $voteType !== -1)) {
            echo json_encode([
                'success' => false,
                'message' => 'Données invalides'
            ]);
            exit();
        }
        
        if ($type !== 'question' && $type !== 'answer') {
            echo json_encode([
                'success' => false,
                'message' => 'Type invalide'
            ]);
            exit();
        }
        
        $userId = $_SESSION['user_id'];
        
        // Process vote based on type
        if ($type === 'question') {
            $result = $this->voteModel->voteQuestion($userId, $id, $voteType);
        } else {
            $result = $this->voteModel->voteAnswer($userId, $id, $voteType);
        }
        
        echo json_encode($result);
        exit();
    }
    
    /**
     * Get user's current vote status for a question
     */
    public function getUserQuestionVote($userId, $questionId) {
        return $this->voteModel->getUserQuestionVote($userId, $questionId);
    }
    
    /**
     * Get user's current vote status for an answer
     */
    public function getUserAnswerVote($userId, $answerId) {
        return $this->voteModel->getUserAnswerVote($userId, $answerId);
    }
}

// Handle AJAX request if this file is called directly
if (basename($_SERVER['PHP_SELF']) === 'VoteController.php' || 
    (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')) {
    
    session_start();
    $controller = new VoteController();
    $controller->handleVote();
}
?>
