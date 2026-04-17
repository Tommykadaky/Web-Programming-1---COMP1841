<?php
include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunction.php';

try {
    // Nếu không có ID phim trên link thì quay về trang chủ
    if (!isset($_GET['id'])) {
        header('location: index.php');
        exit();
    }

    $id = $_GET['id'];
    $film = getfilm($pdo, $id); // Lấy thông tin phim
    $reviews = getdetail($pdo, $id); // Lấy danh sách review của phim này

    $title = $film['movie'] ?? 'Movie Detail';
    
    ob_start();
    include 'templates/moviedetail.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $output = 'Database error: ' . $e->getMessage();
}

include 'templates/layout.html.php';