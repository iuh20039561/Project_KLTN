<?php

// session_start();
include('config/dbcon.php');
ob_start();
date_default_timezone_set('Asia/Ho_Chi_Minh');  
function getAll($table)
{
    global $con;
    $query = "Select * from $table ";
    return $query_run = mysqli_query($con, $query);
}
function getByID($table, $id)
{
    global $con;
    $query = "Select * from $table where id='$id' ";
    return $query_run = mysqli_query($con, $query);
}
function getPID($table, $id)
{
    global $con;
    $query = "Select * from $table where id='$id' ";
    return $query_run = mysqli_query($con, $query);
}
function getAllOrders()
{
    global $con;
    // Lấy tất cả các đơn hàng với trạng thái 1 và 2
    $query = "SELECT * FROM orders WHERE status IN ('1', '2')";
    return $query_run = mysqli_query($con, $query);
}

function getOrdersHistory()
{
    global $con;
    // $query = "SELECT o.*, u.name FROM orders o,users u where status='0' AND o.user_id = u.id_user ";
    $query = "SELECT * FROM orders WHERE status = '4' AND status != '5'";
    return $query_run = mysqli_query($con, $query);
}
function getOrdersHistory1()
{
    global $con;
    // $query = "SELECT o.*, u.name FROM orders o,users u where status='0' AND o.user_id = u.id_user ";
    $query = "SELECT * FROM orders WHERE status = '5' AND status != '4'";
    return $query_run = mysqli_query($con, $query);
}
function getOrdersHistory2()
{
    global $con;
    // $query = "SELECT o.*, u.name FROM orders o,users u where status='0' AND o.user_id = u.id_user ";
    $query = "SELECT * FROM orders WHERE status = '3'";
    return $query_run = mysqli_query($con, $query);
}function getOrdersHistory3()
{
    global $con;
    // $query = "SELECT o.*, u.name FROM orders o,users u where status='0' AND o.user_id = u.id_user ";
    $query = "SELECT * FROM orders WHERE status = '6'";
    return $query_run = mysqli_query($con, $query);
}
function getExchangeOrders() {
    global $con;
    $query = "SELECT * FROM orders WHERE status = '7'";
    return mysqli_query($con, $query);
}
function getCompletedOrders() {
    global $con;
    $query = "SELECT * FROM orders WHERE status IN (9, 10)";  // Dùng IN để dễ đọc hơn
    return mysqli_query($con, $query);
}

function getReturnOrders() {
    global $con;
    $query = "SELECT * FROM orders WHERE status = '8'";
    return mysqli_query($con, $query);
}
//function để thông báo 
function redirect($url, $message)
{
    $_SESSION['message'] = $message;
    header('Location:' .$url);
    ob_end_flush();
    exit(0);
}
function checkTrackingNoValid($tracking_no)
{
    global $con;
    $query = "SELECT * FROM orders WHERE tracking_no = '$tracking_no' ";
    return $query_run = mysqli_query($con, $query);
}

function checkMessage($id){
    global $con;
    $query = "SELECT * FROM helpper WHERE id = '$id'";
    return $query_run = mysqli_query($con, $query);
}
function getStatusTimestamps($order_id)
{
    global $con; // Giả sử biến kết nối là $con
    $status_timestamps = [];

    // Truy vấn để lấy các thông tin trạng thái và thời gian thay đổi của chúng
    $query = "SELECT status, timestamp FROM operation WHERE order_id = '$order_id' ORDER BY timestamp ASC";
    $result = mysqli_query($con, $query);

    // Lưu lại thời gian tương ứng với mỗi trạng thái
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $status_timestamps[$row['status']] = $row['timestamp'];
        }
    }

    return $status_timestamps;
}
?>