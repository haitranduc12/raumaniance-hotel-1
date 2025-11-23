<?php
include 'admin_header.php';
include_once __DIR__ . '/../model/connect.php';
include_once __DIR__ . '/../model/model_ks.php';

$data_handler = new data_contact($conn);
$all_bookings = $data_handler->get_all_bookings();
?>
<script>document.title = 'Quản lý Đơn Đặt Phòng';</script>

<h1>Quản lý Đơn Đặt Phòng</h1>

<p>Dưới đây là danh sách tất cả các đơn đặt phòng của khách hàng.</p>

<!-- Bảng hiển thị các đơn đặt phòng -->
<table class="data-table">
    <thead>
        <tr>
            <th>Mã Đơn</th>
            <th>Tên Khách Hàng</th>
            <th>Tên Phòng</th>
            <th>Ngày Nhận</th>
            <th>Ngày Trả</th>
            <th>Tổng Tiền</th>
            <th>Ngày Đặt</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($all_bookings)): ?>
            <?php foreach ($all_bookings as $booking): ?>
                <tr>
                    <td>#<?php echo $booking['id']; ?></td>
                    <td><?php echo htmlspecialchars($booking['tenDayDu']); ?></td>
                    <td><?php echo htmlspecialchars($booking['tenPhong']); ?></td>
                    <td><?php echo date("d/m/Y", strtotime($booking['ngayNhanPhong'])); ?></td>
                    <td><?php echo date("d/m/Y", strtotime($booking['ngayTraPhong'])); ?></td>
                    <td><?php echo number_format($booking['tongTien'], 0, ',', '.'); ?> VNĐ</td>
                    <td><?php echo date("H:i d/m/Y", strtotime($booking['ngayDat'])); ?></td>
                    <td><a href="<?php echo BASE_URL; ?>view/hóa đơn/hoadon.php?booking_id=<?php echo $booking['id']; ?>" target="_blank" class="edit-link">Xem Hóa Đơn</a></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" style="text-align: center;">Chưa có đơn đặt phòng nào.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php
include 'admin_footer.php';
?>