<?php 
session_start();
include('../admin/config/dbcon.php');

use PHPMailer\PHPMailer\PHPMailer;

function send_order_mail($name, $email, $phone, $payment_mode) {
    $body = "
    <h2>Cảm ơn $name đã đặt hàng tại T-SHIOE SHOP</h2>
    <p> Với phương thức. <span style='color:blue' >$payment_mode</span> </p>
    <h3>Chúng tôi sẽ liên hệ tới số điện thoại: $phone để xác nhận đơn hàng! </h3> 
    <br><hr>
    <span style='color: red'> Chân thành cảm ơn! </span>
    ";
    
    $subject = 'Đặt hàng thành công';

    require_once "../PHPMailer/PHPMailer.php";
    require_once "../PHPMailer/SMTP.php";
    require_once "../PHPMailer/Exception.php";
    $mail = new PHPMailer();
    $mail->CharSet = 'UTF-8';
    $mail->isSMTP();
    $mail->Host = "smtp.gmail.com"; // smtp address of your email
    $mail->SMTPAuth = true;
    $mail->Username = '20039561@student.iuh.edu.vn';
    $mail->Password = 'tvwdnotidmkwhfor';
    $mail->Port = 587; // port
    $mail->SMTPSecure = "tls"; // tls or ssl
    $mail->smtpConnect([ 
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        ]
    ]);

    $mail->isHTML(true);
    $mail->setFrom('20039561@student.iuh.edu.vn', 'ThoiTrangViet');
    $mail->addAddress($email); // enter email address whom you want to send
    $mail->Subject = ("$subject");
    $mail->Body = $body;
    $mail->send();
}

if (isset($_SESSION['auth'])) {
    if (isset($_POST['placeOrderBtn'])) {
        // Lấy thông tin người dùng
        $name = mysqli_real_escape_string($con, $_POST['name']);
        $email = mysqli_real_escape_string($con, $_POST['email']);
        $phone = mysqli_real_escape_string($con, $_POST['phone']);
        $address = mysqli_real_escape_string($con, $_POST['address']);
        $shipping = mysqli_real_escape_string($con, $_POST['shipping']);
        $payment_mode = mysqli_real_escape_string($con, $_POST['payment_mode']);
        $payment_id = isset($_POST['payment_id']) ? mysqli_real_escape_string($con, $_POST['payment_id']) : null;

        // Kiểm tra thông tin đầu vào
        if ($name == "" || $email == "" || $phone == "" || $address == "") {
            $_SESSION['message'] = "Hãy điền đầy đủ thông tin";
            header('Location:../checkout.php');
            exit(0);
        }

        $user_id = $_SESSION['auth_user']['user_id'];

        // Lấy giỏ hàng
        $query = "SELECT c.id as cid, c.prod_id, c.prod_qty, p.id as pid, p.productName, p.image, p.price, p.catid
                  FROM carts c
                  JOIN product p ON c.prod_id = p.id
                  WHERE c.user_id = '$user_id'
                  ORDER BY c.id DESC;";

        $query_run = mysqli_query($con, $query);
        
        $totalPrice = 0;
        $discountCode = isset($_SESSION['discount_code']) ? $_SESSION['discount_code'] : null;
        $discountPercentage = isset($_SESSION['discount_percentage']) ? $_SESSION['discount_percentage'] : 0;

        // Tính tổng giá trước khi áp dụng giảm giá
        foreach ($query_run as $citem) {
            $totalPrice += $citem['price'] * $citem['prod_qty'];
        }

        // Khởi tạo tổng giá sau giảm giá
        $totalPriceAfterDiscount = $totalPrice;

        // Tính tổng giá sau khi áp dụng giảm giá cho từng sản phẩm
        foreach ($query_run as $citem) {
            $isDiscountApplicable = false; // Mặc định không áp dụng giảm giá
            // Kiểm tra xem sản phẩm có thuộc category_id nào không
            if (isset($_SESSION['applicable_category_id'])) {
                if ($_SESSION['applicable_category_id'] == $citem['catid']) {
                    $isDiscountApplicable = true; // Sản phẩm đủ điều kiện giảm giá
                }
            }

            // Tính toán số tiền giảm giá cho sản phẩm này
            $prod_price = $citem['price'];
            $prod_qty = $citem['prod_qty'];
            $prod_total_price = $prod_price * $prod_qty;
            $discountAmount = 0;

            if ($isDiscountApplicable) {
                $discountAmount = ($discountPercentage / 100) * $prod_total_price; // Tính giảm giá
            }

            // Cộng dồn vào tổng giá sau khi áp dụng giảm giá
            $totalPriceAfterDiscount -= $discountAmount;
        }

        $tracking_no = "ntv" . rand(1111, 9999) . substr($phone, 2);

        // Lưu thông tin đơn hàng vào bảng orders
        $insert_query = "INSERT INTO orders (tracking_no, user_id, name, email, phone, address, total_price, payment_mode, payment_id, shipping, status) 
                         VALUES ('$tracking_no', '$user_id', '$name', '$email', '$phone', '$address', '$totalPriceAfterDiscount', '$payment_mode', '$payment_id', '$shipping', 1)"; // Thêm trạng thái 1 ngay tại đây

        $insert_query_run = mysqli_query($con, $insert_query);

        if ($insert_query_run) {
            $order_id = mysqli_insert_id($con); // Lấy ID của đơn hàng vừa tạo

            // Lưu thông tin vào bảng operation
            $status_id = 1; // Trạng thái là "Đã đặt hàng"
            $timestamp = date('Y-m-d H:i:s');
            $insert_operation = "INSERT INTO operation (order_id, user_id, timestamp, status_id) 
                                 VALUES ('$order_id', '$user_id', '$timestamp', '$status_id')";
            
            mysqli_query($con, $insert_operation); // Thực hiện lưu vào bảng operation

            // Lưu thông tin sản phẩm vào bảng order_items sau khi có order_id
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
                    $prod_total_price = $prod_price * $prod_qty;

                    // Tính toán giảm giá cho sản phẩm này nếu có
                    $discountAmount = 0;
                    if (isset($_SESSION['applicable_category_id']) && $_SESSION['applicable_category_id'] == $cart_item['catid']) {
                        $discountAmount = ($discountPercentage / 100) * $prod_total_price;
                    }

                    // Tính tổng giá sau giảm giá
                    $final_price = $prod_price - $discountAmount;

                    // Chèn dữ liệu vào bảng order_items với thông tin giảm giá
                    $insert_items_query = "INSERT INTO order_items (order_id, prod_id, qty, price, discount_code, discount_amount, discount_percentage) 
                                           VALUES ('$order_id', '$prod_id', '$prod_qty', '$final_price', '$discountCode', '$discountAmount', '$discountPercentage')";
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

            // Gửi email thông báo
            send_order_mail($name, $email, $phone, $payment_mode);
            $_SESSION['message'] = "Thành công!";
            header('Location: ../my-orders.php');
            die();
        }
    }
} else {
    header('Location:../index.php');
}
?>
