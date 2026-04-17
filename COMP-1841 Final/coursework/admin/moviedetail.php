<?php
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunction.php';

$title = 'Manage Movie & Reviews';
$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM film WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $film = $stmt->fetch();
    $stmt = $pdo->prepare('SELECT * FROM review WHERE filmid = :id ORDER BY date DESC');
    $stmt->execute(['id' => $id]);
    $reviews = $stmt->fetchAll();
}

ob_start();
include '../templates/admin_moviedetail.html.php'; 
$output = ob_get_clean();

include '../templates/admin_layout.html.php';