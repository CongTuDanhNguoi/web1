<?php
session_start();
include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunctions.php';

$title = 'Login';
$hideNav = true; // Ẩn thanh nav như bạn yêu cầu

if (isset($_POST['username'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Truy vấn kiểm tra username và password trực tiếp
    $sql = "SELECT * FROM users WHERE username = :username AND password = :password";
    $stmt = query($pdo, $sql, [
        'username' => $username,
        'password' => $password
    ]);
    $user = $stmt->fetch();

    if ($user) {
        // Đăng nhập thành công, lưu session và chuyển hướng về trang chủ index.php
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: index.php');
        exit();
    } else {
        $error = 'Invalid username or password';
    }
}

ob_start();
include 'templates/login.html.php';
$output = ob_get_clean();
include 'templates/layout.html.php';
?>