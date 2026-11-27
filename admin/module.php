<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    deleteModule($pdo, $_GET['id']);
    header('Location: module.php');
    exit();
}

$title = 'Manage Modules';
$modules = allModules($pdo);

ob_start();
include '../templates/modules.html.php';
$output = ob_get_clean();

include '../templates/layout.html.php';

?>