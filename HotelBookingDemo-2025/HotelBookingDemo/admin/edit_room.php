<?php
include 'admin_header.php';
include_once __DIR__ . '/../model/connect.php';
include_once __DIR__ . '/../model/model_ks.php';

// Kiểm tra xem có ID được truyền vào không
if (!isset($_GET['id'])) {
    echo "<h1>Lỗi: Không tìm thấy loại phòng.</h1>";
    include 'admin_footer.php';
    exit;
}

$id = intval($_GET['id']);
$data_handler = new data_contact($conn);
$room_type = $data_handler->get_room_type_by_id($id);

// Nếu không tìm thấy loại phòng với ID tương ứng
if (!$room_type) {
    echo "<h1>Lỗi: Loại phòng không tồn tại.</h1>";
    include 'admin_footer.php';
    exit;
}
?>
<script>document.title = 'Sửa Loại Phòng - <?php echo htmlspecialchars($room_type['name']); ?>';</script>

<h1>Sửa Loại Phòng</h1>

<div class="admin-form">
    <form action="<?php echo BASE_URL; ?>control/controller.php" method="POST" enctype="multipart/form-data">
        <!-- Trường ẩn để gửi ID của loại phòng cần cập nhật -->
        <input type="hidden" name="id" value="<?php echo $room_type['id']; ?>">

        <div class="form-group">
            <label for="name">Tên loại phòng</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($room_type['name']); ?>" required>
        </div>
        <div class="form-group">
            <label for="room_key">Mã loại phòng (không thể thay đổi)</label>
            <input type="text" id="room_key" name="room_key" value="<?php echo htmlspecialchars($room_type['room_key']); ?>" readonly style="background-color: #eee;">
        </div>
        <div class="form-group">
            <label for="price">Giá (VNĐ)</label>
            <input type="number" id="price" name="price" value="<?php echo $room_type['price']; ?>" required>
        </div>
        <div class="form-group">
            <label for="image">Hình ảnh mới (để trống nếu không muốn thay đổi)</label>
            <input type="file" id="image" name="image" accept="image/*">
            <p>Ảnh hiện tại:</p>
            <img src="<?php echo BASE_URL . htmlspecialchars($room_type['image']); ?>" alt="Ảnh hiện tại" style="max-width: 150px; margin-top: 10px;">
        </div>
        <button type="submit" name="update_room_type" class="submit-btn">Cập Nhật Phòng</button>
    </form>
</div>

<?php
include 'admin_footer.php';
?>