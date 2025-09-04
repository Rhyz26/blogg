<?php
include 'db.php';  // Include database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];

    if (!empty($title) && !empty($content)) {
        $stmt = $pdo->prepare('INSERT INTO posts (title, content) VALUES (:title, :content)');
        $stmt->execute(['title' => $title, 'content' => $content]);
        echo 'Post created successfully!';
    } else {
        echo 'Title and content are required.';
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Create Post</title>
</head>

<body>
    <h1>Create a New Blog Post</h1>
    <form method="POST">
        <label>Title:</label><br>
        <input type="text" name="title"><br><br>
        <label>Content:</label><br>
        <textarea name="content" rows="5" cols="40"></textarea><br><br>
        <input type="submit" value="Submit">
    </form>
    <a href="index.php">View All Posts</a>
</body>

</html>