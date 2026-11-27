<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /COMP1841/Coursework/login.php');
    exit();
}
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';

$title = 'Edit User';

if (isset($_POST['username'])) {
    updateUser($pdo, $_POST['id'], $_POST['username'], $_POST['email']);
    header('Location: user.php');
    exit();
} else {
    $user = getUser($pdo, $_GET['id']);
    
    ob_start();
    include '../templates/edituser.html.php';
    $output = ob_get_clean();
}

include '../templates/layout.html.php';
?>