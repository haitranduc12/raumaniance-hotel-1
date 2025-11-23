<?php
class data_contact {
    private $conn;

    // Constructor để nhận kết nối CSDL
    public function __construct($db_connection) {
        $this->conn = $db_connection;
    }

    // Hàm thêm người dùng mới vào bảng khachhang
    public function insert_user($tenDayDu, $email, $soDienThoai, $matKhauHash) {
        $sql = "INSERT INTO khachhang (tenDayDu, email, soDienThoai, matKhauHash) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($this->conn, $sql);

        if ($stmt === false) {
            error_log("MySQLi prepare failed: " . mysqli_error($this->conn));
            return false;
        }

        mysqli_stmt_bind_param($stmt, "ssss", $tenDayDu, $email, $soDienThoai, $matKhauHash);
        
        $execute = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $execute;
    }

    // Hàm lấy thông tin người dùng bằng email từ bảng khachhang
    public function get_user_by_email($email) {
        $sql = "SELECT id, tenDayDu, email, matKhauHash FROM khachhang WHERE email = ? LIMIT 1";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $user;
    }

    // Hàm tìm một phòng còn trống dựa trên loại phòng
    public function find_available_room($loaiPhong, $checkin_date, $checkout_date) {
        // Tìm một phòng thuộc loại phòng được yêu cầu VÀ không có lịch đặt nào
        // xung đột với khoảng thời gian [checkin, checkout) của khách.
        // Một phòng bị xung đột nếu:
        // (ngày nhận của đơn cũ < ngày trả của khách) VÀ (ngày trả của đơn cũ > ngày nhận của khách)
        $sql = "SELECT p.id, lp.price AS gia 
                FROM phong p
                JOIN loaiphong lp ON p.id_loaiphong = lp.id
                WHERE lp.room_key = ? 
                AND p.id NOT IN (
                    SELECT idPhong FROM datphong 
                    WHERE 
                        (ngayNhanPhong < ? AND ngayTraPhong > ?)
                )
                LIMIT 1";
        
        $stmt = mysqli_prepare($this->conn, $sql);
        if ($stmt === false) { return null; }

        mysqli_stmt_bind_param($stmt, "sss", $loaiPhong, $checkout_date, $checkin_date);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $room = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $room;
    }

    // Hàm tạo một đơn đặt phòng mới trong bảng datphong
    public function create_booking($idKhach, $idPhong, $ngayNhan, $ngayTra, $tongTien) {
        // Sử dụng prepared statements để chống SQL Injection
        $sql = "INSERT INTO datphong (idKhach, idPhong, ngayNhanPhong, ngayTraPhong, tongTien) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($this->conn, $sql);

        if ($stmt === false) {
            error_log("MySQLi prepare failed: " . mysqli_error($this->conn));
            return false;
        }

        mysqli_stmt_bind_param($stmt, "iissd", $idKhach, $idPhong, $ngayNhan, $ngayTra, $tongTien);
        
        $execute = mysqli_stmt_execute($stmt);
        if ($execute) {
            $last_id = mysqli_insert_id($this->conn); // Lấy ID của đơn đặt phòng vừa tạo
            mysqli_stmt_close($stmt);
            return $last_id; // Trả về ID
        } else {
            mysqli_stmt_close($stmt);
            return false; // Trả về false nếu thất bại
        }
    }

    // Hàm lấy chi tiết một đơn đặt phòng để xuất hóa đơn
    public function get_booking_details($booking_id) {
        $sql = "SELECT 
                    dp.id AS booking_id,
                    dp.ngayNhanPhong,
                    dp.ngayTraPhong,
                    dp.tongTien,
                    dp.ngayDat,
                    kh.id AS idKhach,
                    kh.tenDayDu,
                    kh.email,
                    kh.soDienThoai,
                    p.tenPhong,
                    lp.price AS giaMoiDem
                FROM datphong AS dp
                JOIN khachhang AS kh ON dp.idKhach = kh.id
                JOIN phong AS p ON dp.idPhong = p.id
                JOIN loaiphong AS lp ON p.id_loaiphong = lp.id
                WHERE dp.id = ? LIMIT 1";
        
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $booking_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $details = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $details;
    }

    // Hàm lấy tất cả các đơn đặt phòng của một người dùng
    public function get_user_bookings($user_id) {
        $sql = "SELECT 
                    dp.id,
                    dp.ngayNhanPhong,
                    dp.ngayTraPhong,
                    dp.tongTien,
                    dp.ngayDat,
                    p.tenPhong
                FROM datphong AS dp
                JOIN phong AS p ON dp.idPhong = p.id
                WHERE dp.idKhach = ?
                ORDER BY dp.ngayDat DESC";
        
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $bookings = mysqli_fetch_all($result, MYSQLI_ASSOC);
        mysqli_stmt_close($stmt);
        return $bookings;
    }

    // === ADMIN FUNCTIONS ===

    // Hàm lấy thông tin admin bằng username
    public function get_admin_by_username($username) {
        $sql = "SELECT id, username, password_hash, full_name FROM admins WHERE username = ? LIMIT 1";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    // Hàm lấy tất cả các loại phòng từ bảng loaiphong
    public function get_all_room_types() {
        $sql = "SELECT id, room_key, name, price, image FROM loaiphong ORDER BY price ASC";
        $result = mysqli_query($this->conn, $sql);
        // Trả về một mảng các loại phòng
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Hàm thêm một loại phòng mới
    public function add_room_type($room_key, $name, $price, $image_path) {
        $sql = "INSERT INTO loaiphong (room_key, name, price, image) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssds", $room_key, $name, $price, $image_path);
        $execute = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $execute;
    }

    // Hàm lấy thông tin một loại phòng bằng ID
    public function get_room_type_by_id($id) {
        $sql = "SELECT id, room_key, name, price, image FROM loaiphong WHERE id = ? LIMIT 1";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    // Hàm xóa một loại phòng
    public function delete_room_type($id) {
        // Cần kiểm tra xem có phòng nào đang sử dụng loại phòng này không trước khi xóa
        $sql = "DELETE FROM loaiphong WHERE id = ?";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        return mysqli_stmt_execute($stmt);
    }

    // Hàm cập nhật thông tin một loại phòng
    public function update_room_type($id, $name, $price, $image_path = null) {
        // Nếu không có ảnh mới, chỉ cập nhật tên và giá
        if ($image_path === null) {
            $sql = "UPDATE loaiphong SET name = ?, price = ? WHERE id = ?";
            $stmt = mysqli_prepare($this->conn, $sql);
            mysqli_stmt_bind_param($stmt, "sdi", $name, $price, $id);
        } 
        // Nếu có ảnh mới, cập nhật cả ảnh
        else {
            $sql = "UPDATE loaiphong SET name = ?, price = ?, image = ? WHERE id = ?";
            $stmt = mysqli_prepare($this->conn, $sql);
            mysqli_stmt_bind_param($stmt, "sdsi", $name, $price, $image_path, $id);
        }
        $execute = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $execute;
    }

    // Hàm lấy tất cả các đơn đặt phòng cho admin
    public function get_all_bookings() {
        $sql = "SELECT 
                    dp.id,
                    kh.tenDayDu,
                    p.tenPhong,
                    dp.ngayNhanPhong,
                    dp.ngayTraPhong,
                    dp.tongTien,
                    dp.ngayDat
                FROM datphong AS dp
                JOIN khachhang AS kh ON dp.idKhach = kh.id
                JOIN phong AS p ON dp.idPhong = p.id
                ORDER BY dp.ngayDat DESC";
        
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
}
?>