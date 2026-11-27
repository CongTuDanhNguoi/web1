<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="add_post">
        <a href="addpost.php" class="add-btn">Add New Post</a>
    </div>

    <?php foreach ($posts as $post): ?>
    <div class="post">

        <div class="post-content">
            <h3><?= htmlspecialchars($post['title']) ?></h3>

            <p><?= htmlspecialchars($post['content']) ?></p>

            <p class="info">
                Posted by <strong><?= htmlspecialchars($post['username']) ?></strong>
                |
                Module: <strong><?= htmlspecialchars($post['module_name']) ?></strong>
            </p>

            <div class="action">
                <a href="editpost.php?id=<?= $post['id'] ?>">Edit</a>

                <a href="deletepost.php?id=<?= $post['id'] ?>"
                   onclick="return confirm('Are you sure you want to delete this post?');">
                    Delete
                </a>
            </div>
        </div>

        <div class="post-image">
            <img src="../<?= htmlspecialchars($post['image']) ?>" alt="Post Image">
        </div>

    </div>
    <?php endforeach; ?>
    
</body>
</html>