<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /COMP1841/Coursework/login.php');
    exit();
}
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';

$title = 'Add New User';

if (isset($_POST['username'])) {
    insertUser($pdo, $_POST['username'], $_POST['email']);
    header('Location: user.php');
    exit();
} else {
    ob_start();
    include '../templates/adduser.html.php';
    $output = ob_get_clean();
}

include '../templates/layout.html.php';
?>