<?php
session_start(); // Bắt đầu session để sử dụng session flash message

if (isset($_POST['update_order_btn'])) {
    // Kết nối CSDL
    include('config/dbcon.php');  // Thay thế bằng phần kết nối cơ sở dữ liệu của bạn

    // Lấy dữ liệu từ form
    $order_id = $_POST['order_id'];  // Lấy id của đơn hàng
    $user_id = $_POST['user_id'];    // Lấy id của user thực hiện thay đổi
    $new_status_id = $_POST['order_status'];  // Lấy trạng thái mới từ form
    $timestamp = date('Y-m-d H:i:s');  // Thời gian hiện tại

    // Cập nhật trạng thái đơn hàng trong bảng orders
    $update_query = "UPDATE orders SET status = ? WHERE id = ?";
    $stmt = $con->prepare($update_query);
    $stmt->bind_param("ii", $new_status_id, $order_id);
    if($stmt->execute()) {
        // Sau khi cập nhật thành công, thêm bản ghi vào bảng operation
        $insert_operation_query = "INSERT INTO operation (order_id, user_id, timestamp, status_id) VALUES (?, ?, ?, ?)";
        $stmt = $con->prepare($insert_operation_query);
        $stmt->bind_param("iisi", $order_id, $user_id, $timestamp, $new_status_id);
        $stmt->execute();

        // Lưu thông báo thành công vào session
        $_SESSION['message'] = "Cập nhật trạng thái đơn hàng thành công!";
    } else {
        // Lưu thông báo lỗi vào session nếu có vấn đề xảy ra
        $_SESSION['message'] = "Cập nhật trạng thái đơn hàng thất bại!";
    }

    // Chuyển hướng về trang quản lý đơn hàng sau khi cập nhật
    header('Location: orders.php');
    exit();
}
?>
