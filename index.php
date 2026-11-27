<?php
session_start();

// BẮT BUỘC ĐĂNG NHẬP: Nếu chưa đăng nhập thì chuyển hướng về trang login
if (!isset($_SESSION['user_id'])) {
    header('Location: /COMP1841/Coursework/login.php');
    exit();
}

include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunctions.php';

// Tiêu đề trang
$title = 'Student Forum - Home';

// Lấy nội dung trang Home để hiển thị
ob_start();
include 'templates/home.html.php';
$output = ob_get_clean();

// Gọi layout chung
include 'templates/layout.html.php';
?>
