<?php
include '../header.php';

// Nếu đã đăng nhập, chuyển hướng đến trang chủ hoặc trang đặt phòng
if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}
// Ghi đè tiêu đề trang
echo "<script>document.title = 'Đăng Nhập';</script>";
?>
    <div class="auth-container">
        <div class="form-container">
            <h1>Đăng Nhập</h1>
            <?php
            if (isset($_GET['status']) && $_GET['status'] == 'reg_success') {
                echo '<p style="color: green; text-align: center; margin-bottom: 15px;">Đăng ký thành công! Vui lòng đăng nhập.</p>';
            }
            if (isset($_GET['error']) && $_GET['error'] == 'invalid_credentials') {
                echo '<p style="color: red; text-align: center; margin-bottom: 15px;">Email hoặc mật khẩu không đúng.</p>';
            }
            ?>
            <form action="../../control/controller.php" method="POST">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="txtemail" required>
                </div>
                <div class="form-group">
                    <label for="password">Mật Khẩu</label>
                    <input type="password" id="password" name="txtpassword" required>
                </div>
                <button type="submit" name="login_submit" class="submit-btn">Đăng Nhập</button>
            </form>
            <p class="form-link">Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a></p>
        </div>
    </div>
<?php
include '../footer.php';
?>