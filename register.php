<?php
// register.php
include 'includes/config.php';
include 'includes/functions.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = cleanInput($_POST['username']);
    $email = cleanInput($_POST['email']);
    $phone = cleanInput($_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Kiểm tra email trùng
    $check = $conn->query("SELECT id FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        $message = "<span style='color:red'>Email đã được sử dụng!</span>";
    } else {
        $sql = "INSERT INTO users (username, email, password, phone, role) VALUES ('$username', '$email', '$password', '$phone', 'user')";
        if ($conn->query($sql)) {
            $message = "<span style='color:green'>Đăng ký thành công! <a href='login.php'>Đăng nhập ngay</a></span>";
        } else {
            $message = "<span style='color:red'>Lỗi: " . $conn->error . "</span>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <title>Đăng ký</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>body{display:flex;justify-content:center;align-items:center;height:100vh;}</style>
</head>
<body>
    <div style="background:white; padding:40px; border-radius:10px; box-shadow:0 0 20px rgba(0,0,0,0.1); width:350px;">
        <h2 style="text-align:center; color:#4A9D8F; margin-bottom: 20px;">Đăng ký</h2>
        <?php if($message) echo "<p style='text-align:center'>$message</p>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Họ tên" class="form-control" style="margin-bottom:15px;" required>
            <input type="email" name="email" placeholder="Email" class="form-control" style="margin-bottom:15px;" required>
            <input type="text" name="phone" placeholder="Số điện thoại" class="form-control" style="margin-bottom:15px;" required>
            <input type="password" name="password" placeholder="Mật khẩu" class="form-control" style="margin-bottom:20px;" required>
            <button type="submit" class="btn-primary" style="width:100%;">Đăng ký</button>
        </form>
        <p style="text-align:center; margin-top:15px;">Đã có tài khoản? <a href="login.php" style="color:#4A9D8F">Đăng nhập</a></p>
    </div>
</body>
</html>