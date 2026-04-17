<?php
try{
    include 'includes/DatabaseConnection.php';
    include 'includes/DatabaseFunction.php';
   
    $sql = 'SELECT id, movie, poster FROM film';

    $films = $pdo->query($sql)->fetchAll();
    $title = 'Review List';
    $totalreview = totalreview($pdo);


    ob_start();
    include 'templates/review.html.php';
    $output = ob_get_clean();
}catch (PDOException $e){
    $output = 'Unable to connect to the database server: ' . $e->getMessage();
}
include 'templates/layout.html.php';