<?php
include 'db.php';

if (!isset($_GET['id'])) {
    echo 'No post ID provided.';
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare('DELETE FROM posts WHERE id = :id');
$stmt->execute(['id' => $id]);

header('Location: index.php');
exit;
