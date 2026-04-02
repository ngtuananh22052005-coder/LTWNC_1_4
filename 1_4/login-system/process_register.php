<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register.php");
    exit();
}

$username         = trim($_POST['username'] ?? '');
$password         = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Validation
if (empty($username) || empty($password) || empty($confirm_password)) {
    $_SESSION['message']  = "Vui lòng nhập đầy đủ thông tin!";
    $_SESSION['msg_type'] = "danger";
    header("Location: register.php");
    exit();
}

if (strlen($password) < 6) {
    $_SESSION['message']  = "Mật khẩu phải có ít nhất 6 ký tự!";
    $_SESSION['msg_type'] = "danger";
    header("Location: register.php");
    exit();
}

if ($password !== $confirm_password) {
    $_SESSION['message']  = "Mật khẩu xác nhận không khớp!";
    $_SESSION['msg_type'] = "danger";
    header("Location: register.php");
    exit();
}

$conn = getConnection();

// Kiểm tra username đã tồn tại chưa
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $_SESSION['message']  = "Tên người dùng đã tồn tại, vui lòng chọn tên khác!";
    $_SESSION['msg_type'] = "danger";
    $stmt->close();
    $conn->close();
    header("Location: register.php");
    exit();
}
$stmt->close();

// Hash mật khẩu trước khi lưu
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hashed_password);

if ($stmt->execute()) {
    $_SESSION['message']  = "Đăng ký thành công! Vui lòng đăng nhập.";
    $_SESSION['msg_type'] = "success";
    $stmt->close();
    $conn->close();
    header("Location: index.php");
    exit();
} else {
    $_SESSION['message']  = "Đăng ký thất bại, vui lòng thử lại!";
    $_SESSION['msg_type'] = "danger";
    $stmt->close();
    $conn->close();
    header("Location: register.php");
    exit();
}
?>
