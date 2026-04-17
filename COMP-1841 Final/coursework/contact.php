<?php
include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunction.php';

if (isset($_POST['submit'])) {
    $sql = 'INSERT INTO contact (name, email, message, created_at, status) 
            VALUES (:name, :email, :message, :created_at, "Pending")';
    
    query($pdo, $sql, [
        ':name' => $_POST['name'],
        ':email' => $_POST['email'],
        ':message' => $_POST['message'],
        ':created_at' => date('Y-m-d H:i:s')
    ]);
    header('location: contact.php?sent=success');
    exit();
}

$user_messages = null;
if (isset($_GET['check_email'])) {
    $email = $_GET['check_email'];
    $sql = 'SELECT * FROM contact WHERE email = :email ORDER BY created_at DESC';
    $user_messages = query($pdo, $sql, [':email' => $email])->fetchAll();
}

$title = 'Contact';
ob_start();
include 'templates/contact.html.php';
$output = ob_get_clean();

include 'templates/layout.html.php';