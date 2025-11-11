<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/session.php';

class ForumController {
    private $conn;
    private $db;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    // Récupérer toutes les questions avec filtres
    public function getQuestions($filters = []) {
        $query = "SELECT 
                    q.id,
                    q.title,
                    q.content,
                    q.votes,
                    q.views,
                    q.is_solved,
                    q.created_at,
                    u.id as user_id,
                    u.username as author_name,
                    c.name as category_name,
                    c.color as category_color,
                    (SELECT COUNT(*) FROM forum_answers WHERE question_id = q.id) as answer_count
                FROM forum_questions q
                JOIN users u ON q.user_id = u.id
                JOIN forum_categories c ON q.category_id = c.id
                WHERE 1=1";

        $params = [];

        // Filtre par recherche
        if (!empty($filters['search'])) {
            $query .= " AND (q.title LIKE :search OR q.content LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        // Filtre par catégorie
        if (!empty($filters['category'])) {
            $query .= " AND c.slug = :category";
            $params[':category'] = $filters['category'];
        }

        // Filtre par statut
        if (isset($filters['filter'])) {
            switch ($filters['filter']) {
                case 'recentes':
                    $query .= " ORDER BY q.created_at DESC";
                    break;
                case 'populaires':
                    $query .= " ORDER BY q.votes DESC";
                    break;
                case 'sans_reponse':
                    $query .= " HAVING answer_count = 0";
                    break;
                case 'resolues':
                    $query .= " AND q.is_solved = 1";
                    break;
                default:
                    $query .= " ORDER BY q.created_at DESC";
            }
        } else {
            $query .= " ORDER BY q.created_at DESC";
        }

        // Pagination
        $page = $filters['page'] ?? 1;
        $limit = $filters['limit'] ?? 10;
        $offset = ($page - 1) * $limit;
        
        $query .= " LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($query);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        
        $stmt->execute();
        $questions = $stmt->fetchAll();

        // Récupérer les tags pour chaque question
        foreach ($questions as &$question) {
            $question['tags'] = $this->getQuestionTags($question['id']);
        }

        return $questions;
    }

    // Compter le total de questions
    public function countQuestions($filters = []) {
        $query = "SELECT COUNT(DISTINCT q.id) as total
                FROM forum_questions q
                JOIN forum_categories c ON q.category_id = c.id
                WHERE 1=1";

        $params = [];

        if (!empty($filters['search'])) {
            $query .= " AND (q.title LIKE :search OR q.content LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['category'])) {
            $query .= " AND c.slug = :category";
            $params[':category'] = $filters['category'];
        }

        $stmt = $this->conn->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        
        return $stmt->fetch()['total'];
    }

    // Récupérer une question par ID
    public function getQuestionById($id) {
        $query = "SELECT 
                    q.*,
                    u.id as user_id,
                    u.username as author_name,
                    u.avatar,
                    u.points,
                    c.name as category_name,
                    c.color as category_color,
                    (SELECT COUNT(*) FROM forum_questions WHERE user_id = u.id) as user_questions,
                    (SELECT COUNT(*) FROM forum_answers WHERE user_id = u.id) as user_answers
                FROM forum_questions q
                JOIN users u ON q.user_id = u.id
                JOIN forum_categories c ON q.category_id = c.id
                WHERE q.id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        $question = $stmt->fetch();
        
        if ($question) {
            $question['tags'] = $this->getQuestionTags($id);
            
            // Incrémenter le compteur de vues
            $this->incrementViews($id);
        }
        
        return $question;
    }

    // Récupérer les tags d'une question
    public function getQuestionTags($questionId) {
        $query = "SELECT t.id, t.name, t.slug
                FROM forum_tags t
                JOIN question_tags qt ON t.id = qt.tag_id
                WHERE qt.question_id = :question_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':question_id', $questionId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    // Créer une nouvelle question
    public function createQuestion($data) {
        try {
            $this->conn->beginTransaction();

            // Insérer la question
            $query = "INSERT INTO forum_questions (user_id, category_id, title, content)
                     VALUES (:user_id, :category_id, :title, :content)";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $data['user_id'], PDO::PARAM_INT);
            $stmt->bindParam(':category_id', $data['category_id'], PDO::PARAM_INT);
            $stmt->bindParam(':title', $data['title']);
            $stmt->bindParam(':content', $data['content']);
            
            $stmt->execute();
            $questionId = $this->conn->lastInsertId();

            // Insérer les tags
            if (!empty($data['tags'])) {
                foreach ($data['tags'] as $tagName) {
                    $tagId = $this->getOrCreateTag($tagName);
                    $this->linkQuestionTag($questionId, $tagId);
                }
            }

            $this->conn->commit();
            return $questionId;

        } catch (Exception $e) {
            $this->conn->rollBack();
            error_log("Error creating question: " . $e->getMessage());
            return false;
        }
    }

    // Récupérer ou créer un tag
    private function getOrCreateTag($tagName) {
        $slug = $this->slugify($tagName);
        
        // Vérifier si le tag existe
        $query = "SELECT id FROM forum_tags WHERE slug = :slug";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':slug', $slug);
        $stmt->execute();
        
        $tag = $stmt->fetch();
        
        if ($tag) {
            return $tag['id'];
        }
        
        // Créer le tag
        $query = "INSERT INTO forum_tags (name, slug) VALUES (:name, :slug)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $tagName);
        $stmt->bindParam(':slug', $slug);
        $stmt->execute();
        
        return $this->conn->lastInsertId();
    }

    // Lier une question à un tag
    private function linkQuestionTag($questionId, $tagId) {
        $query = "INSERT IGNORE INTO question_tags (question_id, tag_id) VALUES (:question_id, :tag_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':question_id', $questionId, PDO::PARAM_INT);
        $stmt->bindParam(':tag_id', $tagId, PDO::PARAM_INT);
        $stmt->execute();
    }

    // Récupérer les réponses d'une question
    public function getAnswers($questionId, $sortBy = 'votes') {
        $orderBy = $sortBy === 'recent' ? 'a.created_at DESC' : 'a.votes DESC, a.is_accepted DESC';
        
        $query = "SELECT 
                    a.*,
                    u.id as user_id,
                    u.username as author_name,
                    u.avatar,
                    u.points
                FROM forum_answers a
                JOIN users u ON a.user_id = u.id
                WHERE a.question_id = :question_id
                ORDER BY $orderBy";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':question_id', $questionId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    // Créer une réponse
    public function createAnswer($data) {
        $query = "INSERT INTO forum_answers (question_id, user_id, content)
                 VALUES (:question_id, :user_id, :content)";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':question_id', $data['question_id'], PDO::PARAM_INT);
        $stmt->bindParam(':user_id', $data['user_id'], PDO::PARAM_INT);
        $stmt->bindParam(':content', $data['content']);
        
        return $stmt->execute();
    }

    // Voter pour une question ou réponse
    public function vote($userId, $votableType, $votableId, $voteType) {
        try {
            $this->conn->beginTransaction();

            // Supprimer le vote existant
            $deleteQuery = "DELETE FROM forum_votes 
                          WHERE user_id = :user_id 
                          AND votable_type = :votable_type 
                          AND votable_id = :votable_id";
            
            $stmt = $this->conn->prepare($deleteQuery);
            $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
            $stmt->bindParam(':votable_type', $votableType);
            $stmt->bindParam(':votable_id', $votableId, PDO::PARAM_INT);
            $stmt->execute();

            // Insérer le nouveau vote
            $insertQuery = "INSERT INTO forum_votes (user_id, votable_type, votable_id, vote_type)
                           VALUES (:user_id, :votable_type, :votable_id, :vote_type)";
            
            $stmt = $this->conn->prepare($insertQuery);
            $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
            $stmt->bindParam(':votable_type', $votableType);
            $stmt->bindParam(':votable_id', $votableId, PDO::PARAM_INT);
            $stmt->bindParam(':vote_type', $voteType, PDO::PARAM_INT);
            $stmt->execute();

            // Mettre à jour le compteur
            $this->updateVoteCount($votableType, $votableId);

            $this->conn->commit();
            return true;

        } catch (Exception $e) {
            $this->conn->rollBack();
            error_log("Error voting: " . $e->getMessage());
            return false;
        }
    }

    // Mettre à jour le compteur de votes
    private function updateVoteCount($votableType, $votableId) {
        $table = $votableType === 'question' ? 'forum_questions' : 'forum_answers';
        
        $query = "UPDATE $table SET votes = (
                    SELECT COALESCE(SUM(vote_type), 0) 
                    FROM forum_votes 
                    WHERE votable_type = :votable_type 
                    AND votable_id = :votable_id
                  ) WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':votable_type', $votableType);
        $stmt->bindParam(':votable_id', $votableId, PDO::PARAM_INT);
        $stmt->bindParam(':id', $votableId, PDO::PARAM_INT);
        $stmt->execute();
    }

    // Incrémenter les vues
    private function incrementViews($questionId) {
        $query = "UPDATE forum_questions SET views = views + 1 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $questionId, PDO::PARAM_INT);
        $stmt->execute();
    }

    // Récupérer les catégories
    public function getCategories() {
        $query = "SELECT * FROM forum_categories ORDER BY name";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Récupérer les statistiques
    public function getStats() {
        $stats = [];
        
        // Total questions
        $query = "SELECT COUNT(*) as total FROM forum_questions";
        $stmt = $this->conn->query($query);
        $stats['questions'] = $stmt->fetch()['total'];
        
        // Total réponses
        $query = "SELECT COUNT(*) as total FROM forum_answers";
        $stmt = $this->conn->query($query);
        $stats['answers'] = $stmt->fetch()['total'];
        
        // Total membres
        $query = "SELECT COUNT(*) as total FROM users";
        $stmt = $this->conn->query($query);
        $stats['members'] = $stmt->fetch()['total'];
        
        return $stats;
    }

    // Fonction helper pour créer des slugs
    private function slugify($text) {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);
        
        return empty($text) ? 'n-a' : $text;
    }

    // Fonction pour formater le temps écoulé
    public static function timeAgo($datetime) {
        $timestamp = strtotime($datetime);
        $diff = time() - $timestamp;
        
        if ($diff < 60) {
            return "Il y a " . $diff . " seconde" . ($diff > 1 ? "s" : "");
        } elseif ($diff < 3600) {
            $minutes = floor($diff / 60);
            return "Il y a " . $minutes . " minute" . ($minutes > 1 ? "s" : "");
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return "Il y a " . $hours . " heure" . ($hours > 1 ? "s" : "");
        } elseif ($diff < 604800) {
            $days = floor($diff / 86400);
            return "Il y a " . $days . " jour" . ($days > 1 ? "s" : "");
        } else {
            return date("d/m/Y", $timestamp);
        }
    }

    // Fonction pour formater les nombres
    public static function formatNumber($number) {
        if ($number >= 1000) {
            return number_format($number / 1000, 1) . 'k';
        }
        return $number;
    }
}
?>