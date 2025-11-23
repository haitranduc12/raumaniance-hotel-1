<?php
include_once __DIR__ . '/../config.php';
include_once __DIR__ . '/../model/connect.php';
include_once __DIR__ . '/../model/model_ks.php';

// Khởi tạo đối tượng model với kết nối CSDL
$data_handler = new data_contact($conn);

// Xử lý yêu cầu đăng ký
if (isset($_POST['register_submit'])) {
    $fullname = $_POST['txtname'];
    $email = $_POST['txtemail'];
    $phone = $_POST['txtsdt'];
    $password = $_POST['txtpassword'];

    if (empty($fullname) || empty($email) || empty($phone) || empty($password)) {
        echo "<script>alert('Vui lòng điền đầy đủ thông tin.'); window.history.back();</script>";
        exit;
    }

    // Băm mật khẩu để bảo mật
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $insert = $data_handler->insert_user($fullname, $email, $phone, $hashed_password);
    if ($insert) {
        // Chuyển hướng về trang đăng nhập sau khi đăng ký thành công
        header('Location: ' . BASE_URL . 'view/log/login.php?status=reg_success');
        exit;
    } else {
        echo "<script>alert('Lỗi: Email đã tồn tại hoặc có lỗi xảy ra.'); window.history.back();</script>";
    }
}

// Xử lý yêu cầu đăng nhập
if (isset($_POST['login_submit'])) {
    $email = $_POST['txtemail'];
    $password = $_POST['txtpassword'];

    $user = $data_handler->get_user_by_email($email);

    if ($user && password_verify($password, $user['matKhauHash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['tenDayDu'];
        // Chuyển hướng đến trang chủ sau khi đăng nhập thành công
        header('Location: ' . BASE_URL . 'view/index.php'); 
        exit;
    } else {
        // Chuyển hướng về trang đăng nhập với thông báo lỗi
        header('Location: ' . BASE_URL . 'view/log/login.php?error=invalid_credentials');
        exit;
    }
}

// Xử lý yêu cầu đăng nhập của Admin
if (isset($_POST['admin_login_submit'])) {
    $username = $_POST['txtusername'];
    $password = $_POST['txtpassword'];

    $admin = $data_handler->get_admin_by_username($username);

    if (!$admin) {
        // Nếu không tìm thấy admin, báo lỗi chung
        header('Location: ' . BASE_URL . 'admin/login.php?error=invalid_credentials');
        exit;
    }

    if (password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['full_name'];
        header('Location: ' . BASE_URL . 'admin/dashboard.php'); 
        exit;
    } else {
        // Nếu sai mật khẩu
        header('Location: ' . BASE_URL . 'admin/login.php?error=wrong_password');
        exit;
    }
}

// Xử lý yêu cầu đăng xuất
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_unset();    // Xóa tất cả các biến session
    session_destroy();  // Hủy session
    // Chuyển hướng về trang chủ
    header('Location: ' . BASE_URL . 'view/index.php');
    exit;
}

// === XỬ LÝ CÁC YÊU CẦU TỪ ADMIN PANEL ===

// Xử lý thêm loại phòng mới
if (isset($_POST['add_room_type'])) {
    $name = $_POST['name'];
    $room_key = $_POST['room_key'];
    $price = $_POST['price'];

    // Xử lý upload ảnh
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../view/image/"; // Thư mục lưu ảnh
        $image_name = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        
        // Di chuyển file ảnh vào thư mục
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Lưu đường dẫn tương đối vào CSDL
            $image_path = "view/image/" . $image_name;
        } else {
            // Xử lý lỗi upload
            echo "<script>alert('Lỗi khi upload ảnh.'); window.history.back();</script>";
            exit;
        }
    }

    if ($data_handler->add_room_type($room_key, $name, $price, $image_path)) {
        header('Location: ' . BASE_URL . 'admin/manage_rooms.php?status=add_success');
    } else {
        echo "<script>alert('Lỗi: Không thể thêm loại phòng. Mã loại phòng có thể đã tồn tại.'); window.history.back();</script>";
    }
    exit;
}

// Xử lý xóa loại phòng
if (isset($_GET['action']) && $_GET['action'] == 'delete_room_type' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if ($data_handler->delete_room_type($id)) {
        header('Location: ' . BASE_URL . 'admin/manage_rooms.php?status=delete_success');
    } else {
        echo "<script>alert('Lỗi: Không thể xóa loại phòng. Có thể đang có phòng hoặc đơn đặt phòng sử dụng loại này.'); window.history.back();</script>";
    }
    exit;
}

// Xử lý cập nhật loại phòng
if (isset($_POST['update_room_type'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    
    // Xử lý upload ảnh mới (nếu có)
    $new_image_path = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0 && !empty($_FILES['image']['name'])) {
        $target_dir = "../view/image/";
        $image_name = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $new_image_path = "view/image/" . $image_name;
        } else {
            echo "<script>alert('Lỗi khi upload ảnh mới.'); window.history.back();</script>";
            exit;
        }
    }

    // Gọi hàm update trong model
    if ($data_handler->update_room_type($id, $name, $price, $new_image_path)) {
        header('Location: ' . BASE_URL . 'admin/manage_rooms.php?status=update_success');
    } else {
        echo "<script>alert('Lỗi: Không thể cập nhật loại phòng.'); window.history.back();</script>";
    }
    exit;
}

// Xử lý yêu cầu đặt phòng
if (isset($_POST['txtsubmit'])) {
    // 1. Kiểm tra xem người dùng đã đăng nhập chưa
    if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('Vui lòng đăng nhập để đặt phòng.'); window.location.href='" . BASE_URL . "view/log/login.php';</script>";
        exit;
    }

    // Lấy dữ liệu từ form
    $room_type = $_POST['room_type'];
    $checkin = $_POST['txtcheckin'];
    $checkout = $_POST['txtcheckout'];
    $idKhach = $_SESSION['user_id'];

    // Kiểm tra dữ liệu đầu vào
    if (empty($room_type) || empty($checkin) || empty($checkout)) {
        echo "<script>alert('Vui lòng điền đầy đủ thông tin.'); window.history.back();</script>";
        exit;
    }

    $checkin_date = new DateTime($checkin);
    $checkout_date = new DateTime($checkout);

    if ($checkout_date <= $checkin_date) {
        echo "<script>alert('Lỗi: Ngày trả phòng phải sau ngày nhận phòng.'); window.history.back();</script>";
        exit;
    }

    // 2. Tìm một phòng trống phù hợp
    $available_room = $data_handler->find_available_room($room_type, $checkin, $checkout);

    if (!$available_room) {
        echo "<script>alert('Xin lỗi, đã hết phòng loại bạn chọn trong khoảng thời gian này. Vui lòng chọn ngày hoặc loại phòng khác.'); window.history.back();</script>";
        exit;
    }

    // 3. Tính toán tổng tiền dựa trên giá từ database
    $idPhong = $available_room['id'];
    $room_price = $available_room['gia'];
    $interval = $checkin_date->diff($checkout_date);
    $num_nights = $interval->days;
    $total_price = $num_nights * $room_price;

    // 4. Tạo đơn đặt phòng
    $booking_id = $data_handler->create_booking($idKhach, $idPhong, $checkin, $checkout, $total_price);
    if ($booking_id) {
        // Đặt phòng thành công, chuyển hướng đến trang hóa đơn với ID của đơn đặt phòng
        header('Location: ' . BASE_URL . 'view/hóa đơn/hoadon.php?booking_id=' . $booking_id);
        exit;
    } else {
        echo "<script>alert('Lỗi: Không thể xử lý yêu cầu đặt phòng.'); window.history.back();</script>";
    }
}
?>