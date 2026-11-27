<?php
session_start();
include '../includes/DatabaseConnection.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /COMP1841/Coursework/login.php');
    exit();
}

$current_user_id = $_SESSION['user_id'];

// Kiểm tra xem có truyền ID của thư lên URL không
if (!isset($_GET['id'])) {
    header('Location: inbox.php');
    exit();
}
$message_id = $_GET['id'];

// Lấy chi tiết 1 bức thư (dùng fetch() thay vì fetchAll())
$sql = "SELECT messages.*, users.username AS sender_name 
        FROM messages 
        JOIN users ON messages.sender_id = users.id 
        WHERE messages.id = :id AND messages.receiver_id = :receiver_id";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    'id' => $message_id, 
    'receiver_id' => $current_user_id
]);
$message = $stmt->fetch(); // Lấy ra 1 dòng dữ liệu duy nhất

if (!$message) {
    die("Message not found or you do not have permission to view it.");
}

$title = "Đọc tin nhắn";
ob_start();
include '../templates/read_message.html.php';
$output = ob_get_clean();
include '../templates/layout.html.php';
?>