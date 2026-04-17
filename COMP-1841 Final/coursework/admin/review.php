<?php
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunction.php';

$title = 'Movie Management - Admin';
$sql = 'SELECT * FROM film';
$films = $pdo->query($sql)->fetchAll();
ob_start();

include '../templates/admin_review.html.php';
$output = ob_get_clean();
include '../templates/admin_layout.html.php';