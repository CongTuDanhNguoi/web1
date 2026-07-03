<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php foreach ($posts as $post): ?>

<div class="post">

    <h3><?= htmlspecialchars($post['title']) ?></h3>

    <p><?= htmlspecialchars($post['content']) ?></p>

    <p class="info">
        Posted by <strong><?= htmlspecialchars($post['username']) ?></strong>
        |
        Module: <strong><?= htmlspecialchars($post['module_name']) ?></strong>
    </p>

    <div class="action">
        <a href="editpost.php?id=<?= $post['id'] ?>">Edit</a>
        <a href="deletepost.php?id=<?= $post['id'] ?>">Delete</a>
    </div>

</div>

<?php endforeach; ?>
</body>
</html>