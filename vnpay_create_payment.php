<?php
// smart-parking/vnpay_create_payment.php
session_start();
include 'includes/config.php';

// 1. Cấu hình VNPAY (Thay bằng thông tin của bạn nếu cần)
$vnp_TmnCode = "KRD9TXW6"; 
$vnp_HashSecret = "D2OKA9AV94F8HXS6IJM0U10RMH0RKJ0B";
$vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";
$vnp_Returnurl = BASE_URL . "vnpay_return.php";

// 2. Lấy dữ liệu đơn hàng
if (!isset($_POST['booking_id'])) {
    die("Vui lòng chọn đơn hàng để thanh toán.");
}
$booking_id = $_POST['booking_id'];

$stmt = $conn->prepare("SELECT total_amount FROM bookings WHERE id = ? AND status = 'pending'");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

if (!$booking) {
    die("Đơn hàng không tồn tại hoặc đã thanh toán.");
}

// 3. Chuẩn bị dữ liệu thanh toán
$vnp_TxnRef = $booking_id; 
$vnp_OrderInfo = "Thanh toan don hang #" . $booking_id;
$vnp_OrderType = "billpayment";
$vnp_Amount = (int)$booking['total_amount'] * 100;
$vnp_Locale = "vn";
$vnp_IpAddr = "127.0.0.1";
$vnp_CreateDate = date('YmdHis');
$vnp_ExpireDate = date('YmdHis', strtotime('+15 minutes', strtotime($vnp_CreateDate)));

$inputData = array(
    "vnp_Version" => "2.1.0",
    "vnp_TmnCode" => $vnp_TmnCode,
    "vnp_Amount" => $vnp_Amount,
    "vnp_Command" => "pay",
    "vnp_CreateDate" => $vnp_CreateDate,
    "vnp_CurrCode" => "VND",
    "vnp_IpAddr" => $vnp_IpAddr,
    "vnp_Locale" => $vnp_Locale,
    "vnp_OrderInfo" => $vnp_OrderInfo,
    "vnp_OrderType" => $vnp_OrderType,
    "vnp_ReturnUrl" => $vnp_Returnurl,
    "vnp_TxnRef" => $vnp_TxnRef,
    "vnp_ExpireDate" => $vnp_ExpireDate
);

// 4. Sắp xếp mảng theo thứ tự a-z (Bắt buộc)
ksort($inputData);

// 5. Tạo chuỗi query và mã hóa (Đã sửa lỗi logic)
$query = "";
$i = 0;
$hashdata = "";
foreach ($inputData as $key => $value) {
    if ($i == 1) {
        $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
    } else {
        $hashdata .= urlencode($key) . "=" . urlencode($value);
        $i = 1;
    }
    $query .= urlencode($key) . "=" . urlencode($value) . '&';
}

$vnp_Url = $vnp_Url . "?" . $query;
if (isset($vnp_HashSecret)) {
    $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
    $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
}

// 6. Chuyển hướng
header('Location: ' . $vnp_Url);


die();
?>