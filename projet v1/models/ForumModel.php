<?php
class ForumModel {
    private $conn;
    
    public function __construct() {
        $this->conn = Database::getConnection();
    }
    
    /**
     * Create a new question
     */
    public function createQuestion($userId, $categoryId, $title, $content, $tagsString) {
        $query = "INSERT INTO forum_questions (user_id, category_id, title, content, tags, created_at) 
                  VALUES (:user_id, :category_id, :title, :content, :tags, NOW())";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':user_id' => $userId,
            ':category_id' => $categoryId,
            ':title' => $title,
            ':content' => $content,
            ':tags' => $tagsString
        ]);
        
        return $this->conn->lastInsertId();
    }
    
    /**
     * Get questions with filters
     */
    public function getQuestions($filter = 'all', $search = '', $limit = 10, $offset = 0) {
        $query = "SELECT 
            q.*,
            u.username,
            u.avatar,
            c.name as category_name,
            c.icon as category_icon,
            c.color as category_color,
            (SELECT COUNT(*) FROM forum_answers WHERE question_id = q.id) as answer_count
        FROM forum_questions q
        LEFT JOIN users u ON q.user_id = u.id
        LEFT JOIN forum_categories c ON q.category_id = c.id
        WHERE 1=1";
        
        $params = [];
        
        // Apply search filter
        if (!empty($search)) {
            $query .= " AND (q.title LIKE :search OR q.content LIKE :search OR q.tags LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }
        
        // Apply filter
        switch($filter) {
            case 'popular':
                $query .= " AND q.votes > 5";
                break;
            case 'recent':
                $query .= " AND q.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
                break;
            case 'solved':
                $query .= " AND q.is_solved = 1";
                break;
            case 'unanswered':
                $query .= " AND (SELECT COUNT(*) FROM forum_answers WHERE question_id = q.id) = 0";
                break;
        }
        
        // Order by date
        $query .= " ORDER BY q.created_at DESC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        
        // Bind parameters
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get total questions count
     */
    public function getTotalQuestions($filter = 'all', $search = '') {
        $query = "SELECT COUNT(*) as total
        FROM forum_questions q
        LEFT JOIN forum_categories c ON q.category_id = c.id
        WHERE 1=1";
        
        $params = [];
        
        if (!empty($search)) {
            $query .= " AND (q.title LIKE :search OR q.content LIKE :search OR q.tags LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }
        
        switch($filter) {
            case 'popular':
                $query .= " AND q.votes > 5";
                break;
            case 'recent':
                $query .= " AND q.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
                break;
            case 'solved':
                $query .= " AND q.is_solved = 1";
                break;
            case 'unanswered':
                $query .= " AND (SELECT COUNT(*) FROM forum_answers WHERE question_id = q.id) = 0";
                break;
        }
        
        $stmt = $this->conn->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
    
    /**
     * Get categories
     */
    public function getCategories() {
        $query = "SELECT * FROM forum_categories ORDER BY name";
        $stmt = $this->conn->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get statistics
     */
    public function getStatistics() {
        $stats = [];
        
        // Total questions
        $stmt = $this->conn->query("SELECT COUNT(*) as count FROM forum_questions");
        $stats['total_questions'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Total answers
        $stmt = $this->conn->query("SELECT COUNT(*) as count FROM forum_answers");
        $stats['total_answers'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Total users
        $stmt = $this->conn->query("SELECT COUNT(*) as count FROM users");
        $stats['total_members'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        return $stats;
    }
    
    /**
     * Get question tags - returns array of tag objects
     */
    public function getQuestionTags($questionId) {
        $query = "SELECT tags FROM forum_questions WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id', $questionId, PDO::PARAM_INT);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $tagsArray = [];
        
        if ($result && !empty($result['tags'])) {
            $tagNames = explode(',', $result['tags']);
            foreach ($tagNames as $tagName) {
                $tagsArray[] = ['name' => trim($tagName)];
            }
        }
        
        return $tagsArray;
    }
    
    /**
     * Get question by ID
     */
    public function getQuestionById($id) {
        $query = "SELECT 
            q.*,
            u.username,
            u.avatar,
            u.points,
            (SELECT COUNT(*) FROM forum_questions WHERE user_id = u.id) as user_questions,
            (SELECT COUNT(*) FROM forum_answers WHERE user_id = u.id) as user_answers,
            c.name as category_name,
            c.icon as category_icon,
            c.color as category_color
        FROM forum_questions q
        LEFT JOIN users u ON q.user_id = u.id
        LEFT JOIN forum_categories c ON q.category_id = c.id
        WHERE q.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Increment question views
     */
    public function incrementViews($id) {
        $query = "UPDATE forum_questions SET views = views + 1 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }
    
    /**
     * Get answers for a question
     */
    public function getAnswers($questionId) {
        $query = "SELECT 
            a.*,
            u.username,
            u.avatar
        FROM forum_answers a
        LEFT JOIN users u ON a.user_id = u.id
        WHERE a.question_id = :question_id
        ORDER BY a.is_accepted DESC, a.votes DESC, a.created_at ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':question_id', $questionId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function createAnswer($userId, $questionId, $content) {
    $query = "INSERT INTO forum_answers (user_id, question_id, content, created_at) 
              VALUES (:user_id, :question_id, :content, NOW())";
    
    $stmt = $this->conn->prepare($query);
    $stmt->execute([
        ':user_id' => $userId,
        ':question_id' => $questionId,
        ':content' => $content
    ]);
    
    return $this->conn->lastInsertId();
}
/**
 * Get questions with user vote status
 */
public function getQuestionsWithVotes($filter = 'all', $search = '', $limit = 10, $offset = 0, $userId = null) {
    $query = "SELECT 
        q.*,
        u.username,
        u.avatar,
        c.name as category_name,
        c.icon as category_icon,
        c.color as category_color,
        (SELECT COUNT(*) FROM forum_answers WHERE question_id = q.id) as answer_count";
    
    // Add user vote if logged in
    if ($userId) {
        $query .= ",
        (SELECT vote_type FROM forum_question_votes 
         WHERE question_id = q.id AND user_id = :user_id) as user_vote";
    }
    
    $query .= " FROM forum_questions q
        LEFT JOIN users u ON q.user_id = u.id
        LEFT JOIN forum_categories c ON q.category_id = c.id
        WHERE 1=1";
    
    $params = [];
    
    // Add user_id parameter if provided
    if ($userId) {
        $params[':user_id'] = $userId;
    }
    
    // Apply search filter
    if (!empty($search)) {
        $query .= " AND (q.title LIKE :search OR q.content LIKE :search OR q.tags LIKE :search)";
        $params[':search'] = '%' . $search . '%';
    }
    
    // Apply filter
    switch($filter) {
        case 'popular':
            $query .= " AND q.votes > 5";
            break;
        case 'recent':
            $query .= " AND q.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
            break;
        case 'solved':
            $query .= " AND q.is_solved = 1";
            break;
        case 'unanswered':
            $query .= " AND (SELECT COUNT(*) FROM forum_answers WHERE question_id = q.id) = 0";
            break;
    }
    
    // Order by date
    $query .= " ORDER BY q.created_at DESC LIMIT :limit OFFSET :offset";
    
    $stmt = $this->conn->prepare($query);
    
    // Bind parameters
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Get answers with user vote status
 */
public function getAnswersWithVotes($questionId, $userId = null) {
    $query = "SELECT 
        a.*,
        u.username,
        u.avatar";
    
    // Add user vote if logged in
    if ($userId) {
        $query .= ",
        (SELECT vote_type FROM forum_answer_votes 
         WHERE answer_id = a.id AND user_id = :user_id) as user_vote";
    }
    
    $query .= " FROM forum_answers a
        LEFT JOIN users u ON a.user_id = u.id
        WHERE a.question_id = :question_id
        ORDER BY a.is_accepted DESC, a.votes DESC, a.created_at ASC";
    
    $stmt = $this->conn->prepare($query);
    $stmt->bindValue(':question_id', $questionId, PDO::PARAM_INT);
    
    if ($userId) {
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
    }
    
    $stmt->execute();
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}

?>
