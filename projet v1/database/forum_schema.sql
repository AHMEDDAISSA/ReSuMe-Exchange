CREATE DATABASE IF NOT EXISTS reuseme_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE reuseme_db;

-- Table des utilisateurs (si elle n'existe pas déjà)
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    avatar VARCHAR(255) DEFAULT NULL,
    points INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des catégories
CREATE TABLE IF NOT EXISTS forum_categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    slug VARCHAR(50) UNIQUE NOT NULL,
    icon VARCHAR(10) NOT NULL,
    color VARCHAR(7) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des questions
CREATE TABLE IF NOT EXISTS forum_questions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    votes INT DEFAULT 0,
    views INT DEFAULT 0,
    is_solved BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES forum_categories(id) ON DELETE CASCADE,
    INDEX idx_category (category_id),
    INDEX idx_user (user_id),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des tags
CREATE TABLE IF NOT EXISTS forum_tags (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) UNIQUE NOT NULL,
    slug VARCHAR(50) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table de liaison question-tags
CREATE TABLE IF NOT EXISTS question_tags (
    question_id INT NOT NULL,
    tag_id INT NOT NULL,
    PRIMARY KEY (question_id, tag_id),
    FOREIGN KEY (question_id) REFERENCES forum_questions(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES forum_tags(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des réponses
CREATE TABLE IF NOT EXISTS forum_answers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    question_id INT NOT NULL,
    user_id INT NOT NULL,
    content TEXT NOT NULL,
    votes INT DEFAULT 0,
    is_accepted BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (question_id) REFERENCES forum_questions(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_question (question_id),
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des votes
CREATE TABLE IF NOT EXISTS forum_votes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    votable_type ENUM('question', 'answer') NOT NULL,
    votable_id INT NOT NULL,
    vote_type TINYINT NOT NULL, -- 1 for upvote, -1 for downvote
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_vote (user_id, votable_type, votable_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertion des catégories par défaut
INSERT INTO forum_categories (name, slug, icon, color, description) VALUES
('Réparation', 'reparation', '🔧', '#FF9500', 'Questions sur la réparation d\'objets'),
('Recyclage', 'recyclage', '♻️', '#34C759', 'Conseils sur le recyclage et l\'environnement'),
('Conseils', 'conseils', '💡', '#007AFF', 'Demandes de conseils généraux'),
('Produits', 'produits', '📦', '#FF3B30', 'Questions sur les produits'),
('Communauté', 'communaute', '🤝', '#5856D6', 'Discussions communautaires');

-- Insertion d'utilisateurs de test (mot de passe: password123)
INSERT INTO users (username, email, password, points) VALUES
('Marie Dubois', 'marie.dubois@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 245),
('Pierre Martin', 'pierre.martin@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 180),
('Sophie Laurent', 'sophie.laurent@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 320),
('Lucas Petit', 'lucas.petit@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 95),
('Emma Bernard', 'emma.bernard@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 210),
('Thomas Moreau', 'thomas.moreau@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 156);

-- Insertion de questions exemple
INSERT INTO forum_questions (user_id, category_id, title, content, votes, views, is_solved) VALUES
(1, 1, 'Comment réparer un écran de smartphone cassé ?', 
'Bonjour à tous,\n\nJ\'ai un iPhone 11 avec l\'écran fissuré. Est-ce que quelqu\'un a déjà tenté une réparation soi-même ? Quels outils sont nécessaires et où puis-je trouver les pièces de rechange...',
15, 234, FALSE),

(2, 2, 'Où recycler les vieux appareils électroniques à Paris ?',
'Je cherche des points de collecte pour recycler mon ancien ordinateur portable et ma tablette. Quelqu\'un connaît-il des endroits fiables à Paris qui acceptent ce type d\'appareils...',
28, 567, TRUE),

(3, 3, 'Meilleurs conseils pour vendre des objets d\'occasion en ligne ?',
'Je veux vendre plusieurs meubles et appareils électroménagers. Quelles sont vos meilleures pratiques pour prendre de bonnes photos, rédiger des descriptions efficaces et fixer le bon prix...',
42, 1200, FALSE),

(4, 1, 'Comment nettoyer et remettre à neuf un vieux vélo ?',
'J\'ai récupéré un vélo vintage dans mon garage qui n\'a pas servi depuis 10 ans. Par où commencer pour le restaurer ? Quels produits utiliser pour enlever la rouille...',
8, 89, FALSE),

(5, 4, 'Quelle est la meilleure façon de donner ses vieux vêtements ?',
'J\'ai beaucoup de vêtements en bon état que je ne porte plus. Je préférerais les donner plutôt que les jeter. Connaissez-vous des associations ou des points de collecte fiables...',
35, 892, TRUE),

(6, 1, 'Batterie d\'ordinateur portable ne charge plus - réparable ?',
'Mon PC portable ne se charge plus depuis quelques jours. La batterie est-elle définitivement morte ou y a-t-il des solutions pour la faire revivre ? Vaut-il mieux la remplacer...',
19, 445, FALSE);

-- Insertion de tags
INSERT INTO forum_tags (name, slug) VALUES
('réparation', 'reparation'),
('smartphone', 'smartphone'),
('écran', 'ecran'),
('recyclage', 'recyclage'),
('électronique', 'electronique'),
('paris', 'paris'),
('vente', 'vente'),
('conseils', 'conseils'),
('occasion', 'occasion'),
('rénovation', 'renovation'),
('vélo', 'velo'),
('nettoyage', 'nettoyage'),
('don', 'don'),
('vêtements', 'vetements'),
('solidarité', 'solidarite'),
('ordinateur', 'ordinateur'),
('batterie', 'batterie');

-- Liaison questions-tags
INSERT INTO question_tags (question_id, tag_id) VALUES
(1, 1), (1, 2), (1, 3),
(2, 4), (2, 5), (2, 6),
(3, 7), (3, 8), (3, 9),
(4, 10), (4, 11), (4, 12),
(5, 13), (5, 14), (5, 15),
(6, 1), (6, 16), (6, 17);

-- =============================================
-- VOTING SYSTEM TABLES
-- =============================================

-- Table for storing votes on questions
CREATE TABLE IF NOT EXISTS forum_question_votes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question_id INT NOT NULL,
    user_id INT NOT NULL,
    vote_type TINYINT NOT NULL COMMENT '-1 for downvote, 1 for upvote',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_vote (question_id, user_id),
    FOREIGN KEY (question_id) REFERENCES forum_questions(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_question (question_id),
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table for storing votes on answers
CREATE TABLE IF NOT EXISTS forum_answer_votes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    answer_id INT NOT NULL,
    user_id INT NOT NULL,
    vote_type TINYINT NOT NULL COMMENT '-1 for downvote, 1 for upvote',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_vote (answer_id, user_id),
    FOREIGN KEY (answer_id) REFERENCES forum_answers(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_answer (answer_id),
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Update forum_questions table (if votes column doesn't exist)
ALTER TABLE forum_questions 
ADD COLUMN IF NOT EXISTS votes INT DEFAULT 0,
ADD INDEX idx_votes (votes);

-- Update forum_answers table (if votes column doesn't exist)
ALTER TABLE forum_answers 
ADD COLUMN IF NOT EXISTS votes INT DEFAULT 0,
ADD INDEX idx_votes (votes);

-- Trigger to automatically update question vote count
DELIMITER $$
CREATE TRIGGER after_question_vote_insert 
AFTER INSERT ON forum_question_votes
FOR EACH ROW
BEGIN
    UPDATE forum_questions 
    SET votes = (
        SELECT COALESCE(SUM(vote_type), 0) 
        FROM forum_question_votes 
        WHERE question_id = NEW.question_id
    )
    WHERE id = NEW.question_id;
END$$

CREATE TRIGGER after_question_vote_update 
AFTER UPDATE ON forum_question_votes
FOR EACH ROW
BEGIN
    UPDATE forum_questions 
    SET votes = (
        SELECT COALESCE(SUM(vote_type), 0) 
        FROM forum_question_votes 
        WHERE question_id = NEW.question_id
    )
    WHERE id = NEW.question_id;
END$$

CREATE TRIGGER after_question_vote_delete 
AFTER DELETE ON forum_question_votes
FOR EACH ROW
BEGIN
    UPDATE forum_questions 
    SET votes = (
        SELECT COALESCE(SUM(vote_type), 0) 
        FROM forum_question_votes 
        WHERE question_id = OLD.question_id
    )
    WHERE id = OLD.question_id;
END$$

-- Trigger to automatically update answer vote count
CREATE TRIGGER after_answer_vote_insert 
AFTER INSERT ON forum_answer_votes
FOR EACH ROW
BEGIN
    UPDATE forum_answers 
    SET votes = (
        SELECT COALESCE(SUM(vote_type), 0) 
        FROM forum_answer_votes 
        WHERE answer_id = NEW.answer_id
    )
    WHERE id = NEW.answer_id;
END$$

CREATE TRIGGER after_answer_vote_update 
AFTER UPDATE ON forum_answer_votes
FOR EACH ROW
BEGIN
    UPDATE forum_answers 
    SET votes = (
        SELECT COALESCE(SUM(vote_type), 0) 
        FROM forum_answer_votes 
        WHERE answer_id = NEW.answer_id
    )
    WHERE id = NEW.answer_id;
END$$

CREATE TRIGGER after_answer_vote_delete 
AFTER DELETE ON forum_answer_votes
FOR EACH ROW
BEGIN
    UPDATE forum_answers 
    SET votes = (
        SELECT COALESCE(SUM(vote_type), 0) 
        FROM forum_answer_votes 
        WHERE answer_id = OLD.answer_id
    )
    WHERE id = OLD.answer_id;
END$$

DELIMITER ;
