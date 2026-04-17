<?php
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunction.php';

$users = $pdo->query('SELECT id, name FROM user');
$films = $pdo->query('SELECT id, movie FROM film');

if (isset($_POST['information'])) {
    try {
        editreview($pdo, $_POST['id'], $_POST['information'], $_POST['filmid'], $_POST['userid']);
        header('Location: review.php');
        exit();
    } catch (PDOException $e) {
        $title = 'An error has occurred';
        $output = 'Database error: ' . $e->getMessage();
    }
} else {
    $review = getreview($pdo, $_GET['id']);
    $title = 'Edit Review';
    
    ob_start();
    include '../templates/editreview.html.php'; 
    $output = ob_get_clean();
}

include '../templates/admin_layout.html.php';