<?php
include 'db.php';

if (!isset($_GET['id'])) {
    echo 'No post ID provided.';
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare('SELECT * FROM posts WHERE id = :id');
$stmt->execute(['id' => $id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    echo 'Post not found.';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];

    if (!empty($title) && !empty($content)) {
        $updateStmt = $pdo->prepare('UPDATE posts SET title = :title, content = :content WHERE id = :id');
        $updateStmt->execute(['title' => $title, 'content' => $content, 'id' => $id]);
        echo 'Post updated successfully!';
    } else {
        echo 'Title and content are required.';
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Post</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <h1>Edit Blog Post</h1>
    <form method="POST">
        <label>Title:</label><br>
        <input type="text" name="title" value="<?php echo htmlspecialchars($post['title']); ?>"><br><br>
        <label>Content:</label><br>
        <textarea name="content" rows="5" cols="40"><?php echo htmlspecialchars($post['content']); ?></textarea><br><br>
        <input type="submit" value="Update">
    </form>
    <a href="index.php">Back to Posts</a>
</body>

</html>