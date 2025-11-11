/**
 * FORUM AJAX COMMUNICATION
 * Gestion des requêtes asynchrones frontend <-> backend
 */

// Configuration
const API_BASE = 'forum.php';

// Helper pour afficher les messages
function showMessage(message, type = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    alertDiv.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background: ${type === 'success' ? '#4CAF50' : '#f44336'};
        color: white;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 10000;
        animation: slideIn 0.3s ease;
    `;
    
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => alertDiv.remove(), 300);
    }, 3000);
}

// 1. Soumettre une nouvelle question
async function submitQuestion(formData) {
    try {
        const response = await fetch(`${API_BASE}?action=submit`, {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showMessage(result.message, 'success');
            if (result.redirect) {
                setTimeout(() => {
                    window.location.href = result.redirect;
                }, 1500);
            }
        } else {
            showMessage(result.message, 'error');
        }
        
        return result;
        
    } catch (error) {
        console.error('Erreur:', error);
        showMessage('Erreur de connexion au serveur', 'error');
        return { success: false, message: 'Erreur de connexion' };
    }
}

// 2. Soumettre une réponse
async function submitAnswer(questionId, content) {
    try {
        const formData = new FormData();
        formData.append('question_id', questionId);
        formData.append('content', content);
        
        const response = await fetch(`${API_BASE}?action=answer`, {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showMessage(result.message, 'success');
            // Recharger la page pour afficher la nouvelle réponse
            setTimeout(() => location.reload(), 1000);
        } else {
            showMessage(result.message, 'error');
        }
        
        return result;
        
    } catch (error) {
        console.error('Erreur:', error);
        showMessage('Erreur de connexion au serveur', 'error');
        return { success: false };
    }
}

// 3. Voter (upvote/downvote)
async function vote(type, id, voteValue) {
    try {
        const formData = new FormData();
        formData.append('type', type); // 'question' ou 'answer'
        formData.append('id', id);
        formData.append('vote', voteValue); // 1 ou -1
        
        const response = await fetch(`${API_BASE}?action=vote`, {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Mettre à jour l'affichage du score
            const scoreElement = document.querySelector(`[data-${type}-id="${id}"] .vote-score`);
            if (scoreElement) {
                const currentScore = parseInt(scoreElement.textContent);
                scoreElement.textContent = currentScore + voteValue;
            }
            showMessage('Vote enregistré', 'success');
        } else {
            showMessage(result.message, 'error');
        }
        
        return result;
        
    } catch (error) {
        console.error('Erreur:', error);
        showMessage('Erreur de connexion au serveur', 'error');
        return { success: false };
    }
}

// 4. Accepter une réponse
async function acceptAnswer(answerId, questionId) {
    try {
        const formData = new FormData();
        formData.append('answer_id', answerId);
        formData.append('question_id', questionId);
        
        const response = await fetch(`${API_BASE}?action=accept`, {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showMessage(result.message, 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showMessage(result.message, 'error');
        }
        
        return result;
        
    } catch (error) {
        console.error('Erreur:', error);
        showMessage('Erreur de connexion au serveur', 'error');
        return { success: false };
    }
}

// Event listeners pour le formulaire de question
document.addEventListener('DOMContentLoaded', function() {
    
    // Formulaire de nouvelle question
    const questionForm = document.getElementById('question-form');
    if (questionForm) {
        questionForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const result = await submitQuestion(formData);
            
            if (!result.success) {
                // Afficher les erreurs
                console.error('Erreurs:', result.message);
            }
        });
    }
    
    // Formulaire de réponse
    const answerForm = document.getElementById('answer-form');
    if (answerForm) {
        answerForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const questionId = this.dataset.questionId;
            const content = this.querySelector('[name="content"]').value;
            
            await submitAnswer(questionId, content);
        });
    }
    
    // Boutons de vote
    document.querySelectorAll('.vote-btn').forEach(btn => {
        btn.addEventListener('click', async function() {
            const type = this.dataset.type; // 'question' ou 'answer'
            const id = this.dataset.id;
            const voteValue = parseInt(this.dataset.vote); // 1 ou -1
            
            await vote(type, id, voteValue);
        });
    });
    
    // Boutons d'acceptation de réponse
    document.querySelectorAll('.accept-answer-btn').forEach(btn => {
        btn.addEventListener('click', async function() {
            const answerId = this.dataset.answerId;
            const questionId = this.dataset.questionId;
            
            if (confirm('Accepter cette réponse comme solution ?')) {
                await acceptAnswer(answerId, questionId);
            }
        });
    });
});

// Animations CSS
const styles = document.createElement('style');
styles.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(styles);