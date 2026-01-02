<?php
include('function/userfunctions.php');

if (isset($_POST['tracking_no'])) {
    $tracking_no = $_POST['tracking_no'];
    $cancel_reason = mysqli_real_escape_string($con, $_POST['cancel_reason']);  // Lấy lý do hủy

    // Lấy thông tin đơn hàng
    $order_query = "SELECT * FROM orders WHERE tracking_no = '$tracking_no'";
    $order_query_run = mysqli_query($con, $order_query);
    
    if (mysqli_num_rows($order_query_run) > 0) {
        $order_data = mysqli_fetch_array($order_query_run);
        $order_id = $order_data['id']; // Giả sử 'id' là trường id trong bảng orders
        $user_id = $_SESSION['auth_user']['user_id'];

        // Thêm yêu cầu hủy vào bảng cancel_request
        $timestamp = date('Y-m-d H:i:s');
        $insert_cancel_request_query = "INSERT INTO cancel_request (order_id, user_id, cancel_reason, timestamp) 
                                        VALUES ('$order_id', '$user_id', '$cancel_reason', '$timestamp')";
        mysqli_query($con, $insert_cancel_request_query);

        // Cập nhật trạng thái đơn hàng thành "Hủy đơn hàng" (trạng thái 5)
        $update_query = "UPDATE orders SET status = 6 WHERE tracking_no = '$tracking_no'";  // Trạng thái 6 là "Chờ xác nhận hủy"
        mysqli_query($con, $update_query);

        // Ghi lại hoạt động hủy đơn hàng vào bảng operation
        $insert_operation_query = "INSERT INTO operation (order_id, user_id, timestamp, status_id) 
                                   VALUES ('$order_id', '$user_id', '$timestamp', 6)";  // Trạng thái hủy đơn hàng cũng là 6
        mysqli_query($con, $insert_operation_query);

        // Thông báo thành công
        $_SESSION['message'] = "Gửi yêu cầu hủy đơn hàng thành công!";
        header('Location: my-orders.php');
        exit(0);
    } else {
        $_SESSION['message'] = "Mã đơn hàng không tồn tại!";
        header('Location: my-orders.php');
        exit(0);
    }
}
