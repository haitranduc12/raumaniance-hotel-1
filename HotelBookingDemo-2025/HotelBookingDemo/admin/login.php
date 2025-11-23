<?php
// Nhúng tệp cấu hình trung tâm
include_once __DIR__ . '/../config.php';

// Nếu admin đã đăng nhập, chuyển hướng tới dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: ' . BASE_URL . 'admin/dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>view/style.css">
</head>
<body>
    <div class="auth-container" style="margin-top: 100px;">
        <div class="form-container">
            <h1>Đăng Nhập Quản Trị</h1>
            <?php 
            if (isset($_GET['error'])) {
                $error_message = '';
                if ($_GET['error'] == 'wrong_password') {
                    $error_message = 'Sai mật khẩu. Vui lòng thử lại.';
                } else { // Mặc định cho 'invalid_credentials' hoặc các lỗi khác
                    $error_message = 'Tên đăng nhập hoặc mật khẩu không đúng.';
                }
                echo '<p style="color: red; text-align: center;">' . $error_message . '</p>';
            }
            ?>
            <form action="<?php echo BASE_URL; ?>control/controller.php" method="POST">
                <div class="form-group">
                    <label for="username">Tên đăng nhập</label>
                    <input type="text" id="username" name="txtusername" required>
                </div>
                <div class="form-group">
                    <label for="password">Mật Khẩu</label>
                    <input type="password" id="password" name="txtpassword" required>
                </div>
                <button type="submit" name="admin_login_submit" class="submit-btn">Đăng Nhập</button>
            </form>
        </div>
    </div>
</body>
</html>