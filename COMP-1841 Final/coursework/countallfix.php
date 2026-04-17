<?php
include 'includes/DatabaseConnection.php';
function totalreview($pdo){
    $query = $pdo->prepare('SELECT COUNT(*) FROM review');
    $query->execute();
    $row = $query->fetch();
    return $row[0];
}
echo totalreview($pdo);