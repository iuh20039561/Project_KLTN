<?php
ob_start();
session_start();
include('admin/config/dbcon.php');
date_default_timezone_set('Asia/Ho_Chi_Minh'); 


function getAll($table)
{
    global $con;
    $query = "Select * from $table ";
    return $query_run = mysqli_query($con, $query);
}
function redirect($url, $message)
{
    $_SESSION['message'] = $message;
    header('Location:' . $url);
    ob_end_flush();
    exit();
}
function getID($table, $id)
{
    global $con;
    $query = "SELECT * FROM $table WHERE id = '$id'";
    return $query_run = mysqli_query($con, $query);
}
function getPID($table, $id)
{
    global $con;
    $query = "SELECT * FROM $table WHERE id = '$id'";
    return $query_run = mysqli_query($con, $query);
}
function getAllProduct()
{
    global $con;
    $query = "SELECT * FROM product";
    return $query_run = mysqli_query($con, $query);
}
function getProductbyCid($table, $cid)
{
    global $con;
    $query = "SELECT * FROM $table WHERE catid = '$cid'";
    return $query_run = mysqli_query($con, $query);
}
function getWishlistItems() {
    global $con;
    $user_id = $_SESSION['auth_user']['user_id'];
    $query = "SELECT wishlist.*, product.id, product.image, product.productName , product.price
    FROM wishlist 
    JOIN product ON wishlist.prod_id = product.id 
    WHERE wishlist.user_id = $user_id";
    $result = mysqli_query($con, $query);
    return $result;
}
function getCartItems()
{
    global $con;
    $user_id = $_SESSION['auth_user']['user_id'];
    $query = "SELECT c.id AS cart_id, p.id AS product_id, p.productName, p.catid, p.image,p.price, c.prod_qty FROM carts c JOIN product p ON c.prod_id = p.id WHERE c.user_id = '$user_id'";


    // $query = "SELECT c.id as p.id , c.prod_id p.id as p.id,p.productName,p.image,p.price 
    // FROM carts c product p WHERE c.prod_id = p.id AND c.user_id = '$user_id' ORDER BY c.id DESC";
    return $query_run = mysqli_query($con, $query);
}

function getOrders()
{
    global $con;
    $user_id = $_SESSION['auth_user']['user_id'];

    $query = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY id DESC";
    return $query_run = mysqli_query($con, $query);
}
function getOrders2()
{
    global $con;
    $user_id = $_SESSION['auth_user']['user_id'];

    // Lấy các đơn hàng có status = 1, 2, hoặc 3
    $query = "SELECT * FROM orders WHERE user_id = $user_id AND status IN (1, 2, 3) ORDER BY id DESC";
    return $query_run = mysqli_query($con, $query);
}
function getOrders3()
{
    global $con;
    $user_id = $_SESSION['auth_user']['user_id'];

    $query = "SELECT * FROM orders WHERE user_id = $user_id and status = '3' ORDER BY id DESC";
    return $query_run = mysqli_query($con, $query);
}
function getOrders4() {
    global $con; // Kết nối đến cơ sở dữ liệu
    $user_id = $_SESSION['auth_user']['user_id'];
    $query = "SELECT * FROM orders WHERE user_id = $user_id AND status IN (4, 7, 8)"; // Lấy các đơn hàng có trạng thái 4, 7, và 8
    return mysqli_query($con, $query);
}
function getOrders5() {
    global $con;
    $user_id = $_SESSION['auth_user']['user_id'];
    $query = "
        SELECT * FROM orders 
        WHERE user_id = '$user_id' AND (status = 5 OR status = 9 OR status = 10)
        ORDER BY created_at DESC
    ";
    return mysqli_query($con, $query);
}

function getOrdersByStatus($status = null) {
    global $con;
    $user_id = $_SESSION['auth_user']['user_id'];
    
    // Khởi tạo truy vấn cơ bản
    $query = "SELECT * FROM orders WHERE user_id = $user_id";

    // Kiểm tra nếu có trạng thái được truyền vào, và nếu vậy thì lọc theo các trạng thái 1, 2, 3
    if ($status && in_array($status, [1, 2, 3])) {
        $query .= " AND status = $status";
    } elseif ($status == null) {
        // Nếu không có trạng thái, thì lấy tất cả các đơn hàng có trạng thái là 1, 2 hoặc 3
        $query .= " AND status IN (1, 2, 3)";
    }

    // Thực hiện truy vấn
    $result = mysqli_query($con, $query);
    return $result;
}



# Kiểm tra xe nó gủi cái tracking_no sang có đúng không bên view_orders
function checkTrackingNoValid($tracking_no)
{
    global $con;
    $user_id = $_SESSION['auth_user']['user_id'];

    $query = "SELECT * FROM orders WHERE tracking_no = '$tracking_no' AND user_id = '$user_id' ";
    return $query_run = mysqli_query($con, $query);
}
function getAllTrending() {
    global $con;
    $query = "
        SELECT * FROM product ORDER BY id DESC LIMIT 10
    ";
    return mysqli_query($con, $query);
}

function getByUID($table, $id)
{
    global $con;
    $query = "Select * from $table where id_user='$id' ";
    return $query_run = mysqli_query($con, $query);
}
function getStatusTimestamps($order_id)
{
    global $con; // Giả sử biến kết nối là $con
    $status_timestamps = [];

    // Truy vấn để lấy các thông tin trạng thái và thời gian thay đổi của chúng
    $query = "SELECT status_id, timestamp FROM operation WHERE order_id = '$order_id' ORDER BY timestamp ASC";
    $result = mysqli_query($con, $query);

    // Lưu lại thời gian tương ứng với mỗi trạng thái
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $status_timestamps[$row['status_id']] = $row['timestamp'];
        }
    }
    return $status_timestamps;
}
function getBestSellingProducts() {
    global $con; // Kết nối đến cơ sở dữ liệu
    $query = "SELECT * FROM products ORDER BY sold DESC LIMIT 10"; // Sắp xếp theo số lượng đã bán (sold)
    return mysqli_query($con, $query);
}
function getProductCategoryId($product_id)
{
    global $con;
    $query = "SELECT catid FROM product WHERE id = '$product_id'";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return $row['catid'];
    }
    return null; // Return null if not found
}

function applyDiscount($discountCode, $cartItems) {
    global $con;

    // Kiểm tra mã giảm giá trong cơ sở dữ liệu
    $query = "SELECT * FROM voucher WHERE code = '$discountCode'";
    $result = mysqli_query($con, $query);
    $voucher = mysqli_fetch_assoc($result);

    // Kiểm tra nếu mã giảm giá không hợp lệ
    if (!$voucher) {
        return "Mã giảm giá không hợp lệ.";
    }

    // Kiểm tra hạn sử dụng
    $currentDate = date('Y-m-d');
    if ($currentDate < $voucher['start_date'] || $currentDate > $voucher['end_date']) {
        return "Mã giảm giá đã hết hạn.";
    }

    // Kiểm tra số lần sử dụng
    if ($voucher['usage_limit'] <= 0) {
        return "Mã giảm giá này đã hết lượt sử dụng.";
    }

    $discountAmount = 0;

    foreach ($cartItems as $item) {
        if ($item['catid'] == $voucher['category_id']) {
            // Tính toán số tiền giảm giá cho sản phẩm này
            if ($voucher['discount_percentage'] > 0) {
                $discountAmount += ($item['price'] * $voucher['discount_percentage'] / 100) * $item['prod_qty'];
            } else {
                $discountAmount += $voucher['discount_amount'] * $item['prod_qty'];
            }
        }
    }

    // Giảm số lần sử dụng của mã giảm giá
    $newUsageLimit = $voucher['usage_limit'] - 1;
    $updateQuery = "UPDATE voucher SET usage_limit = $newUsageLimit WHERE code = '$discountCode'";
    mysqli_query($con, $updateQuery);

    // Lưu số tiền giảm giá vào session
    $_SESSION['discount_amount'] = $discountAmount;
    $_SESSION['discount_percentage']= $voucher['discount_percentage'];
    $_SESSION['discount_code']= $discountCode;
    $_SESSION['applicable_category_id']=$item['catid'];

    return "Nhập mã giảm giá thành công! ";
}










// Ví dụ sử dụng




?>