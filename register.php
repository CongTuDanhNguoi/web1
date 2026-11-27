<?php
session_start();
include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunctions.php';

$title = 'Register';
$hideNav = true;

if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Thêm cột email vào câu lệnh SQL
    $sql = 'INSERT INTO users (username, email, password) VALUES (:username, :email, :password)';
    
    try {
        query($pdo, $sql, [
            'username' => $username,
            'email' => $email,
            'password' => $password
        ]);

        // Đăng ký thành công -> Chuyển hướng sang trang login
        header('Location: login.php');
        exit();
    } catch (PDOException $e) {
        $error = 'Đăng ký thất bại (Tên đăng nhập hoặc Email đã tồn tại).';
    }
}

ob_start();
include 'templates/register.html.php';
$output = ob_get_clean();
include 'templates/layout.html.php';
?>