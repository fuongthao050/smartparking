<?php
// profile.php
include 'includes/header.php';
if (!isLoggedIn()) redirect('login.php');

$user_id = $_SESSION['user_id'];
$msg = "";

// Xử lý cập nhật
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $phone = cleanInput($_POST['phone']);
    $password = $_POST['password'];
    
    $sql = "UPDATE users SET phone = '$phone'";
    
    if (!empty($password)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql .= ", password = '$hash'";
    }
    
    $sql .= " WHERE id = $user_id";
    
    if ($conn->query($sql)) {
        $msg = "<p style='color:green'>Cập nhật thành công!</p>";
    } else {
        $msg = "<p style='color:red'>Lỗi cập nhật!</p>";
    }
}

// Lấy thông tin hiện tại
$user = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();
?>

<div style="display:flex; justify-content:center; padding:30px;">
    <div style="background:white; width:400px; padding:30px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1);">
        <h2 style="color:#264653">Hồ sơ cá nhân</h2>
        <?php echo $msg; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Tên đăng nhập:</label>
                <input type="text" value="<?php echo $user['username']; ?>" class="form-control" disabled style="background:#eee;">
            </div>
            <div class="form-group" style="margin-top:10px;">
                <label>Email:</label>
                <input type="text" value="<?php echo $user['email']; ?>" class="form-control" disabled style="background:#eee;">
            </div>
            <div class="form-group" style="margin-top:10px;">
                <label>Số điện thoại:</label>
                <input type="text" name="phone" value="<?php echo $user['phone']; ?>" class="form-control" required>
            </div>
            <div class="form-group" style="margin-top:10px;">
                <label>Đổi mật khẩu (Để trống nếu không đổi):</label>
                <input type="password" name="password" class="form-control" placeholder="Mật khẩu mới">
            </div>
            
            <button type="submit" class="btn-primary" style="width:100%; margin-top:20px;">Lưu thay đổi</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>