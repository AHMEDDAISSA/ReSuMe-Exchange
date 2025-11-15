<?php
/**
 * vote.php - AJAX endpoint for voting operations
 * Place this file in your root directory or controllers folder
 */
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/VoteController.php';

$controller = new VoteController();
$controller->handleVote();
?>
