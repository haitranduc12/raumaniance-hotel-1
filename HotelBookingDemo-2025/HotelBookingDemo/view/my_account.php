<?php
// Bước 1: Nhúng config để khởi tạo session
include_once __DIR__ . '/../config.php';

// Bước 2: Bây giờ mới kiểm tra session, vì session đã được khởi tạo.
if (!isset($_SESSION['user_id'])) {
    header('Location: /HotelBookingDemo-2025/HotelBookingDemo/view/log/login.php');
    exit;
}

// Bước 3: Nhúng các tệp còn lại sau khi đã xác thực
include 'header.php'; 
include_once '../model/connect.php';
include_once '../model/model_ks.php';

$data_handler = new data_contact($conn);
$user_id = $_SESSION['user_id'];
$bookings = $data_handler->get_user_bookings($user_id);

// Ghi đè tiêu đề trang bằng JavaScript
echo "<script>document.title = 'Tài Khoản Của Tôi';</script>";
?>

<div class="account-container">
    <h1>Tài Khoản Của Tôi</h1>
    <p>Chào mừng <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>. Dưới đây là lịch sử đặt phòng của bạn.</p>

    <div class="booking-history">
        <h2>Lịch Sử Đặt Phòng</h2>
        <?php if (!empty($bookings)): ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Mã Đơn</th>
                        <th>Tên Phòng</th>
                        <th>Ngày Nhận</th>
                        <th>Ngày Trả</th>
                        <th>Tổng Tiền</th>
                        <th>Chi Tiết</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td>#<?php echo $booking['id']; ?></td>
                            <td><?php echo htmlspecialchars($booking['tenPhong']); ?></td>
                            <td><?php echo date("d/m/Y", strtotime($booking['ngayNhanPhong'])); ?></td>
                            <td><?php echo date("d/m/Y", strtotime($booking['ngayTraPhong'])); ?></td>
                            <td><?php echo number_format($booking['tongTien'], 0, ',', '.'); ?> VNĐ</td>
                                <td><a href="/HotelBookingDemo-2025/HotelBookingDemo/view/hóa đơn/hoadon.php?booking_id=<?php echo $booking['id']; ?>" class="invoice-link">Xem Hóa Đơn</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="no-bookings">Bạn chưa có đơn đặt phòng nào.</p>
        <?php endif; ?>
    </div>
</div>

<?php 
include 'footer.php'; 
?>