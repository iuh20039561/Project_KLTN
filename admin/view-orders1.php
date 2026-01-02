<?php

include('includes/header.php');
include('../middleware/adminMiddleware.php');

if (isset($_GET['t'])) {
    $tracking_no = $_GET['t'];

    $orderData = checkTrackingNoValid($tracking_no);
    if (mysqli_num_rows($orderData) < 0) {
        ?>
        <h4>Mã đơn hàng không tồn tại!</h4>
        <?php
        die();
    }
} else {
    ?>
    <h4>Mã đơn hàng không tồn tại!</h4>
    <?php
    die();
}
$data = mysqli_fetch_array($orderData);
$order_id = $data['id']; // Giả sử order_id là 'id' trong bảng orders

$initial_total = 0;
$order_query = "SELECT oi.qty, oi.price FROM order_items oi WHERE oi.order_id = '$order_id'";
$order_query_run = mysqli_query($con, $order_query);

if (mysqli_num_rows($order_query_run) > 0) {
    while ($item = mysqli_fetch_assoc($order_query_run)) {
        $initial_total += $item['price'] * $item['qty'];
    }
}

// Truy vấn lấy lý do hủy từ bảng cancel_request
$cancel_query = "SELECT cancel_reason FROM cancel_request WHERE order_id = '$order_id' ORDER BY timestamp DESC LIMIT 1";
$cancel_query_run = mysqli_query($con, $cancel_query);

$cancel_reason = "";
if (mysqli_num_rows($cancel_query_run) > 0) {
    $cancel_data = mysqli_fetch_assoc($cancel_query_run);
    $cancel_reason = $cancel_data['cancel_reason'];
}
?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary">
                    <span class="text-white fs-3">Chi tiết đơn hàng</span>
                    <a href="javascript:history.back()" class="btn btn-warning float-end">
                        <i class="fa fa-reply"></i> Trở về
                    </a>
                </div>
                <div class="card-body">
                <div class="row">
                        <div class="col-md-3"> <!-- Giảm cột phần thông tin giao hàng -->
                            <h5>Thông tin giao hàng</h5>
                            <hr>
                            <div class="row">
                                <div class="col-md-12">
                                    <label class="fw-bold">Tên </label>
                                    <div class="border p-1">
                                        <?= $data['name'] ?>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label class="fw-bold">Email </label>
                                    <div class="border p-1">
                                        <?= $data['email'] ?>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label class="fw-bold">Số điện thoại </label>
                                    <div class="border p-1">
                                        <?= $data['phone'] ?>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label class="fw-bold">Mã đơn hàng</label>
                                    <div class="border p-1">
                                        <?= $data['tracking_no'] ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9"> <!-- Tăng cột phần thông tin đơn hàng -->
                            <h5>Thông tin đơn hàng</h5>
                            <hr>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Sản phẩm</th>
                                        <th>Hình ảnh</th>
                                        <th>Số lượng</th>
                                        <th>Giá (VNĐ)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $user_id = $_SESSION['auth_user']['user_id'];
                                    $order_query = "SELECT o.id as oid, o.tracking_no, o.user_id, oi.*, p.* FROM orders o, order_items oi, product p WHERE oi.order_id = o.id AND p.id = oi.prod_id AND o.tracking_no = '$tracking_no'";
                                    $order_query_run = mysqli_query($con, $order_query);

                                    if (mysqli_num_rows($order_query_run) > 0) {
                                        foreach ($order_query_run as $item) {
                                            ?>
                                            <tr class="table-group-divider">
                                                <td class="align-middle">
                                                    <?= $item['productName'] ?>
                                                </td>
                                                <td class="align-middle">
                                                    <img src="../uploads/<?= $item['image']; ?>" width="50px" height="50px" alt="">
                                                </td>
                                                <td class="align-middle">
                                                    <?= $item['qty'] ?>
                                                </td>
                                                <td class="align-middle">
                                                    <?= number_format($item['price'], 0, ',', '.') ?>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                            <hr>
                            <h4>Tổng giá ban đầu : <span class="float-end fw-bold">
                                <?= number_format($initial_total, 0, ',', '.') ?> VNĐ
                            </span></h4>
                            <h4>Voucher giảm : <span class="float-end fw-bold">
                                <?= number_format($item['discount_amount'], 0, ',', '.') ?> VNĐ
                            </span></h4>
                            <h4>Tổng giá sau giảm : <span class="float-end fw-bold">
                                <?= number_format($data['total_price'], 0, ',', '.') ?> VNĐ
                            </span></h4>
                            <hr>
                            <div class="border p-1 mb-3 fw-bold">
                                <label for="">Phương thức thanh toán: </label>
                                <span class="badge bg-success">
                                    <?= $data['payment_mode'] ?>
                                </span>
                            </div>
                            <div class="border p-1 mb-3 fw-bold">
                                <label for="">Hình thức vận chuyển: </label>
                                <span class="badge bg-danger">
                                    <?= $data['shipping'] ?>
                                </span>
                            </div>

                            <!-- Hiển thị lý do hủy đơn hàng -->
                            <div class="border p-1 mb-3 fw-bold">
                                <label for="">Lý do hủy đơn hàng: </label>
                                <?php if ($cancel_reason) { ?>
                                    <p><?= $cancel_reason ?></p>
                                <?php } else { ?>
                                    <span>Chưa có lý do hủy</span>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
