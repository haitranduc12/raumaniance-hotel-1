<?php
include '../header.php';
// Ghi đè tiêu đề trang
echo "<script>document.title = 'Đăng Ký Tài Khoản';</script>";
?>

    <div class="auth-container">
        <div class="form-container">
            <h1>Đăng Ký Tài Khoản</h1>
            <form action="../../control/controller.php" method="POST">

                <div class="form-group">
                    <label for="fullname">Họ và Tên</label>
                    <input type="text" id="fullname" name="txtname" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="txtemail" required>
                </div>

                <div class="form-group">
                    <label for="phone">Số Điện Thoại</label>
                    <input type="tel" id="phone" name="txtsdt" required>
                </div>

                <div class="form-group">
                    <label for="password">Mật Khẩu</label>
                    <input type="password" id="password" name="txtpassword" required>
                </div>

                <button type="submit" name="register_submit" class="submit-btn">Đăng Ký</button>
            </form>
            <p class="form-link">Đã có tài khoản? <a href="login.php">Đăng nhập ngay</a></p>
        </div>
    </div>
<?php
include '../footer.php';
?>