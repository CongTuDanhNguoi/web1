<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /COMP1841/Coursework/login.php');
    exit();
}
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';

$title = 'Add New Post';

try {
    if (isset($_POST['title'])) {

        $userId = $_POST['user'] ?? $_POST['user_id'] ?? null;
        $moduleId = $_POST['module'] ?? $_POST['module_id'] ?? null;

        if (empty($userId) || empty($moduleId)) {
            throw new Exception(
                "Unable to add the post. Please select a User and Module, or make sure the Users and Modules tables are not empty."
            );
        }

        $imagePath = '';

        // Handle image upload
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

        insertPost(
            $pdo,
            $_POST['title'],
            $_POST['content'],
            $imagePath,
            $userId,
            $moduleId
        );

        header('Location: post.php');
        exit();

    } else {
        $users = allUsers($pdo);
        $modules = allModules($pdo);

        ob_start();
        include '../templates/addpost.html.php';
        $output = ob_get_clean();
    }

} catch (Exception $e) {
    $title = 'Error';
    $output = '<div class="errors"><strong>Error:</strong> ' . $e->getMessage() . '</div>';
}

include '../templates/layout.html.php';
