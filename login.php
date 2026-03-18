<?php
// login.php
include 'includes/config.php';
include 'includes/functions.php'; // <--- BẠN THIẾU DÒNG NÀY

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Hàm cleanInput() nằm trong functions.php, giờ đã có thể gọi được
    $email = cleanInput($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            // Chuyển hướng dựa trên vai trò
            if ($user['role'] == 'admin') {
                header("Location: admin/index.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            $error = "Mật khẩu không đúng!";
        }
    } else {
        $error = "Email không tồn tại!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>body{display:flex;justify-content:center;align-items:center;height:100vh;}</style>
</head>
<body>
    <div style="background:white; padding:40px; border-radius:10px; box-shadow:0 0 20px rgba(0,0,0,0.1); width:350px;">
        <h2 style="text-align:center; color:#4A9D8F; margin-bottom: 20px;">Đăng nhập</h2>
        <?php if($error) echo "<p style='color:red;text-align:center'>$error</p>"; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" class="form-control" style="margin-bottom:15px;" required>
            <input type="password" name="password" placeholder="Mật khẩu" class="form-control" style="margin-bottom:20px;" required>
            <button type="submit" class="btn-primary" style="width:100%;">Đăng nhập</button>
        </form>
        <p style="text-align:center; margin-top:15px;">Chưa có tài khoản? <a href="register.php" style="color:#4A9D8F">Đăng ký</a></p>
        <p style="text-align:center;"><a href="index.php" style="color:#666; font-size:13px;">← Quay lại trang chủ</a></p>
    </div>
</body>
</html>