<?php
session_start(); // Bắt đầu phiên làm việc

// Lấy tổng số tiền từ phiên làm việc
$totalAmount = $_SESSION['total_price'];

// Các tham số VNPay
$vnp_TmnCode = "XBKFKL80"; // Mã Tên cửa hàng (get từ VNPay)
$vnp_HashSecret = "0391OUYQAXR3NM4LLK837SY8Y93GW1VY"; //Secret key // Mật khẩu bí mật (get từ VNPay)
$vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html"; // Sử dụng URL sandbox
$vnp_Returnurl = "http://localhost/dashboard/bangiaydep_demo2/vnpay_return.php"; // URL trả về sau khi thanh toán
$vnp_apiUrl = "http://sandbox.vnpayment.vn/merchant_webapi/merchant.html";
$apiUrl = "https://sandbox.vnpayment.vn/merchant_webapi/api/transaction";
$startTime = date("YmdHis");
$expire = date('YmdHis', strtotime('+15 minutes')); // Đảm bảo sử dụng đúng định dạng YmdHis



$vnp_TxnRef = rand(1,10000);// ID đơn hàng, duy nhất cho mỗi giao dịch
$vnp_Amount = $totalAmount; // Tổng số tiền VND
$vnp_Locale = "vn"; // Ngôn ngữ
$vnp_IpAddr = $_SERVER['REMOTE_ADDR']; // IP client

$inputData = array(
    "vnp_Version" => "2.1.0",
    "vnp_TmnCode" => $vnp_TmnCode,
    "vnp_Amount" => $vnp_Amount * 100,
    "vnp_Command" => "pay",
    "vnp_CreateDate" => date('YmdHis'),
    "vnp_CurrCode" => "VND",
    "vnp_IpAddr" => $vnp_IpAddr,
    "vnp_Locale" => $vnp_Locale,
    "vnp_OrderInfo" => "Thanh toan GD:" . $vnp_TxnRef, // Correct concatenation
    "vnp_OrderType" => "other",
    "vnp_ReturnUrl" => $vnp_Returnurl,
    "vnp_TxnRef" => $vnp_TxnRef,

);

ksort($inputData);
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

header('Location: ' . $vnp_Url);
echo $vnp_Url;
exit();

?>