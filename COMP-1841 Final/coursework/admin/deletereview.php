<?php
if (!isset($_POST['id'])) {
    header('Location: review.php');
    exit;
}

include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunction.php';
try {
    $stmt = $pdo->prepare('DELETE FROM review WHERE id = :id');
    $stmt->execute(['id' => $_POST['id']]);
    $backPage = $_SERVER['HTTP_REFERER'] ?? 'review.php';
    header('Location: ' . $backPage);
    exit;
    
} catch (PDOException $e) {
    die("Lỗi xóa review: " . $e->getMessage());
}