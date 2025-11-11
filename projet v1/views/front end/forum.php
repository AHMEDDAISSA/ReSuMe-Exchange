<?php
session_start();
require_once __DIR__ . '/../../controllers/ForumController.php';

$controller = new ForumController();
$controller->index();
?>