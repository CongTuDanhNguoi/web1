<?php
session_start();
include '../includes/DatabaseConnection.php';

// GIẢ LẬP ĐĂNG NHẬP: Bỏ dấu // ở dòng dưới để giả vờ User có ID = 2 đang đăng nhập để xem thư
// $_SESSION['user_id'] = 2; 

if (!isset($_SESSION['user_id'])) {
    die("Vui lòng đăng nhập để xem hộp thư!");
}
$current_user_id = $_SESSION['user_id'];

// Lấy tin nhắn từ Database và kết hợp với bảng users để biết tên người gửi
$sql = "SELECT messages.*, users.username AS sender_name 
        FROM messages 
        JOIN users ON messages.sender_id = users.id 
        WHERE receiver_id = :receiver_id 
        ORDER BY sent_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute(['receiver_id' => $current_user_id]);
$messages = $stmt->fetchAll();

// Gọi giao diện
ob_start();
include '../templates/inbox.html.php';
$output = ob_get_clean();
include '../templates/layout.html.php';
?>