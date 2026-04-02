<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$username = htmlspecialchars($_SESSION['username']);

$message = $_SESSION['message'] ?? '';
$type    = $_SESSION['msg_type'] ?? '';
unset($_SESSION['message'], $_SESSION['msg_type']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chào Mừng</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <?php if ($message): ?>
            <div class="alert alert-<?= htmlspecialchars($type) ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <div class="welcome-box">
            <h1>Xin chào!</h1>
            <p>Chào mừng bạn, <strong><?= $username ?></strong>. Bạn đã đăng nhập thành công.</p>
            <a href="logout.php" class="btn-logout">Đăng Xuất</a>
        </div>
    </div>
</body>
</html>
