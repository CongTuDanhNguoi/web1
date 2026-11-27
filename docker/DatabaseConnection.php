<?php
// Ban dung cho Docker: ket noi toi container "db" thay vi localhost
try {
    $pdo = new PDO('mysql:host=db;dbname=student_forum;charset=utf8mb4', 'root', '');
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
