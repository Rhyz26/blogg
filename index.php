<?php
include 'db.php';

$stmt = $pdo->query('SELECT * FROM posts ORDER BY created_at DESC');
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Blog Posts</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <h1>All Blog Posts</h1>
    <?php if (empty($posts)): ?>
        <p>No posts yet.</p>
    <?php else: ?>
        <?php foreach ($posts as $post): ?>
            <div>
                <h2><?php echo htmlspecialchars($post['title']); ?></h2>
                <p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
                <p><small>Posted on: <?php echo $post['created_at']; ?></small></p>
                <a href="edit.php?id=<?php echo $post['id']; ?>">Edit</a> |
                <a href="delete.php?id=<?php echo $post['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
            </div>
            <hr>
        <?php endforeach; ?>
    <?php endif; ?>
    <a href="create.php">Create New Post</a>
</body>

</html>