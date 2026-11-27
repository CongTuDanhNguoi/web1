<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /COMP1841/Coursework/login.php');
    exit();
}
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';

$title = 'Edit Post';

try {

    if (isset($_POST['title'])) {

        $imagePath = $_POST['current_image'];

        if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {

            $uploadDir = '../uploads/';

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileName = time() . '_' . basename($_FILES['image']['name']);
            $targetFilePath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath)) {
                $imagePath = 'uploads/' . $fileName;
            }
        }

        updatePost(
            $pdo,
            $_POST['id'],
            $_POST['title'],
            $_POST['content'],
            $imagePath,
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