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
                        <div class="col-md-5">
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
                        <div class="col-md-7">
                            <h5>Thông tin đơn hàng</h5>
                            <hr>
                            <table class="table ">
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
                                    // $order_query = "SELECT o.id as oid, o.tracking_no, o.user_id, oi.*, p.* FROM orders o, order_items oi, product p WHERE o.user_id = '$user_id' AND oi.order_id = o.id AND p.id =oi.prod_id AND o.tracking_no = '$tracking_no'";
                                    $order_query = "SELECT o.id as oid, o.tracking_no, o.user_id, oi.*, p.* FROM orders o, order_items oi, product p WHERE oi.order_id = o.id AND p.id =oi.prod_id AND o.tracking_no = '$tracking_no'";
                                    $order_query_run = mysqli_query($con, $order_query);

                                    if (mysqli_num_rows($order_query_run) > 0) {
                                        foreach ($order_query_run as $item) {
                                            ?>
                                            <tr class="table-group-divider">
                                                <td class="align-middle">
                                                    <?= $item['productName'] ?>
                                                </td>
                                                <td class="align-middle">
                                                    <img src="../uploads/<?= $item['image']; ?>" width="50px" height="50px"
                                                        alt="">
                                                </td>
                                                <td class="align-middle">
                                                    <?= $item['qty'] ?>
                                                </td>
                                                <td class="align-middle">
                                                <?= number_format($item['price'], 0, ',', '.') ?> 
                                                    <!-- <?= $item['price'] ?>  -->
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
                                            <!-- <?= $initial_total; ?> VNĐ -->
                                            <?= number_format($initial_total, 0, ',', '.') ?> VNĐ
                                        </span></h4>
                                    <h4>Voucher giảm : <span class="float-end fw-bold">
                                            <!-- <?= $item['discount_amount']; ?> VNĐ -->
                                            <?= number_format($item['discount_amount'], 0, ',', '.') ?> VNĐ

                                        </span></h4>
                                    <h4>Tổng giá sau giảm : <span class="float-end fw-bold">
                                            <!-- <?= $data['total_price']; ?> VNĐ -->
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
                            
                            <div class="border p-1 mb-3 fw-bold">
                                <label for="">Cập nhật trạng thái đơn hàng:</label>
                                <?php if ($data['status'] == 1) { ?>
                                    <span class="badge bg-success">Đã đặt hàng</span>
                                <?php } else if ($data['status'] == 2) { ?>
                                    <span class="badge bg-info">Đang xử lý</span>
                                <?php } else if ($data['status'] == 3) { ?>
                                    <span class="badge bg-primary">Đang giao hàng</span>
                                <?php } else if ($data['status'] == 4) { ?>
                                    <span class="badge bg-success">Đã nhận hàng</span>
                                <?php } else if ($data['status'] == 5) { ?>
                                    <span class="badge bg-danger">Hủy đơn hàng</span>
                                <?php } else if ($data['status'] == 6) { ?>
                                    <span class="badge bg-danger">Chờ xác nhận hủy</span>
                                <?php } else if ($data['status'] == 7) { ?>
                                    <span class="badge bg-danger">Chờ xác nhận đổi</span>
                                <?php } else if ($data['status'] == 8) { ?>
                                    <span class="badge bg-danger">Chờ xác nhận trả</span>
                                <?php } ?>
                                

                                <form action="operation.php" method="POST">
                                <input type="hidden" name="order_id" value="<?= $data['id'] ?>"> <!-- Giá trị order_id -->
                                <input type="hidden" name="user_id" value="<?= $_SESSION['auth_user']['user_id'] ?>"> <!-- Lấy user hiện tại -->
                                    <input type="hidden" name="tracking_no" value="<?= $data['tracking_no'] ?>">
                                    <select name="order_status" class="form-select custom-select">
                                        <option value="1" <?= $data['status'] == 1 ? "selected" : "" ?>>Đã đặt hàng</option>
                                        <option value="2" <?= $data['status'] == 2 ? "selected" : "" ?>>Đang xử lý</option>
                                        <option value="3" <?= $data['status'] == 3 ? "selected" : "" ?>>Đang giao hàng</option>
                                        <option value="4" <?= $data['status'] == 4 ? "selected" : "" ?>>Đã nhận hàng</option>
                                        <option value="5" <?= $data['status'] == 5 ? "selected" : "" ?>>Hủy đơn hàng</option>
                                        <option value="9" <?= $data['status'] == 9 ? "selected" : "" ?>>Chấp nhận đổi hàng</option>
                                        <option value="10" <?= $data['status'] == 10 ? "selected" : "" ?>>Chấp nhận trả hàng</option>
                                    </select>
                                    <button type="submit" name="update_order_btn" class="btn btn-primary mt-2">Cập nhật đơn hàng</button>
                                </form>

                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>

</div>


<?php include('includes/footer.php'); ?>