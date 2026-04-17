<?php
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunction.php';

if (isset($_POST['add_user'])) {
    try {
        $sql = 'INSERT INTO user (name, email, password) 
                VALUES (:name, :email, :password)';
        
        query($pdo, $sql, [
            ':name'     => $_POST['name'],
            ':email'    => $_POST['email'],
            ':password' => password_hash($_POST['password'], PASSWORD_DEFAULT)
        ]);
        header('location: manageuser.php?success=added');
        exit();
    } catch (PDOException $e) {
        $error_msg = "Error adding user: " . $e->getMessage();
    }
}

if (isset($_POST['delete_id'])) {
    try {
        $sql = 'DELETE FROM user WHERE id = :id';
        query($pdo, $sql, [':id' => $_POST['delete_id']]);
        header('location: manageuser.php?success=deleted');
        exit();
    } catch (PDOException $e) {
        $error_msg = "Cannot delete user.";
    }
}

try {
    $users = query($pdo, "SELECT * FROM user ORDER BY id DESC")->fetchAll();
    $totalUsers = count($users);

    $title = 'User Management';
    ob_start();
    include '../templates/manageuser.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $output = 'Database error: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';