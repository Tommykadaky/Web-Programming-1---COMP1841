<?php
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunction.php';

try {
    $contacts = query($pdo, 'SELECT * FROM contact ORDER BY created_at DESC')->fetchAll();
    $totalContact = count($contacts);
    $title = 'Manage Contacts';
    
    ob_start();
    include '../templates/managecontact.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $output = 'Database error: ' . $e->getMessage();

}if (isset($_POST['delete_id'])) {
    try {
        $sql = 'DELETE FROM contact WHERE id = :id';
        query($pdo, $sql, [':id' => $_POST['delete_id']]);
        
        header('location: managecontact.php');
        exit();
    } catch (PDOException $e) {
        die("Error deleting: " . $e->getMessage());
    }
}
include '../templates/admin_layout.html.php';