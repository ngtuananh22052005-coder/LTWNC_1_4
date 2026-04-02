<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    $_SESSION['message']  = "Vui lòng nhập đầy đủ thông tin!";
    $_SESSION['msg_type'] = "danger";
    header("Location: index.php");
    exit();
}

$conn = getConnection();

// Dùng prepared statement để tránh SQL injection
$stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    // So sánh mật khẩu với hash trong DB
    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['message']  = "Đăng nhập thành công!";
        $_SESSION['msg_type'] = "success";
        $stmt->close();
        $conn->close();
        header("Location: welcome.php");
        exit();
    }
}

$_SESSION['message']  = "Đăng nhập thất bại! Tên người dùng hoặc mật khẩu không đúng.";
$_SESSION['msg_type'] = "danger";
$stmt->close();
$conn->close();
header("Location: index.php");
exit();
?>
