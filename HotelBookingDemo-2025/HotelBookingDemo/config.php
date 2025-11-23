<?php
// Bắt đầu session chỉ một lần ở đây
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Định nghĩa BASE_URL để quản lý đường dẫn một cách linh hoạt
if (!defined('BASE_URL')) {
    define('BASE_URL', '/HotelBookingDemo-2025/HotelBookingDemo/');
}
?>