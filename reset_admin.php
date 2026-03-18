<?php
// smart-parking/reset_admin.php
include 'includes/config.php';

// Mật khẩu mới bạn muốn đặt
$new_password = "123456"; 

// Mã hóa mật khẩu
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Cập nhật vào CSDL cho tài khoản admin
$sql = "UPDATE users SET password = '$hashed_password' WHERE email = 'admin@smartparking.com'";

if ($conn->query($sql) === TRUE) {
    echo "✅ Đã reset mật khẩu thành công!<br>";
    echo "Tài khoản: <b>admin@smartparking.com</b><br>";
    echo "Mật khẩu mới: <b>$new_password</b><br>";
    echo "<a href='login.php'>Bấm vào đây để đăng nhập</a>";
} else {
    echo "❌ Lỗi: " . $conn->error;
}
?>