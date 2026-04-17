<?php
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunction.php';

if (isset($_POST['submit'])) {
    try {
        $sql = 'UPDATE contact SET admin_reply = :reply, status = "Replied" WHERE id = :id';
        
        query($pdo, $sql, [
            ':reply' => $_POST['admin_reply'],
            ':id' => $_POST['id']
        ]);

        header('location: managecontact.php');
        exit();
    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
} else {
    header('location: managecontact.php');
    exit();
}