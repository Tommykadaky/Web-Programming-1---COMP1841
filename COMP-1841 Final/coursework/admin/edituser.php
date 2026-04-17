<?php
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunction.php';

try {
    if (isset($_POST['submit'])) {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $new_password = $_POST['new_password'];
        $sql = 'UPDATE user SET name = :name, email = :email WHERE id = :id';
        $params = [':name' => $name, ':email' => $email, ':id' => $id];
        query($pdo, $sql, $params);

        if (!empty($new_password)) {
            $sql_pass = 'UPDATE user SET password = :password WHERE id = :id';
            query($pdo, $sql_pass, [
                ':password' => password_hash($new_password, PASSWORD_DEFAULT),
                ':id' => $id
            ]);
        }
        
        header('location: manageuser.php?success=updated');
        exit();
    }

    if (isset($_GET['id'])) {
        $user = query($pdo, 'SELECT * FROM user WHERE id = :id', [':id' => $_GET['id']])->fetch();
    } else {
        header('location: manageuser.php');
        exit();
    }

    $title = 'Edit User Profile';
    ob_start();
    include '../templates/edituser.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $output = 'Error: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';