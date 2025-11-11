<?php
// Démarrer la session si elle n'est pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fonction pour vérifier si l'utilisateur est connecté
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Fonction pour obtenir l'ID de l'utilisateur connecté
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

// Fonction pour obtenir le nom de l'utilisateur connecté
function getCurrentUserName() {
    return $_SESSION['username'] ?? 'Invité';
}

// Pour les tests, créer un utilisateur par défaut si non connecté
if (!isLoggedIn()) {
    $_SESSION['user_id'] = 1; // ID de Marie Dubois pour les tests
    $_SESSION['username'] = 'Marie Dubois';
}
?>