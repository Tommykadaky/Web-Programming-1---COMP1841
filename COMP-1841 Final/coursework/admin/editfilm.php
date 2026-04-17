<?php
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunction.php';

try {
    if (isset($_POST['submit'])) {
        $id = $_POST['id'];
        $movie = $_POST['movie'];
        $description = $_POST['description'];
        $posterName = $_POST['old_poster'];

        if (isset($_FILES['posterFile']) && $_FILES['posterFile']['error'] == 0) {
            $posterName = $_FILES['posterFile']['name']; 
            $target = "../image/" . $posterName;
            move_uploaded_file($_FILES['posterFile']['tmp_name'], $target);
        }

        editfilm($pdo, $id, $movie, $description, $posterName);
        header('location: review.php');
        exit();
        
    } else {
        $film = getfilm($pdo, $_GET['id']);
        $title = 'Edit Movie';
        ob_start();
        include '../templates/editfilm.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $output = 'Database error: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';