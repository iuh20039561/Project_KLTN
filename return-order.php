<?php
include('function/userfunctions.php');
include('includes/header.php');
include('authenticate.php');

// Kiểm tra nếu có yêu cầu trả hàng
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tracking_no = $_POST['tracking_no'];
    $return_reason = mysqli_real_escape_string($con, $_POST['return_reason']);

    // Kiểm tra trạng thái của đơn hàng
    $orderData = checkTrackingNoValid($tracking_no);
    if (mysqli_num_rows($orderData) < 1) {
        echo "<h4>Mã đơn hàng không tồn tại!</h4>";
        die();
    }

    $data = mysqli_fetch_array($orderData);
    $order_id = $data['id'];

    // Kiểm tra trạng thái đơn hàng
    if ($data['status'] != 4) {
        echo "<h4>Đơn hàng này không thể trả, chỉ chấp nhận trả với đơn hàng đã nhận.</h4>";
        die();
    }

    // Lấy user_id từ session
    $user_id = $_SESSION['auth_user']['user_id']; // Giả sử bạn lưu user_id trong session

    // Lấy thời gian hiện tại
    $timestamp = date('Y-m-d H:i:s');

    // Lưu hoạt động vào bảng operation khi trả hàng
    $insert_operation_query = "INSERT INTO operation (order_id, user_id, timestamp, status_id)  
                           VALUES ('$order_id', '$user_id', '$timestamp', 8)";  // Trạng thái trả hàng sẽ là 7, bạn có thể thay đổi nếu cần

    // Thực thi câu truy vấn
    if (mysqli_query($con, $insert_operation_query)) {
        // Tiến hành lưu yêu cầu trả hàng vào bảng returns và cập nhật trạng thái đơn hàng
        $query = "INSERT INTO returns (order_id, tracking_no, reason, status) 
              VALUES ('$order_id', '$tracking_no', '$return_reason', 'pending')";

        if (mysqli_query($con, $query)) {
            // Cập nhật trạng thái đơn hàng trong bảng orders thành 8 (đang chờ trả hàng)
            $updateOrderQuery = "UPDATE orders SET status = 8 WHERE id = '$order_id'";
            if (mysqli_query($con, $updateOrderQuery)) {
                $_SESSION['message'] = "Gửi yêu cầu trả hàng thành công. Chúng tôi sẽ xem xét và phản hồi bạn sớm nhất";
                header('Location: my-orders.php');
            } else {
                echo "<h4>Đã xảy ra lỗi khi cập nhật trạng thái đơn hàng. Vui lòng thử lại sau!</h4>";
            }
        } else {
            echo "<h4>Đã xảy ra lỗi khi xử lý yêu cầu. Vui lòng thử lại sau!</h4>";
        }
    } else {
        echo "<h4>Đã xảy ra lỗi khi lưu hoạt động. Vui lòng thử lại sau!</h4>";
    }

}
?>