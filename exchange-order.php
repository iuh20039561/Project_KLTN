<?php
include('function/userfunctions.php');
include('includes/header.php');
include('authenticate.php');

// Kiểm tra nếu có yêu cầu đổi hàng
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tracking_no = $_POST['tracking_no'];
    $exchange_reason = mysqli_real_escape_string($con, $_POST['exchange_reason']);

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
        echo "<h4>Đơn hàng này không thể đổi, chỉ chấp nhận đổi với đơn hàng đã nhận.</h4>";
        die();
    }

    // Lưu thông tin yêu cầu đổi hàng vào bảng exchanges
    $user_id = $_SESSION['user_id']; // Giả sử bạn lưu user_id trong session

    // Lấy thời gian hiện tại
    $timestamp = date('Y-m-d H:i:s');

    // Lưu hoạt động vào bảng operation khi đổi hàng
    $insert_operation_query = "INSERT INTO operation (order_id, user_id, timestamp, status_id)  
                           VALUES ('$order_id', '$user_id', '$timestamp', 7)";  // Trạng thái đổi hàng sẽ là 7, bạn có thể thay đổi nếu cần

    // Thực thi câu truy vấn
    if (mysqli_query($con, $insert_operation_query)) {
        // Tiến hành lưu yêu cầu đổi hàng vào bảng exchanges (hoặc bảng tương tự bạn sử dụng)
        $query = "INSERT INTO exchanges (order_id, tracking_no, reason, status) 
              VALUES ('$order_id', '$tracking_no', '$return_reason', 'pending')";

        if (mysqli_query($con, $query)) {
            // Cập nhật trạng thái đơn hàng trong bảng orders thành 7 (đang chờ đổi hàng)
            $updateOrderQuery = "UPDATE orders SET status = 7 WHERE id = '$order_id'";
            if (mysqli_query($con, $updateOrderQuery)) {
                $_SESSION['message'] = "Gửi yêu cầu đổi hàng thành công. Chúng tôi sẽ xem xét và phản hồi bạn sớm nhất";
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