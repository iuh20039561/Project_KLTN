<?php
// Thông tin từ MoMo
$partnerCode = "YOUR_PARTNER_CODE";
$accessKey = "YOUR_ACCESS_KEY";
$secretKey = "YOUR_SECRET_KEY";
$requestId = time() . "";
$orderId = time() . "";
$orderInfo = "Thanh toán đơn hàng qua MoMo";
$amount = $_POST['total_price']; // Lấy tổng tiền từ form
$returnUrl = "http://yourwebsite.com/return.php"; // URL để quay lại sau thanh toán
$notifyUrl = "http://yourwebsite.com/notify.php"; // URL để nhận thông báo từ MoMo

// Thông tin thêm
$extraData = "";

// Tạo signature
$rawHash = "partnerCode=$partnerCode&accessKey=$accessKey&requestId=$requestId&amount=$amount&orderId=$orderId&orderInfo=$orderInfo&returnUrl=$returnUrl&notifyUrl=$notifyUrl&extraData=$extraData";
$signature = hash_hmac("sha256", $rawHash, $secretKey);

// Chuẩn bị dữ liệu gửi đi
$data = array(
    'partnerCode' => $partnerCode,
    'accessKey' => $accessKey,
    'requestId' => $requestId,
    'amount' => $amount,
    'orderId' => $orderId,
    'orderInfo' => $orderInfo,
    'returnUrl' => $returnUrl,
    'notifyUrl' => $notifyUrl,
    'extraData' => $extraData,
    'requestType' => 'captureWallet',
    'signature' => $signature
);

// Gửi yêu cầu HTTP POST đến MoMo
$endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";
$ch = curl_init($endpoint);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$result = curl_exec($ch);
curl_close($ch);

// Xử lý kết quả
$response = json_decode($result, true);
if (!empty($response['payUrl'])) {
    header('Location: ' . $response['payUrl']); // Redirect đến URL thanh toán của MoMo
} else {
    echo "Thanh toán thất bại! Vui lòng thử lại.";
}
?>
