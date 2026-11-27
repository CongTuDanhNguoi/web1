<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /COMP1841/Coursework/login.php');
    exit();
}
if (isset($_POST['message'])) {
    
    // Lấy dữ liệu người dùng nhập từ form
    $sender = $_POST['sender_email'];
    $recipient = $_POST['recipient_email'];
    $message = $_POST['message'];
    
    // Cấu hình SMTP của trường Greenwich
    ini_set("SMTP", "smtp-public.gre.ac.uk");
    // Lấy mail của người gửi gán vào cấu hình hệ thống
    ini_set("sendmail_from", $sender); 
    
    // Tạo Header để thư gửi đi hiển thị đúng tên người gửi thay vì ẩn danh
    $headers = "From: " . $sender . "\r\n";
    $headers .= "Reply-To: " . $sender . "\r\n";
    
    // Gọi hàm mail() với các biến động
    // Cấu trúc: mail(Người_nhận, Tiêu_đề, Nội_dung, Thông_tin_phụ)
    @mail($recipient, "Message from Student Forum", $message, $headers);
    
    $title = "Thank You";
    $output = "<div class='alert-success'>Email đã được gửi thành công từ <strong>$sender</strong> đến <strong>$recipient</strong>!</div>";

} else {
    
    $title = "Contact Us";
    ob_start();
    include 'templates/mailform.html.php';
    $output = ob_get_clean();

}

include 'templates/layout.html.php';
?>