<?php
function query($pdo, $sql, $params = []){
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

function getreview($pdo, $id) {
    $sql = 'SELECT r.*, u.name as username, f.movie as movietitle 
            FROM review r 
            INNER JOIN user u ON r.userid = u.id 
            INNER JOIN film f ON r.filmid = f.id 
            WHERE r.id = :id';
    return query($pdo, $sql, [':id' => $id])->fetch();
}

function getdetail($pdo, $fid) {
    $sql = 'SELECT r.*, u.name as username 
            FROM review r 
            INNER JOIN user u ON r.userid = u.id 
            WHERE r.filmid = :fid 
            ORDER BY r.date DESC';
    return query($pdo, $sql, [':fid' => $fid])->fetchAll();
}

function addreview($pdo, $info, $uid, $fid, $img) {
    $sql = 'INSERT INTO review (information, userid, filmid, poster, date) 
            VALUES (:info, :uid, :fid, :img, CURDATE())';
    query($pdo, $sql, [':info' => $info, ':uid' => $uid, ':fid' => $fid, ':img' => $img]);
}

function editreview($pdo, $id, $info, $fid, $uid) {
    $sql = 'UPDATE review SET information = :info, filmid = :fid, userid = :uid WHERE id = :id';
    query($pdo, $sql, [':info' => $info, ':fid' => $fid, ':uid' => $uid, ':id' => $id]);
}

function allfilms($pdo) {
    return query($pdo, 'SELECT * FROM film ORDER BY id DESC')->fetchAll();
}

function getfilm($pdo, $id) {
    return query($pdo, 'SELECT * FROM film WHERE id = :id', [':id' => $id])->fetch();
}

function savecontact($pdo, $name, $email, $message) {
    $sql = 'INSERT INTO contact (name, email, message) VALUES (:name, :email, :message)';
    query($pdo, $sql, [':name' => $name, ':email' => $email, ':message' => $message]);
}

function totalreview($pdo){
    return query($pdo, 'SELECT COUNT(*) FROM review')->fetchColumn();
}

function editfilm($pdo, $id, $movie, $description, $poster) {
    $sql = 'UPDATE film SET movie = :movie, description = :description, poster = :poster WHERE id = :id';
    query($pdo, $sql, [
        ':movie' => $movie,
        ':description' => $description,
        ':poster' => $poster,
        ':id' => $id
    ]);
}

function deletefilm($pdo, $id) {
    query($pdo, 'DELETE FROM review WHERE filmid = :id', [':id' => $id]);
    query($pdo, 'DELETE FROM film WHERE id = :id', [':id' => $id]);
}

function addfilm($pdo, $movie, $description, $poster) {
    $sql = 'INSERT INTO film (movie, description, poster, date) 
            VALUES (:movie, :description, :poster, NOW())';
    query($pdo, $sql, [
        ':movie' => $movie,
        ':description' => $description,
        ':poster' => $poster
    ]);
}