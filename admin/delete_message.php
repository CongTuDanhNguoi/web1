<?php
session_start();
include '../includes/DatabaseConnection.php';
// Nhớ dòng này để gọi file chứa các hàm (ví dụ file functions.php của bạn tên gì thì include tên đó)
include '../includes/DatabaseFunctions.php'; 

if (!isset($_SESSION['user_id'])) {
    header('Location: /COMP1841/Coursework/login.php');
    exit();
}

$current_user_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $message_id = $_GET['id'];
    
    // Gọi hàm xóa đã gom sẵn
    deleteMessage($pdo, $message_id, $current_user_id);
}

header('Location: /COMP1841/Coursework/admin/inbox.php');
exit();
?>