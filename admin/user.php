<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /COMP1841/Coursework/login.php');
    exit();
}
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    deleteUser($pdo, $_GET['id']);
    header('Location: user.php');
    exit();
}

$title = 'Manage Users';
$users = allUsers($pdo);

ob_start();
include '../templates/users.html.php';
$output = ob_get_clean();

include '../templates/layout.html.php';

?>