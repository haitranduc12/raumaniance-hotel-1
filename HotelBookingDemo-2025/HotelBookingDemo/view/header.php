<?php
// Nhúng tệp cấu hình trung tâm
include_once __DIR__ . '/../config.php'; // Đã đúng, không cần thay đổi nhưng xác nhận lại
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raumaniance Hotel</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>view/style.css">
</head>
<body>
  <header>
    <div class="logo">
      <a href="<?php echo BASE_URL; ?>view/index.php"><img src="<?php echo BASE_URL; ?>view/image/logo.jpg" alt="Raumaniance Hotel"></a>
    </div>
    <nav>
      <ul>
        <li><a href="<?php echo BASE_URL; ?>view/index.php">TRANG CHỦ</a></li>
        <li><a href="<?php echo BASE_URL; ?>view/order/order.php">ĐẶT PHÒNG</a></li>
        <li><a href="<?php echo BASE_URL; ?>view/pricing.php">GIÁ PHÒNG</a></li>
        <li><a href="<?php echo BASE_URL; ?>view/contact.php">LIÊN HỆ</a></li>
      </ul>
    </nav>
    <div class="user-actions">
        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="user-info">
                <a href="<?php echo BASE_URL; ?>view/my_account.php" class="account-link">Tài khoản của tôi</a>
                <span>Chào, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="<?php echo BASE_URL; ?>control/controller.php?action=logout" class="logout-link">Đăng xuất</a>
            </div>
        <?php else: ?>
            <a href="<?php echo BASE_URL; ?>view/log/login.php" class="btn btn-outline">Đăng nhập</a>
            <a href="<?php echo BASE_URL; ?>view/log/register.php" class="btn btn-primary">Đăng ký</a>
        <?php endif; ?>
    </div>
  </header>
  --
