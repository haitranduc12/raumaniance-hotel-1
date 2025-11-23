<?php
include '../header.php'; // Đảm bảo session_start() được gọi trước khi truy cập $_SESSION
include_once __DIR__ . '/../../model/connect.php';
include_once __DIR__ . '/../../model/model_ks.php';

// Lấy tên người dùng từ session để hiển thị lời chào
$user_name = isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'Quý khách';

// Khởi tạo model và lấy tất cả các loại phòng từ CSDL
$data_handler = new data_contact($conn);
$room_types_from_db = $data_handler->get_all_room_types();

// Chuyển đổi mảng để có key là 'room_key' (don, doi, vip) để dễ truy cập
$all_rooms = [];
foreach ($room_types_from_db as $type) {
    // Thêm 'key' vào mỗi mảng con để tương thích với JS
    $type['key'] = $type['room_key'];
    $all_rooms[$type['room_key']] = $type;
}

// Lấy loại phòng từ URL, nếu không có thì mặc định là phòng đơn.
$room_key = isset($_GET['room']) && array_key_exists($_GET['room'], $all_rooms) ? $_GET['room'] : 'don';
$selected_room = $all_rooms[$room_key];

// Ghi đè tiêu đề trang bằng JavaScript
echo "<script>document.title = 'Đặt Phòng - " . htmlspecialchars($selected_room['name']) . "';</script>";
?>

    <div class="order-page-container">
        <div class="order-form-container">
            <h1>Thông Tin Đặt Phòng</h1>
            <p class="form-intro-text">Chào mừng, <strong><?php echo $user_name; ?></strong>. Vui lòng chọn ngày để hoàn tất đặt phòng.</p>
            <form action="<?php echo BASE_URL; ?>control/controller.php" method="POST">
                <!-- Trường ẩn để gửi loại phòng (don, doi, vip) -->
                <input type="hidden" id="room_type_hidden" name="room_type" value="<?php echo $room_key; ?>">
                <input type="hidden" name="room_price" id="room_price_hidden" value="<?php echo $selected_room['price']; ?>">

                <div class="form-group">
                    <label for="room_type_select">Chọn Loại Phòng</label>
                    <select id="room_type_select">
                        <?php foreach ($all_rooms as $room): ?>
                            <option value="<?php echo $room['room_key']; ?>" <?php echo ($room['room_key'] === $room_key) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($room['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group-inline">
                    <div class="form-group">
                        <label for="checkin">Ngày Nhận Phòng</label>
                        <input type="date" id="checkin" name="txtcheckin" required>
                    </div>
                    <div class="form-group">
                        <label for="checkout">Ngày Trả Phòng</label>
                        <input type="date" id="checkout" name="txtcheckout" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="num_nights">Số đêm</label>
                    <input type="number" id="num_nights" name="num_nights" value="1" min="1" readonly>
                </div>

                <button type="submit" name="txtsubmit" class="submit-btn">Xác Nhận Đặt Phòng</button>
            </form>
        </div>

        <div class="order-summary-container">
            <h2>Tóm Tắt Đơn Hàng</h2>
            <img id="room_image_summary" src="<?php echo BASE_URL . htmlspecialchars($selected_room['image']); ?>" alt="<?php echo htmlspecialchars($selected_room['name']); ?>" class="room-image-summary">
            <h3 id="room_name_summary"><?php echo htmlspecialchars($selected_room['name']); ?></h3>
            <div class="price-details">
                <p><span>Giá mỗi đêm:</span> <span id="price_per_night_display"><?php echo number_format($selected_room['price'], 0, ',', '.'); ?> VNĐ</span></p>
                <hr>
                <p class="total-price"><span>Tổng cộng:</span> <strong id="total_price_display"><?php echo number_format($selected_room['price'], 0, ',', '.'); ?> VNĐ</strong></p>
            </div>
        </div>
    </div>

    <script>
        // Lấy dữ liệu tất cả các phòng từ PHP
        const allRoomsData = <?php echo json_encode($all_rooms); ?>;
        const baseUrl = '<?php echo BASE_URL; ?>';

        // Các element trên trang
        const roomTypeSelect = document.getElementById('room_type_select');
        const checkinDate = document.getElementById('checkin');
        const checkoutDate = document.getElementById('checkout');
        const numNightsInput = document.getElementById('num_nights');
        
        // Các element cần cập nhật
        const roomImageSummary = document.getElementById('room_image_summary');
        const roomNameSummary = document.getElementById('room_name_summary');
        const pricePerNightDisplay = document.getElementById('price_per_night_display');
        const totalPriceDisplay = document.getElementById('total_price_display');
        const roomTypeHidden = document.getElementById('room_type_hidden');
        let pricePerNight = <?php echo $selected_room['price']; ?>;

        function calculateTotal() {
            const date1 = new Date(checkinDate.value);
            const date2 = new Date(checkoutDate.value);
            if (checkinDate.value && checkoutDate.value && date2 > date1) {
                const diffTime = Math.abs(date2 - date1);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                
                if (diffDays <= 0) return; // Ngày trả phải sau ngày nhận

                numNightsInput.value = diffDays;
                const total = diffDays * pricePerNight;
                totalPriceDisplay.textContent = total.toLocaleString('vi-VN') + ' VNĐ';
            } else {
                // Nếu ngày không hợp lệ, chỉ hiển thị giá 1 đêm
                numNightsInput.value = 1;
                totalPriceDisplay.textContent = pricePerNight.toLocaleString('vi-VN') + ' VNĐ';
            }
        }

        function updateRoomDetails() {
            const selectedKey = roomTypeSelect.value;
            const selectedRoom = allRoomsData[selectedKey];

            // Cập nhật giá trị ẩn để gửi đi
            roomTypeHidden.value = selectedKey;
            pricePerNight = selectedRoom.price;

            // Cập nhật phần tóm tắt đơn hàng
            roomImageSummary.src = `${baseUrl}${selectedRoom.image}`; // Sử dụng BASE_URL
            roomImageSummary.alt = selectedRoom.name;
            roomNameSummary.textContent = selectedRoom.name;
            pricePerNightDisplay.textContent = selectedRoom.price.toLocaleString('vi-VN') + ' VNĐ';

            // Tính toán lại tổng tiền
            calculateTotal();
        }

        // Đặt ngày nhận phòng tối thiểu là hôm nay
        checkinDate.min = new Date().toISOString().split("T")[0];

        checkinDate.addEventListener('change', calculateTotal);
        checkoutDate.addEventListener('change', calculateTotal);
        roomTypeSelect.addEventListener('change', updateRoomDetails);
    </script>

<?php
include '../footer.php';
?>