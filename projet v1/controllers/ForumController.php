<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/ForumModel.php';

class ForumController {
    public $forumModel; // Changed to public so new-question.php can access it
    
    public function __construct() {
        $this->forumModel = new ForumModel();
    }
    
    /**
     * Display forum homepage
     */
    public function index() {
        $filter = $_GET['filter'] ?? 'all';
        $search = $_GET['search'] ?? '';
        $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $perPage = 10;
        $offset = ($page - 1) * $perPage;
        
        // Get questions
        $questions = $this->forumModel->getQuestions($filter, $search, $perPage, $offset);
        
        // Get tags for each question
        foreach ($questions as &$question) {
            $question['tags'] = $this->forumModel->getQuestionTags($question['id']);
        }
        
        // Get statistics
        $stats = $this->forumModel->getStatistics();
        
        // Get categories
        $categories = $this->forumModel->getCategories();
        
        // Calculate pagination
        $totalQuestions = $this->forumModel->getTotalQuestions($filter, $search);
        $totalPages = ceil($totalQuestions / $perPage);
        
        // Pass data to view
        extract(compact('questions', 'stats', 'categories', 'totalQuestions', 'totalPages', 'page', 'filter', 'search', 'perPage'));
        
        // Include view
        require_once __DIR__ . '/../views/front end/forum_view.php';
    }
    
    /**
     * Handle question submission
     */
    public function submitQuestion() {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vous devez être connecté pour poser une question.';
            header("Location: login.php");
            exit();
        }
        
        // Validate input
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $categoryId = intval($_POST['category_id'] ?? 0);
        $tagsInput = trim($_POST['tags'] ?? '');
        
        $errors = [];
        
        if (empty($title) || strlen($title) < 10) {
            $errors[] = "Le titre doit contenir au moins 10 caractères.";
        }
        
        if (empty($content) || strlen($content) < 20) {
            $errors[] = "Le contenu doit contenir au moins 20 caractères.";
        }
        
        if ($categoryId <= 0) {
            $errors[] = "Veuillez sélectionner une catégorie.";
        }
        
        if (!empty($errors)) {
            $_SESSION['error'] = implode('<br>', $errors);
            $_SESSION['old_input'] = $_POST;
            header("Location: new-question.php");
            exit();
        }
        
        try {
            $questionId = $this->forumModel->createQuestion(
                $_SESSION['user_id'],
                $categoryId,
                $title,
                $content,
                $tagsInput
            );
            
            $_SESSION['success'] = 'Question publiée avec succès!';
            header("Location: question-detail.php?id=" . $questionId);
            exit();
            
        } catch (Exception $e) {
            $_SESSION['error'] = 'Erreur: ' . $e->getMessage();
            header("Location: new-question.php");
            exit();
        }
    }
    
    /**
     * Display question detail
     */
  public function showQuestion($id) {
    // Get question details
    $question = $this->forumModel->getQuestionById($id);
    
    if (!$question) {
        $_SESSION['error'] = "Question non trouvée";
        header("Location: forum.php");
        exit();
    }
    
    // Increment view count
    $this->forumModel->incrementViews($id);
    
    // Get tags
    $tags = $this->forumModel->getQuestionTags($id);
    
    // Get answers
    $answers = $this->forumModel->getAnswers($id);
    
    // IMPORTANT: Retourner les données au lieu de faire extract()
    return [
        'question' => $question,
        'tags' => $tags,
        'answers' => $answers
    ];
}
}
?>
