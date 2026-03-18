<?php
// smart-parking/vnpay_return.php
include 'includes/header.php';

$vnp_HashSecret = "D2OKA9AV94F8HXS6IJM0U10RMH0RKJ0B"; // KHỚP VỚI FILE CREATE

// Lấy dữ liệu VNPAY trả về
$inputData = array();
foreach ($_GET as $key => $value) {
    if (substr($key, 0, 4) == "vnp_") {
        $inputData[$key] = $value;
    }
}

$vnp_SecureHash = $inputData['vnp_SecureHash'];
unset($inputData['vnp_SecureHash']);

ksort($inputData);

// === TẠO LẠI CHỮ KÝ ĐỂ KIỂM TRA ===
$i = 0;
$hashData = "";
foreach ($inputData as $key => $value) {
    if ($i == 1) {
        $hashData = $hashData . '&' . urlencode($key) . "=" . urlencode($value);
    } else {
        $hashData = $hashData . urlencode($key) . "=" . urlencode($value);
        $i = 1;
    }
}

$secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);

echo "<div style='padding: 50px; text-align: center; max-width:600px; margin:0 auto;'>";

if ($secureHash === $vnp_SecureHash) {
    if ($_GET['vnp_ResponseCode'] == '00') {
        // --- THANH TOÁN THÀNH CÔNG ---
        $booking_id = $_GET['vnp_TxnRef'];
        $amount = $_GET['vnp_Amount'] / 100;
        $trans_no = $_GET['vnp_TransactionNo'];

        $qr_content = "TICKET-$booking_id-PAID";
        $qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($qr_content);

        // Cập nhật DB
        $stmt = $conn->prepare("UPDATE bookings SET status='paid', transaction_code=?, qr_code_url=? WHERE id=?");
        $stmt->bind_param("ssi", $trans_no, $qr_url, $booking_id);
        $stmt->execute();

        echo "<h1 style='color:green; font-size:60px;'><i class='fas fa-check-circle'></i></h1>";
        echo "<h2 style='color:green;'>Thanh toán thành công!</h2>";
        echo "<p>Đơn hàng #$booking_id đã hoàn tất.</p>";
        echo "<p>Số tiền: <b>" . number_format($amount) . " VND</b></p>";
        echo "<a href='ticket.php?id=$booking_id' class='btn-primary' style='padding:10px 20px; text-decoration:none; display:inline-block; margin-top:20px;'>Xem Vé Điện Tử</a>";

    } else {
        // Thất bại
        echo "<h1 style='color:red; font-size:60px;'><i class='fas fa-times-circle'></i></h1>";
        echo "<h2 style='color:red;'>Giao dịch thất bại</h2>";
        echo "<p>Mã lỗi: " . htmlspecialchars($_GET['vnp_ResponseCode']) . "</p>";
        echo "<a href='index.php' style='color:#4A9D8F; text-decoration:none;'>Về trang chủ</a>";
    }
} else {
    // Sai chữ ký
    echo "<h1 style='color:red; font-size:60px;'><i class='fas fa-exclamation-triangle'></i></h1>";
    echo "<h2 style='color:red;'>Lỗi xác thực (Sai chữ ký)!</h2>";
    echo "<p>Dữ liệu trả về không khớp với hệ thống.</p>";
    echo "<a href='index.php' style='color:#4A9D8F; text-decoration:none;'>Về trang chủ</a>";
}

echo "</div>";
include 'includes/footer.php';
?>