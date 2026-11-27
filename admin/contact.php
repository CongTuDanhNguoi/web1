<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /COMP1841/Coursework/login.php');
    exit();
}
// Dựa trên mã nguồn Slide 14 của bài giảng
if (isset($_POST['message'])) {
    
    $title = "thank you";
    $message = $_POST['message'];
    
    /* Ghi chú quan trọng: Bạn cần dòng 7 và 8 để tệp php.ini biết 
       tài khoản email nào sẽ được dùng để gửi thư */
    ini_set("SMTP", "smtp-public.gre.ac.uk");
    ini_set("sendmail_from", "email_cua_ban@gre.ac.uk"); // Hãy điền email sinh viên của bạn vào đây!
    
    // Sử dụng email của bạn ở dòng trên và dòng dưới. TUYỆT ĐỐI KHÔNG dùng email của giảng viên (pm76@gre.ac.uk)!
    mail("email_cua_ban@gre.ac.uk", "mail test", $message); 
    
    $output = "Thank you for your message we will get back to you shortly";

} else {
    
    $title = "contact us";
    ob_start();
    include 'templates/mailform.html.php';
    $output = ob_get_clean();

}

include 'templates/layout.html.php';
?>