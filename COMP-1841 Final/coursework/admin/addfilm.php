<?php
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunction.php';

try {
    if (isset($_POST['submit'])) {
        $movie = $_POST['movie'];
        $description = $_POST['description'];
        $posterName = 'default.jpg'; 

        if (isset($_FILES['posterFile']) && $_FILES['posterFile']['error'] == 0) {
            $posterName = $_FILES['posterFile']['name'];
            move_uploaded_file($_FILES['posterFile']['tmp_name'], "../image/" . $posterName);
        }
        addfilm($pdo, $movie, $description, $posterName);
        header('location: review.php'); 
    } else {
        $title = 'Add New Movie';
        ob_start();
        include '../templates/addfilm.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $output = 'Database error: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';