<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /COMP1841/Coursework/login.php');
    exit();
}
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';

// Kiểm tra xem có nhận được ID của bài viết cần xóa không
if (isset($_GET['id'])) {
    try {
        // Gọi hàm xóa từ DatabaseFunctions
        deletePost($pdo, $_GET['id']);
    } catch (PDOException $e) {
        // Nếu có lỗi CSDL thì dừng lại và in ra để debug
        die("Lỗi khi xóa bài viết: " . $e->getMessage());
    }
}

// Xóa xong thì tự động quay về trang danh sách
header('Location: post.php');
exit();
?>