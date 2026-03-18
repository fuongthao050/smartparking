<?php
// ticket.php
include 'includes/header.php';

if (!isLoggedIn()) redirect('login.php');

$id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];

// Lấy thông tin vé (Join với bảng parking_lots để lấy tên bãi)
$sql = "SELECT b.*, p.name as parking_name, p.address 
        FROM bookings b 
        JOIN parking_lots p ON b.parking_lot_id = p.id 
        WHERE b.id = ? AND b.user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$ticket = $stmt->get_result()->fetch_assoc();

if (!$ticket) die("<p class='text-center mt-5'>Không tìm thấy vé!</p>");
?>

<div style="display:flex; justify-content:center; padding:30px;">
    <div style="background:white; width:400px; padding:20px; border-radius:15px; box-shadow:0 5px 15px rgba(0,0,0,0.1); border-top: 5px solid #4A9D8F;">
        <h2 style="text-align:center; color:#264653; margin-top:0;">VÉ ĐIỆN TỬ</h2>
        <div style="text-align:center; margin:20px 0;">
            <?php if($ticket['status'] == 'paid'): ?>
                <img src="<?php echo $ticket['qr_code_url']; ?>" alt="QR Code" style="width:180px; border:2px solid #eee; padding:5px;">
                <p style="color:green; font-weight:bold; margin-top:5px;">✅ ĐÃ THANH TOÁN</p>
            <?php else: ?>
                <p style="color:red; font-weight:bold;">❌ CHƯA THANH TOÁN</p>
                <a href="vnpay_create.php?id=<?php echo $ticket['id']; ?>" class="btn-primary">Thanh toán ngay</a>
            <?php endif; ?>
        </div>
        
        <table style="width:100%; font-size:14px; line-height: 1.6;">
            <tr><td><strong>Mã vé:</strong></td><td style="text-align:right">#<?php echo $ticket['id']; ?></td></tr>
            <tr><td><strong>Bãi xe:</strong></td><td style="text-align:right"><?php echo $ticket['parking_name']; ?></td></tr>
            <tr><td><strong>Biển số:</strong></td><td style="text-align:right"><?php echo $ticket['license_plate']; ?></td></tr>
            <tr><td><strong>Giờ gửi:</strong></td><td style="text-align:right"><?php echo date('H:i d/m/Y', strtotime($ticket['start_time'])); ?></td></tr>
            <tr><td><strong>Giờ lấy:</strong></td><td style="text-align:right"><?php echo date('H:i d/m/Y', strtotime($ticket['end_time'])); ?></td></tr>
            <tr style="border-top:1px dashed #ccc;">
                <td style="padding-top:10px;"><strong>Tổng tiền:</strong></td>
                <td style="text-align:right; padding-top:10px; color:#4A9D8F; font-weight:bold; font-size:18px;">
                    <?php echo number_format($ticket['total_amount']); ?> đ
                </td>
            </tr>
        </table>
        
        <div style="text-align:center; margin-top:20px;">
            <button onclick="window.print()" class="btn-primary" style="background:#666;">In vé</button>
            <a href="history.php" class="btn-primary">Lịch sử</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>