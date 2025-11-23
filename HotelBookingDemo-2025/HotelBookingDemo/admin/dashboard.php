<?php
include 'admin_header.php';
?>
<script>document.title = 'Dashboard';</script>

<h1>Chào mừng, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>!</h1>
<p>Đây là trang quản trị trung tâm. Hãy chọn một mục từ menu bên trái để bắt đầu.</p>

<?php
include 'admin_footer.php';
?>