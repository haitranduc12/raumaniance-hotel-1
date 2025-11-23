<?php
// Nhúng các tệp cần thiết để sử dụng session, kết nối CSDL và các hàm model
include '../header.php';

// Khởi tạo biến để chứa thông báo lỗi
$error_message = null;
include_once '../../model/connect.php';
include_once '../../model/model_ks.php';

// Kiểm tra xem có booking_id được truyền qua không
if (!isset($_GET['booking_id'])) {
    $error_message = "Không tìm thấy thông tin đặt phòng.";
} else {
    $booking_id = intval($_GET['booking_id']);

    // Khởi tạo model và lấy chi tiết đơn đặt phòng
    $data_handler = new data_contact($conn);
    $details = $data_handler->get_booking_details($booking_id);

    // Nếu không tìm thấy chi tiết, thông báo lỗi
    if (!$details) {
        $error_message = "Hóa đơn không hợp lệ hoặc không tồn tại.";
    }
    // (Bảo mật) Kiểm tra quyền truy cập:
    // Cho phép nếu là admin, hoặc là người dùng sở hữu hóa đơn.
    elseif (!isset($_SESSION['admin_id']) && (!isset($_SESSION['user_id']) || $details['idKhach'] != $_SESSION['user_id'])) {
        // Nếu không phải admin VÀ (người dùng chưa đăng nhập HOẶC không phải chủ hóa đơn)
        // thì báo lỗi.
        $error_message = "Bạn không có quyền xem hóa đơn này.";
        // Nếu chưa đăng nhập, chuyển về trang login
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . 'view/log/login.php');
            exit;
        }
    } else {
        // Tính toán số đêm
        $checkin_date = new DateTime($details['ngayNhanPhong']);
        $checkout_date = new DateTime($details['ngayTraPhong']);
        $interval = $checkin_date->diff($checkout_date);
        $num_nights = $interval->days;

        // Ghi đè tiêu đề trang bằng JavaScript
        echo "<script>document.title = 'Hóa Đơn #" . $details['booking_id'] . "';</script>";
    }
}
?>
    <div class="invoice-container">
        <?php if ($error_message): ?>
            <div class="invoice-header">
                <h1>Đã xảy ra lỗi</h1>
            </div>
            <p class="no-bookings"><?php echo $error_message; ?></p>
            <div class="invoice-footer">
                <a href="/HotelBookingDemo-2025/HotelBookingDemo/view/index.php" class="back-link">Quay về Trang Chủ</a>
            </div>
        <?php else: ?>
            <div class="invoice-header">
                <h1>Hóa Đơn Đặt Phòng</h1>
                <p>Cảm ơn bạn đã tin tưởng và đặt phòng tại Raumaniance Hotel!</p>
            </div>

            <div class="customer-details">
                <h3>Thông Tin Khách Hàng</h3>
                <p><strong>Họ và tên:</strong> <?php echo htmlspecialchars($details['tenDayDu']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($details['email']); ?></p>
                <p><strong>Số điện thoại:</strong> <?php echo htmlspecialchars($details['soDienThoai']); ?></p>
            </div>

            <div class="booking-details">
                <h3>Chi Tiết Đặt Phòng (Mã: #<?php echo $details['booking_id']; ?>)</h3>
                <table class="invoice-table">
                    <tr><th>Phòng</th><td><?php echo htmlspecialchars($details['tenPhong']); ?></td></tr>
                    <tr><th>Ngày nhận phòng</th><td><?php echo date("d/m/Y", strtotime($details['ngayNhanPhong'])); ?></td></tr>
                    <tr><th>Ngày trả phòng</th><td><?php echo date("d/m/Y", strtotime($details['ngayTraPhong'])); ?></td></tr>
                    <tr><th>Số đêm</th><td><?php echo $num_nights; ?></td></tr>
                    <tr><th>Giá mỗi đêm</th><td><?php echo number_format($details['giaMoiDem'], 0, ',', '.'); ?> VNĐ</td></tr>
                    <tr class="invoice-total"><th>Tổng cộng</th><td><?php echo number_format($details['tongTien'], 0, ',', '.'); ?> VNĐ</td></tr>
                </table>
            </div>

            <div class="invoice-footer">
                <p>Hóa đơn được tạo vào lúc: <?php echo date("H:i:s d/m/Y", strtotime($details['ngayDat'])); ?></p>
                <p>Vui lòng kiểm tra lại thông tin. Mọi thắc mắc xin liên hệ quầy lễ tân.</p>
                <a href="/HotelBookingDemo-2025/HotelBookingDemo/view/my_account.php" class="back-link">Quay về Lịch sử đặt phòng</a>
            </div>
        <?php endif; ?>
    </div>
<?php
include '../footer.php';
?>