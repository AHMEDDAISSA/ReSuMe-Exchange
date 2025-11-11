<?php
session_start();
echo "<h1>Test Session</h1>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

if (!isset($_SESSION['user_id'])) {
    echo "<p style='color:red;'>❌ Aucun utilisateur connecté</p>";
    echo "<p>Vous devez vous connecter d'abord</p>";
} else {
    echo "<p style='color:green;'>✅ Utilisateur connecté : ID = " . $_SESSION['user_id'] . "</p>";
}
?>