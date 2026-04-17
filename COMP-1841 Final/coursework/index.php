<?php
include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunction.php';

$action = $_GET['action'] ?? 'home'; 

if ($action == 'home') {
    $title = 'Welcome to Movie Review';
    $films = allfilms($pdo);

    ob_start();
    include 'templates/home.html.php';
    $output = ob_get_clean();

} elseif ($action == 'reviews') {
    $title = 'All Movie Reviews';
    $films = allfilms($pdo);
    
    ob_start();
    include 'templates/review.html.php';
    $output = ob_get_clean();

} elseif ($action == 'details') {
    $id = $_GET['id'] ??null;
    $film = getfilm($pdo, $id);
    $all_reviews = getdetail($pdo, $id); 
    $title = $film['movie'];

    ob_start();
    include 'templates/moviedetail.html.php'; 
    $output = ob_get_clean();

} elseif ($action == 'contact') {
    $title = 'Contact Us';
    $message_sent = false;

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        savecontact($pdo, $_POST['name'], $_POST['email'], $_POST['message']);
        $message_sent = true; 
    }

    ob_start();
    include 'templates/contact.html.php';
    $output = ob_get_clean();
}
include 'templates/layout.html.php';