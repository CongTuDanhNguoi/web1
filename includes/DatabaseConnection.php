<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=student_forum', 'root', '');
}catch (Exception $e) {
    echo "Có lỗi xảy ra: " . $e->getMessage();
}