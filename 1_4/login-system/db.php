<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Thay bằng username MySQL của bạn
define('DB_PASS', '');           // Thay bằng password MySQL của bạn
define('DB_NAME', 'login_system');

function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Kết nối thất bại: " . $conn->connect_error);
    }
    $conn->set_charset("utf8mb4");
    return $conn;
}
?>
