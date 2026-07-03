<?php

include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';

$title = 'Edit Post';

try {

    if (isset($_POST['title'])) {

        updatePost(
            $pdo,
            $_POST['id'],
            $_POST['title'],
            $_POST['content'],
            $_POST['user'],
            $_POST['module']
        );

        header('Location: post.php');
        exit();

    } else {
        
        $post = getPost($pdo, $_GET['id']);
        $users = allUsers($pdo);
        $modules = allModules($pdo);

        ob_start();
        include '../templates/editpost.html.php';
        $output = ob_get_clean();
    }

} catch (PDOException $e) {

    $title = 'Database Error';
    $output = $e->getMessage();
}

include '../templates/layout.html.php';