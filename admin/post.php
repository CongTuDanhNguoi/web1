<?php
session_start();
ob_start();

include '../includes/DatabaseConnection.php';

$sql = "SELECT
            posts.id,
            posts.title,
            posts.content,
            posts.image, 
            users.username,
            modules.module_name
        FROM posts
        JOIN users ON posts.user_id = users.id
        JOIN modules ON posts.module_id = modules.id";

$posts = $pdo->query($sql);

ob_start();
include '../templates/posts.html.php';
$output = ob_get_clean();
include '../templates/layout.html.php';
?>
