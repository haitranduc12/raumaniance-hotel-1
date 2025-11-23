<?php
// Nhúng tệp cấu hình trung tâm
include_once __DIR__ . '/../config.php';

// Bảo vệ trang: Nếu admin chưa đăng nhập, đẩy về trang login
if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . BASE_URL . 'admin/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>view/style.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>admin/admin_style.css">
</head>
<body>
    <div class="admin-wrapper">
        <div class="admin-sidebar">
            <h3>Admin Panel</h3>
            <ul>
                <li><a href="<?php echo BASE_URL; ?>admin/dashboard.php">Dashboard</a></li>
                <li><a href="<?php echo BASE_URL; ?>admin/manage_rooms.php">Quản lý Loại phòng</a></li>
                <li><a href="<?php echo BASE_URL; ?>admin/manage_bookings.php">Quản lý Đơn đặt</a></li>
                <li><a href="<?php echo BASE_URL; ?>control/controller.php?action=logout">Đăng xuất</a></li>
            </ul>
        </div>
        <div class="admin-content">