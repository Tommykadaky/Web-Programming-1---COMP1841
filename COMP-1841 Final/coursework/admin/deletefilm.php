<?php
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunction.php';

if (isset($_POST['id'])) {
    deletefilm($pdo, $_POST['id']);
    header('location: review.php');
    exit();
} else {
    header('location: review.php');
    exit();
}