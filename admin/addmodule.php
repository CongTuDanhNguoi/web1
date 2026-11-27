<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /COMP1841/Coursework/login.php');
    exit();
}
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';

$title = 'Add New Module';

if (isset($_POST['module_name'])) {
    insertModule($pdo, $_POST['module_name']);
    header('Location: module.php');
    exit();
} else {
    ob_start();
    include '../templates/addmodule.html.php';
    $output = ob_get_clean();
}

include '../templates/layout.html.php';
?>