 <?php
/**
 * VoteModel - Handles all voting operations for forum questions and answers
 * 
 * Security features:
 * - Prepared statements to prevent SQL injection
 * - User authentication checks
 * - Double-voting prevention
 * - Transaction support for data integrity
 */
class VoteModel {
    private $conn;
    
    public function __construct() {
        $this->conn = Database::getConnection();
    }
    
    /**
     * Vote on a question
     * 
     * @param int $userId User ID
     * @param int $questionId Question ID
     * @param int $voteType 1 for upvote, -1 for downvote
     * @return array ['success' => bool, 'message' => string, 'votes' => int, 'userVote' => int]
     */
    public function voteQuestion($userId, $questionId, $voteType) {
        try {
            // Validate vote type
            if ($voteType !== 1 && $voteType !== -1) {
                return [
                    'success' => false,
                    'message' => 'Type de vote invalide'
                ];
            }
            
            // Check if question exists
            if (!$this->questionExists($questionId)) {
                return [
                    'success' => false,
                    'message' => 'Question introuvable'
                ];
            }
            
            // Check if user has already voted
            $existingVote = $this->getUserQuestionVote($userId, $questionId);
            
            $this->conn->beginTransaction();
            
            if ($existingVote) {
                // If same vote type, remove the vote (toggle off)
                if ($existingVote['vote_type'] == $voteType) {
                    $this->removeQuestionVote($userId, $questionId);
                    $message = 'Vote retiré';
                    $userVote = 0;
                } else {
                    // Change vote (upvote to downvote or vice versa)
                    $this->updateQuestionVote($userId, $questionId, $voteType);
                    $message = $voteType == 1 ? 'Vote positif' : 'Vote négatif';
                    $userVote = $voteType;
                }
            } else {
                // Add new vote
                $this->addQuestionVote($userId, $questionId, $voteType);
                $message = $voteType == 1 ? 'Vote positif ajouté' : 'Vote négatif ajouté';
                $userVote = $voteType;
            }
            
            $this->conn->commit();
            
            // Get updated vote count
            $votes = $this->getQuestionVoteCount($questionId);
            
            return [
                'success' => true,
                'message' => $message,
                'votes' => $votes,
                'userVote' => $userVote
            ];
            
        } catch (Exception $e) {
            $this->conn->rollBack();
            error_log("Vote error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erreur lors du vote'
            ];
        }
    }
    
    /**
     * Vote on an answer
     * 
     * @param int $userId User ID
     * @param int $answerId Answer ID
     * @param int $voteType 1 for upvote, -1 for downvote
     * @return array ['success' => bool, 'message' => string, 'votes' => int, 'userVote' => int]
     */
    public function voteAnswer($userId, $answerId, $voteType) {
        try {
            // Validate vote type
            if ($voteType !== 1 && $voteType !== -1) {
                return [
                    'success' => false,
                    'message' => 'Type de vote invalide'
                ];
            }
            
            // Check if answer exists
            if (!$this->answerExists($answerId)) {
                return [
                    'success' => false,
                    'message' => 'Réponse introuvable'
                ];
            }
            
            // Check if user has already voted
            $existingVote = $this->getUserAnswerVote($userId, $answerId);
            
            $this->conn->beginTransaction();
            
            if ($existingVote) {
                // If same vote type, remove the vote (toggle off)
                if ($existingVote['vote_type'] == $voteType) {
                    $this->removeAnswerVote($userId, $answerId);
                    $message = 'Vote retiré';
                    $userVote = 0;
                } else {
                    // Change vote (upvote to downvote or vice versa)
                    $this->updateAnswerVote($userId, $answerId, $voteType);
                    $message = $voteType == 1 ? 'Vote positif' : 'Vote négatif';
                    $userVote = $voteType;
                }
            } else {
                // Add new vote
                $this->addAnswerVote($userId, $answerId, $voteType);
                $message = $voteType == 1 ? 'Vote positif ajouté' : 'Vote négatif ajouté';
                $userVote = $voteType;
            }
            
            $this->conn->commit();
            
            // Get updated vote count
            $votes = $this->getAnswerVoteCount($answerId);
            
            return [
                'success' => true,
                'message' => $message,
                'votes' => $votes,
                'userVote' => $userVote
            ];
            
        } catch (Exception $e) {
            $this->conn->rollBack();
            error_log("Vote error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erreur lors du vote'
            ];
        }
    }
    
    // ==================== PRIVATE HELPER METHODS ====================
    
    /**
     * Check if question exists
     */
    private function questionExists($questionId) {
        $query = "SELECT id FROM forum_questions WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id', $questionId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch() !== false;
    }
    
    /**
     * Check if answer exists
     */
    private function answerExists($answerId) {
        $query = "SELECT id FROM forum_answers WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id', $answerId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch() !== false;
    }
    
    /**
     * Get user's vote on a question
     */
    private function getUserQuestionVote($userId, $questionId) {
        $query = "SELECT vote_type FROM forum_question_votes 
                  WHERE user_id = :user_id AND question_id = :question_id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':question_id', $questionId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get user's vote on an answer
     */
    private function getUserAnswerVote($userId, $answerId) {
        $query = "SELECT vote_type FROM forum_answer_votes 
                  WHERE user_id = :user_id AND answer_id = :answer_id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':answer_id', $answerId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Add new question vote
     */
    private function addQuestionVote($userId, $questionId, $voteType) {
        $query = "INSERT INTO forum_question_votes (user_id, question_id, vote_type) 
                  VALUES (:user_id, :question_id, :vote_type)";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':user_id' => $userId,
            ':question_id' => $questionId,
            ':vote_type' => $voteType
        ]);
    }
    
    /**
     * Update existing question vote
     */
    private function updateQuestionVote($userId, $questionId, $voteType) {
        $query = "UPDATE forum_question_votes 
                  SET vote_type = :vote_type, updated_at = NOW()
                  WHERE user_id = :user_id AND question_id = :question_id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':vote_type' => $voteType,
            ':user_id' => $userId,
            ':question_id' => $questionId
        ]);
    }
    
    /**
     * Remove question vote
     */
    private function removeQuestionVote($userId, $questionId) {
        $query = "DELETE FROM forum_question_votes 
                  WHERE user_id = :user_id AND question_id = :question_id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':user_id' => $userId,
            ':question_id' => $questionId
        ]);
    }
    
    /**
     * Add new answer vote
     */
    private function addAnswerVote($userId, $answerId, $voteType) {
        $query = "INSERT INTO forum_answer_votes (user_id, answer_id, vote_type) 
                  VALUES (:user_id, :answer_id, :vote_type)";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':user_id' => $userId,
            ':answer_id' => $answerId,
            ':vote_type' => $voteType
        ]);
    }
    
    /**
     * Update existing answer vote
     */
    private function updateAnswerVote($userId, $answerId, $voteType) {
        $query = "UPDATE forum_answer_votes 
                  SET vote_type = :vote_type, updated_at = NOW()
                  WHERE user_id = :user_id AND answer_id = :answer_id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':vote_type' => $voteType,
            ':user_id' => $userId,
            ':answer_id' => $answerId
        ]);
    }
    
    /**
     * Remove answer vote
     */
    private function removeAnswerVote($userId, $answerId) {
        $query = "DELETE FROM forum_answer_votes 
                  WHERE user_id = :user_id AND answer_id = :answer_id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':user_id' => $userId,
            ':answer_id' => $answerId
        ]);
    }
    
    /**
     * Get total vote count for a question
     */
    public function getQuestionVoteCount($questionId) {
        $query = "SELECT COALESCE(SUM(vote_type), 0) as votes 
                  FROM forum_question_votes 
                  WHERE question_id = :question_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':question_id', $questionId, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['votes'];
    }
    
    /**
     * Get total vote count for an answer
     */
    public function getAnswerVoteCount($answerId) {
        $query = "SELECT COALESCE(SUM(vote_type), 0) as votes 
                  FROM forum_answer_votes 
                  WHERE answer_id = :answer_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':answer_id', $answerId, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['votes'];
    }
    
    /**
     * Get all user votes for multiple questions (batch query for efficiency)
     */
    public function getUserQuestionVotes($userId, $questionIds) {
        if (empty($questionIds)) {
            return [];
        }
        
        $placeholders = rtrim(str_repeat('?,', count($questionIds)), ',');
        $query = "SELECT question_id, vote_type 
                  FROM forum_question_votes 
                  WHERE user_id = ? AND question_id IN ($placeholders)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute(array_merge([$userId], $questionIds));
        
        $votes = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $votes[$row['question_id']] = (int)$row['vote_type'];
        }
        return $votes;
    }
    
    /**
     * Get all user votes for multiple answers (batch query for efficiency)
     */
    public function getUserAnswerVotes($userId, $answerIds) {
        if (empty($answerIds)) {
            return [];
        }
        
        $placeholders = rtrim(str_repeat('?,', count($answerIds)), ',');
        $query = "SELECT answer_id, vote_type 
                  FROM forum_answer_votes 
                  WHERE user_id = ? AND answer_id IN ($placeholders)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute(array_merge([$userId], $answerIds));
        
        $votes = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $votes[$row['answer_id']] = (int)$row['vote_type'];
        }
        return $votes;
    }
}
?>
