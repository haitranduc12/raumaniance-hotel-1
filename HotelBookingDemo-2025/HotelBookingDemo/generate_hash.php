<?php
// Tệp này dùng để tạo chuỗi hash cho mật khẩu
// Sau khi dùng xong, bạn nên xóa tệp này đi để đảm bảo an toàn.

$password_to_hash = '1'; // Đặt mật khẩu bạn muốn ở đây

$hash = password_hash($password_to_hash, PASSWORD_DEFAULT);

echo "Mật khẩu: " . htmlspecialchars($password_to_hash) . "<br>";
echo "Chuỗi mã hóa (hash) tương ứng là:<br>";
echo "<textarea rows='3' cols='70' readonly>" . htmlspecialchars($hash) . "</textarea>";
?>