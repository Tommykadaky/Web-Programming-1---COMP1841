<?php
include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunction.php';

if (isset($_POST['submit'])) {
    $information = $_POST['information'];
    $userid = $_POST['userid'];
    $filmid = $_POST['filmid']; 
    
    $posterName = '';
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
        $posterName = $_FILES['poster']['name'];
        move_uploaded_file($_FILES['poster']['tmp_name'], "image/" . $posterName);
    }
    
    addreview($pdo, $information, $userid, $filmid, $posterName);
    header('location:review.php');
    exit();
} else {
    $films = query($pdo, 'SELECT * FROM film')->fetchAll();
    $users = query($pdo, 'SELECT * FROM user')->fetchAll(); 
    
    if (isset($_GET['id'])) {
        $film = getfilm($pdo, $_GET['id']);
    } else {
        $film = null; 
    }

    $title = 'Add Review';
    ob_start();
    include 'templates/addreview.html.php';
    $output = ob_get_clean();
}

include 'templates/layout.html.php';