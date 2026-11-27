<?php
session_start();
include '../includes/DatabaseConnection.php';

// GIẢ LẬP ĐĂNG NHẬP: Bỏ dấu // ở dòng dưới để giả vờ User có ID = 1 đang đăng nhập
// $_SESSION['user_id'] = 1; 

if (!isset($_SESSION['user_id'])) {
    die("Vui lòng đăng nhập để gửi thư!");
}
$current_user_id = $_SESSION['user_id'];

// Lấy danh sách người dùng (loại trừ bản thân) để đổ vào menu chọn người nhận
$sqlUsers = "SELECT id, username FROM users WHERE id != :current_user";
$stmtUsers = $pdo->prepare($sqlUsers);
$stmtUsers->execute(['current_user' => $current_user_id]);
$users = $stmtUsers->fetchAll();

// Khi người dùng bấm nút Gửi
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $sql = "INSERT INTO messages (sender_id, receiver_id, title, content) 
                VALUES (:sender_id, :receiver_id, :title, :content)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'sender_id' => $current_user_id,
            'receiver_id' => $_POST['receiver_id'],
            'title' => $_POST['title'],
            'content' => $_POST['content']
        ]);
        
        // Gửi thành công thì chuyển hướng về hộp thư
        header('Location: inbox.php');
        exit();
    } catch (PDOException $e) {
        $error = "Lỗi: " . $e->getMessage();
    }
}

// Gọi giao diện
ob_start();
include '../templates/compose.html.php';
$output = ob_get_clean();
include '../templates/layout.html.php';
?>