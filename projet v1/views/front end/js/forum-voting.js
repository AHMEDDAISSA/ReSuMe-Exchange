/**
 * Forum Voting System - AJAX Handler
 * Handles upvote/downvote interactions without page reload
 */

// Vote handler function
function handleVote(type, id, voteType, button) {
    // Check if user is logged in (you can add a data attribute to body)
    const isLoggedIn = document.body.dataset.userLoggedIn === 'true';
    
    if (!isLoggedIn) {
        alert('Vous devez être connecté pour voter');
        window.location.href = 'login.php';
        return;
    }
    
    // Disable buttons to prevent double-clicking
    const container = button.closest('.vote-container');
    const buttons = container.querySelectorAll('.vote-btn');
    buttons.forEach(btn => btn.disabled = true);
    
    // Send AJAX request
    fetch('vote.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: `type=${type}&id=${id}&vote=${voteType}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update vote count
            const voteCount = container.querySelector('.vote-count');
            voteCount.textContent = data.votes;
            
            // Update button states
            const upvoteBtn = container.querySelector('.vote-up');
            const downvoteBtn = container.querySelector('.vote-down');
            
            // Remove all active states
            upvoteBtn.classList.remove('voted');
            downvoteBtn.classList.remove('voted');
            
            // Add active state based on user vote
            if (data.userVote === 1) {
                upvoteBtn.classList.add('voted');
            } else if (data.userVote === -1) {
                downvoteBtn.classList.add('voted');
            }
            
            // Add animation
            voteCount.classList.add('vote-updated');
            setTimeout(() => {
                voteCount.classList.remove('vote-updated');
            }, 300);
            
            // Show success message (optional)
            showToast(data.message, 'success');
        } else {
            // Show error message
            showToast(data.message, 'error');
            
            // Redirect if needed
            if (data.redirect) {
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1500);
            }
        }
    })
    .catch(error => {
        console.error('Vote error:', error);
        showToast('Erreur lors du vote. Veuillez réessayer.', 'error');
    })
    .finally(() => {
        // Re-enable buttons
        buttons.forEach(btn => btn.disabled = false);
    });
}

// Toast notification function
function showToast(message, type = 'info') {
    // Remove existing toasts
    const existingToast = document.querySelector('.vote-toast');
    if (existingToast) {
        existingToast.remove();
    }
    
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `vote-toast vote-toast-${type}`;
    toast.innerHTML = `
        <span class="toast-icon">${type === 'success' ? '✓' : '✗'}</span>
        <span class="toast-message">${message}</span>
    `;
    
    document.body.appendChild(toast);
    
    // Show toast with animation
    setTimeout(() => toast.classList.add('show'), 10);
    
    // Remove toast after 3 seconds
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Initialize vote buttons on page load
document.addEventListener('DOMContentLoaded', function() {
    // Add event listeners to all vote buttons
    document.querySelectorAll('.vote-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const type = this.dataset.type;
            const id = this.dataset.id;
            const vote = this.dataset.vote;
            handleVote(type, id, parseInt(vote), this);
        });
    });
});
