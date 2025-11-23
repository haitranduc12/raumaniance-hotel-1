<?php
include 'admin_header.php';
include_once __DIR__ . '/../model/connect.php';
include_once __DIR__ . '/../model/model_ks.php';

$data_handler = new data_contact($conn);
$room_types = $data_handler->get_all_room_types();
?>
<script>document.title = 'Quản lý Loại phòng';</script>

<h1>Quản lý Loại phòng</h1>

<!-- Form thêm loại phòng mới -->
<div class="admin-form">
    <h2>Thêm Loại Phòng Mới</h2>
    <form action="<?php echo BASE_URL; ?>control/controller.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Tên loại phòng</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="room_key">Mã loại phòng (vd: don, doi, vip)</label>
            <input type="text" id="room_key" name="room_key" required>
        </div>
        <div class="form-group">
            <label for="price">Giá (VNĐ)</label>
            <input type="number" id="price" name="price" required>
        </div>
        <div class="form-group">
            <label for="image">Hình ảnh</label>
            <input type="file" id="image" name="image" accept="image/*" required>
        </div>
        <button type="submit" name="add_room_type" class="submit-btn">Thêm Phòng</button>
    </form>
</div>

<!-- Bảng hiển thị các loại phòng -->
<h2>Danh sách các loại phòng</h2>
<table class="data-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Mã</th>
            <th>Tên Loại Phòng</th>
            <th>Giá</th>
            <th>Hình ảnh</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($room_types)): ?>
            <?php foreach ($room_types as $type): ?>
                <tr>
                    <td><?php echo $type['id']; ?></td>
                    <td><?php echo htmlspecialchars($type['room_key']); ?></td>
                    <td><?php echo htmlspecialchars($type['name']); ?></td>
                    <td><?php echo number_format($type['price'], 0, ',', '.'); ?> VNĐ</td>
                    <td>
                        <img src="<?php echo BASE_URL . htmlspecialchars($type['image']); ?>" alt="<?php echo htmlspecialchars($type['name']); ?>">
                    </td>
                    <td class="action-links">
                        <a href="<?php echo BASE_URL; ?>admin/edit_room.php?id=<?php echo $type['id']; ?>" class="edit-link">Sửa</a>
                        <a href="<?php echo BASE_URL; ?>control/controller.php?action=delete_room_type&id=<?php echo $type['id']; ?>" class="delete-link" onclick="return confirm('Bạn có chắc chắn muốn xóa loại phòng này?');">Xóa</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" style="text-align: center;">Chưa có loại phòng nào.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php
include 'admin_footer.php';
?>