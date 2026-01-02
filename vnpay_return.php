<?php
session_start();
include('admin/config/dbcon.php');

if (isset($_GET['vnp_TransactionStatus'])) {
    $vnp_TxnRef = $_GET['vnp_TxnRef']; // Mã giao dịch của bạn
    $vnp_Amount = $_GET['vnp_Amount'] / 100; // Số tiền đã thanh toán (chia 100 vì VNPay trả về theo đơn vị VND)
    $vnp_ResponseCode = $_GET['vnp_ResponseCode']; // Mã phản hồi (00 là thành công)
    $vnp_BankCode = $_GET['vnp_BankCode']; // Ngân hàng thanh toán
    $vnp_TransactionNo = $_GET['vnp_TransactionNo']; // Mã giao dịch tại VNPay

    if ($vnp_ResponseCode == "00") {
        // Thanh toán thành công
        $user_id = $_SESSION['auth_user']['user_id'];
        $name = $_SESSION['auth_user']['name'];
        $email = $_SESSION['auth_user']['email'];
        $phone = $_SESSION['auth_user']['phone'];
        $address = $_SESSION['auth_user']['address'];
        $shipping = $_SESSION['shipping'];
        $totalPrice = $_SESSION['total_price'];

        // Tạo mã theo dõi
        $tracking_no = "ntv" . rand(1111, 9999) . substr($phone, 2);

        // Lưu thông tin đơn hàng vào bảng orders
        $insert_query = "INSERT INTO orders (tracking_no, user_id, name, email, phone, address, total_price, payment_mode, payment_id, shipping, status) 
                         VALUES ('$tracking_no', '$user_id', '$name', '$email', '$phone', '$address', '$totalPrice', 'VNPay', '$vnp_TransactionNo', '$shipping', 1)";

        $insert_query_run = mysqli_query($con, $insert_query);

        if ($insert_query_run) {
            $order_id = mysqli_insert_id($con); // Lấy ID của đơn hàng vừa tạo

            // Lưu thông tin vào bảng operation
            $status_id = 1; // Trạng thái là "Đã đặt hàng"
            $timestamp = date('Y-m-d H:i:s');
            $insert_operation = "INSERT INTO operation (order_id, user_id, timestamp, status_id) 
                                 VALUES ('$order_id', '$user_id', '$timestamp', '$status_id')";
            mysqli_query($con, $insert_operation);

            // Lấy giỏ hàng từ cơ sở dữ liệu
            $user_id = $_SESSION['auth_user']['user_id']; // Lấy user_id từ session
            $query = "SELECT c.id as cid, c.prod_id, c.prod_qty, p.id as pid, p.price, p.catid
                    FROM carts c
                    JOIN product p ON c.prod_id = p.id
                    WHERE c.user_id = '$user_id'";
            $query_run = mysqli_query($con, $query);

            // Kiểm tra nếu giỏ hàng không rỗng
            if (mysqli_num_rows($query_run) > 0) {
                while ($cart_item = mysqli_fetch_assoc($query_run)) {
                    $prod_id = $cart_item['prod_id'];
                    $prod_qty = $cart_item['prod_qty'];
                    $prod_price = $cart_item['price'];
                    $catid = $cart_item['catid'];

                    // Lấy thông tin mã giảm giá từ session (nếu có)
                    $discount_code = isset($_SESSION['discount_code']) ? $_SESSION['discount_code'] : null;
                    $discount_amount = isset($_SESSION['discount_amount']) ? $_SESSION['discount_amount'] : 0;
                    $discount_percentage = isset($_SESSION['discount_percentage']) ? $_SESSION['discount_percentage'] : 0;
                    // Chèn dữ liệu vào bảng order_items
                    $insert_items_query = "INSERT INTO order_items (order_id, prod_id, qty, price, discount_code, discount_amount, discount_percentage) 
                       VALUES ('$order_id', '$prod_id', '$prod_qty', '$prod_price', '$discount_code', '$discount_amount', '$discount_percentage')";
                    $insert_items_query_run = mysqli_query($con, $insert_items_query);

                    // Kiểm tra nếu có lỗi khi chèn vào bảng order_items
                    if (!$insert_items_query_run) {
                        $_SESSION['message'] = "Lỗi khi lưu sản phẩm $prod_id vào bảng order_items: " . mysqli_error($con);
                        header("Location: ../checkout.php");
                        exit(0);
                    }
                }
            } else {
                $_SESSION['message'] = "Giỏ hàng rỗng, không thể tạo đơn hàng!";
                header("Location: ../checkout.php");
                exit(0);
            }

            // Xóa giỏ hàng sau khi đặt hàng thành công
            $deleteCartQuery = "DELETE FROM carts WHERE user_id = '$user_id'";
            mysqli_query($con, $deleteCartQuery);



            // Thông báo thành công
            $_SESSION['message'] = "Thanh toán VNPay thành công!";
            header("Location: ../bangiaydep_demo2/my-orders.php");
            exit(0);
        } else {
            $_SESSION['message'] = "Có lỗi xảy ra khi lưu đơn hàng!";
            header("Location: ../checkout.php");
            exit(0);
        }
    } else {
        // Thanh toán thất bại
        $_SESSION['message'] = "Thanh toán thất bại. Mã lỗi: $vnp_ResponseCode";
        header("Location: ../checkout.php");
        exit(0);
    }
}
