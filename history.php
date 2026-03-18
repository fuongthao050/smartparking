<?php
// history.php
include 'includes/header.php';
if (!isLoggedIn()) redirect('login.php');

$user_id = $_SESSION['user_id'];
$sql = "SELECT b.*, p.name FROM bookings b JOIN parking_lots p ON b.parking_lot_id = p.id WHERE b.user_id = $user_id ORDER BY b.created_at DESC";
$result = $conn->query($sql);
?>

<div class="container" style="padding: 20px; max-width: 800px; margin: 0 auto;">
    <h2 style="color: #264653;">Lịch sử đặt chỗ</h2>
    
    <?php if ($result->num_rows > 0): ?>
        <table style="width:100%; background:white; border-collapse: collapse; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <tr style="background:#4A9D8F; color:white;">
                <th style="padding:10px;">Mã</th>
                <th>Bãi xe</th>
                <th>Biển số</th>
                <th>Ngày đặt</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Chi tiết</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr style="border-bottom: 1px solid #eee; text-align:center;">
                <td style="padding:10px;">#<?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['license_plate']; ?></td>
                <td><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></td>
                <td><?php echo number_format($row['total_amount']); ?> đ</td>
                <td>
                    <?php if($row['status'] == 'paid'): ?>
                        <span style="color:green; font-weight:bold;">Đã TT</span>
                    <?php else: ?>
                        <span style="color:red;">Chờ TT</span>
                    <?php endif; ?>
                </td>
                <td><a href="ticket.php?id=<?php echo $row['id']; ?>" style="color:#264653"><i class="fas fa-eye"></i></a></td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Bạn chưa có đơn đặt chỗ nào.</p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>