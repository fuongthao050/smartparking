<?php
// smart-parking/payment.php
session_start();
include 'includes/config.php';
include 'includes/functions.php';

if (!isLoggedIn()) redirect('login.php');

$booking_id = $_GET['id'] ?? 0;

// Lấy thông tin đơn hàng
$stmt = $conn->prepare("SELECT b.*, p.name as parking_name, p.address 
                        FROM bookings b 
                        JOIN parking_lots p ON b.parking_lot_id = p.id 
                        WHERE b.id = ? AND b.user_id = ?");
$stmt->bind_param("ii", $booking_id, $_SESSION['user_id']);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

if (!$booking) {
    die("<h3 style='text-align:center; margin-top:50px;'>Không tìm thấy đơn hàng!</h3><a href='index.php'>Về trang chủ</a>");
}

// Nếu đã thanh toán rồi -> Chuyển sang vé
if ($booking['status'] == 'paid') {
    header("Location: ticket.php?id=$booking_id");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh toán đơn hàng #<?php echo $booking['id']; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f4f9f8; font-family: 'Segoe UI', sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .pay-card { background: white; width: 100%; max-width: 450px; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .pay-header { text-align: center; border-bottom: 1px dashed #ddd; padding-bottom: 20px; margin-bottom: 20px; }
        .pay-header h2 { margin: 0; color: #4A9D8F; }
        .info-group { margin-bottom: 15px; display: flex; justify-content: space-between; font-size: 15px; }
        .info-label { color: #666; }
        .info-val { font-weight: 600; color: #333; }
        .total-amount { background: #e0f2f1; padding: 15px; border-radius: 10px; display: flex; justify-content: space-between; align-items: center; margin-top: 20px; }
        .total-amount span { font-size: 18px; font-weight: bold; color: #264653; }
        .total-amount strong { font-size: 22px; color: #E76F51; }
        .btn-vnpay { background-color: #005ba0; color: white; border: none; padding: 15px; width: 100%; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 20px; transition: 0.3s; display: flex; align-items: center; justify-content: center; gap: 10px; text-decoration: none; }
        .btn-vnpay:hover { background-color: #004a80; }
        .btn-back { text-align: center; margin-top: 15px; display: block; color: #666; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

<div class="pay-card">
    <div class="pay-header">
        <h2><i class="fas fa-receipt"></i> Thông tin thanh toán</h2>
        <p>Mã đơn: #<?php echo $booking['id']; ?></p>
    </div>

    <div class="info-group">
        <span class="info-label">Bãi đỗ xe:</span>
        <span class="info-val"><?php echo htmlspecialchars($booking['parking_name']); ?></span>
    </div>
    <div class="info-group">
        <span class="info-label">Biển số:</span>
        <span class="info-val"><?php echo htmlspecialchars($booking['license_plate']); ?></span>
    </div>
    <div class="info-group">
        <span class="info-label">Bắt đầu:</span>
        <span class="info-val"><?php echo date('H:i d/m/Y', strtotime($booking['start_time'])); ?></span>
    </div>
    <div class="info-group">
        <span class="info-label">Kết thúc:</span>
        <span class="info-val"><?php echo date('H:i d/m/Y', strtotime($booking['end_time'])); ?></span>
    </div>

    <div class="total-amount">
        <span>Tổng cộng:</span>
        <strong><?php echo number_format($booking['total_amount']); ?> đ</strong>
    </div>

    <form action="vnpay_create_payment.php" method="POST">
        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
        <button type="submit" name="redirect" class="btn-vnpay">
            <i class="fas fa-wallet"></i> Thanh toán qua VNPAY
        </button>
    </form>

    <a href="index.php" class="btn-back"><i class="fas fa-arrow-left"></i> Quay lại trang chủ</a>
</div>

</body>
</html>