<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /COMP1841/Coursework/login.php');
    exit();
}
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';

$title = 'Edit Module';

if (isset($_POST['module_name'])) {
    updateModule($pdo, $_POST['id'], $_POST['module_name']);
    header('Location: module.php');
    exit();
} else {
    $module = getModule($pdo, $_GET['id']);
    
    ob_start();
    include '../templates/editmodule.html.php';
    $output = ob_get_clean();
}

include '../templates/layout.html.php';
?>