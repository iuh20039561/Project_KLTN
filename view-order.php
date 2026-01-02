<?php

include('function/userfunctions.php');
include('includes/header.php');

include('authenticate.php');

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
$status_timestamps = getStatusTimestamps($order_id);

$initial_total = 0;
$order_query = "SELECT oi.qty, oi.price FROM order_items oi WHERE oi.order_id = '$order_id'";
$order_query_run = mysqli_query($con, $order_query);

if (mysqli_num_rows($order_query_run) > 0) {
    while ($item = mysqli_fetch_assoc($order_query_run)) {
        $initial_total += $item['price'] * $item['qty'];
    }
}
?>

<style>
.status-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    margin-left: 20px;
    margin-right: 20px;
}

.status-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    text-align: center;
    z-index: 1;
}

.status-circle {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    margin-bottom: 5px;
    z-index: 2;
}

.circle-active {
    background-color: #28a745; /* Xanh lá */
}

.circle-inactive {
    background-color: #cccccc; /* Xám */
}

.status-item span {
    font-size: 12px;
}

.status-item small {
    font-size: 10px;
    display: block;
}

.status-item .fa {
    font-size: 18px; /* Kích thước icon */
}

.status-item::after {
    content: '';
    position: absolute;
    top: 15px;
    left: 50%;
    width: 100%;
    height: 2px;
    background-color: #cccccc;
    z-index: 1;
}

.status-item.completed::after {
    background-color: #28a745; /* Đổi màu đường nối nếu trạng thái đã hoàn thành */
}

/* Nối giữa các icon */
.status-item:not(:last-child)::after {
    content: '';
    position: absolute;
    top: 15px;
    width: 100%;
    height: 2px;
    background-color: #cccccc;
    left: 50%;
    z-index: 1;
}

/* Đổi màu đường nối giữa các trạng thái đã hoàn thành */
.status-item.completed::after {
    background-color: #28a745;
}

/* Điều chỉnh khi các trạng thái chưa hoàn thành */
.status-container .status-item:last-child::after {
    display: none;
}

</style>
<div class="py-3 bg-primary">
    <div class="container">
        <h4 class="text-white ">
            <a class="text-white" href="index.php">
                Home /
            </a>
            <a class="text-white" href="my-orders.php">
                Đơn Hàng /
            </a>
            <a class="text-white" href="#">
                Chi tiết đơn hàng
            </a>
        </h4>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <div class="card card-body shadow">
            <div id="message"></div>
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
                                                <th>Giá</th>

                                            </tr>
                                        </thead>
                                        <tbody>


                                            <?php
                                            $user_id = $_SESSION['auth_user']['user_id'];
                                            $order_query = "SELECT o.id as oid, o.tracking_no, o.user_id, o.status, oi.*, p.* FROM orders o, order_items oi, product p WHERE o.user_id = '$user_id' AND oi.order_id = o.id AND p.id =oi.prod_id AND o.tracking_no = '$tracking_no'";
                                            $order_query_run = mysqli_query($con, $order_query);

                                            if (mysqli_num_rows($order_query_run) > 0) {
                                                foreach ($order_query_run as $item) {
                                                    ?>
                                                    <tr class="table-group-divider">
                                                        <td class="align-middle">
                                                            <?= $item['productName'] ?>
                                                        </td>
                                                        <td class="align-middle">
                                                            <img src="uploads/<?= $item['image']; ?>" width="50px" height="50px"
                                                                alt="">
                                                        </td>
                                                        <td class="align-middle">
                                                            <?= $item['qty'] ?>
                                                        </td>
                                                        <td class="align-middle">
                                                            <!-- <?= $item['price'] ?> -->
                                                            <?= number_format($item['price'], 0, ',', '.') ?> VNĐ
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
                                        <label for="">Trạng thái đơn hàng</label>
                                        <div class="status-container">
                                            <ul class="list-unstyled d-flex justify-content-between">
                                                <?php 
                                                $statuses = [
                                                    1 => ["text" => "Đã đặt hàng thành công", "icon" => "fa-check-circle"],
                                                    2 => ["text" => "Chờ xử lý", "icon" => "fa-spinner fa-pulse"],
                                                    3 => ["text" => "Đã giao cho đơn vị vận chuyển", "icon" => "fa-truck"],
                                                    4 => ["text" => "Đã nhận được hàng", "icon" => "fa-box"],
                                                    5 => ["text" => "Đơn đã hủy", "icon" => "fa-times-circle"],
                                                    6 => ["text" => "Chờ xác nhận hủy", "icon" => "fa-question-circle"],
                                                    7 => ["text" => "Chờ yêu cầu đổi hàng", "icon" => "fa-sync-alt"],
                                                    8 => ["text" => "Chờ yêu cầu trả hàng", "icon" => "fa-undo"],
                                                    9 => ["text" => "Chấp nhận đổi hàng", "icon" => "fa-check"],
                                                    10 => ["text" => "Chấp nhận trả hàng", "icon" => "fa-check"]
                                                ];

                                                $currentStatus = $data['status']; // Trạng thái hiện tại

                                                foreach ($statuses as $statusCode => $statusData) {
                                                    if (isset($status_timestamps[$statusCode])) { ?>
                                                        <li class="status-item <?= $statusCode < $currentStatus ? 'completed' : '' ?>">
                                                            <div class="status-circle <?= $statusCode == $currentStatus ? 'circle-active' : 'circle-inactive' ?>">
                                                                <i class="fa <?= $statusData['icon']; ?>"></i>
                                                            </div>
                                                            <span class="<?= $statusCode == $currentStatus ? 'text-dark fw-bold' : 'text-muted' ?>">
                                                                <?= $statusData['text']; ?>
                                                            </span>
                                                            <small class="ms-2 <?= $statusCode == $currentStatus ? 'text-dark' : 'text-muted' ?>">
                                                                <?= date('d/m/Y H:i', strtotime($status_timestamps[$statusCode])) ?>
                                                            </small>
                                                        </li>
                                                    <?php }
                                                }
                                                ?>
                                            </ul>
                                        </div>



                                    </div>
                                    <!-- Nút hủy đơn hàng -->
                                    <?php if ($data['status'] == 1 || $data['status'] == 2) { ?>
                                        <form onsubmit="return confirmCancel();">
                                            <button type="button" class="btn btn-danger" onclick="confirmCancel()">Hủy đơn hàng</button>
                                        </form>
                                    <?php } ?>
                                    <?php if ($data['status'] == 4) { ?>
                                        <!-- Nút đổi hàng và trả hàng -->
                                        <button type="button" class="btn btn-warning" onclick="confirmExchange()">Đổi hàng</button>
                                        <button type="button" class="btn btn-danger" onclick="confirmReturn()">Trả hàng</button>
                                    <?php } ?>
                                    </div>


                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>
</div>


<!-- HTML cho thông báo xác nhận hủy đơn hàng -->
<!-- HTML cho thông báo xác nhận hủy đơn hàng -->
<!-- HTML cho thông báo xác nhận hủy đơn hàng -->
<div id="cancelConfirmation" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background-color: white; padding: 20px; border: 1px solid #ccc; z-index: 9999; width: 300px; text-align: center;">
    <h5>Xác nhận hủy đơn hàng</h5>
    <p>Bạn có chắc chắn muốn hủy đơn hàng này không?</p>
    <form action="cancel-order.php" method="POST">
        <input type="hidden" name="tracking_no" value="<?= $data['tracking_no']; ?>">
        <label for="cancel_reason">Lý do hủy đơn:</label>
        <textarea name="cancel_reason" id="cancel_reason" rows="4" required></textarea>
        <button type="submit" class="btn btn-danger">Xác nhận hủy</button>
        <button type="button" class="btn btn-secondary" onclick="closeConfirmation()">Hủy</button>
    </form>
</div>
<!-- Thông báo xác nhận đổi hàng -->
<div id="exchangeConfirmation" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background-color: white; padding: 20px; border: 1px solid #ccc; z-index: 9999; width: 300px; text-align: center;">
    <h5>Xác nhận đổi hàng</h5>
    <p>Bạn có chắc chắn muốn đổi hàng không?</p>
    <form action="exchange-order.php" method="POST">
        <input type="hidden" name="tracking_no" value="<?= $data['tracking_no']; ?>">
        <label for="exchange_reason">Lý do đổi hàng:</label>
        <textarea name="exchange_reason" id="exchange_reason" rows="4" required></textarea>
        <button type="submit" class="btn btn-warning">Xác nhận đổi hàng</button>
        <button type="button" class="btn btn-secondary" onclick="closeExchangeConfirmation()">Hủy</button>
    </form>
</div>

<!-- Thông báo xác nhận trả hàng -->
<div id="returnConfirmation" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background-color: white; padding: 20px; border: 1px solid #ccc; z-index: 9999; width: 300px; text-align: center;">
    <h5>Xác nhận trả hàng</h5>
    <p>Bạn có chắc chắn muốn trả hàng không?</p>
    <form action="return-order.php" method="POST">
        <input type="hidden" name="tracking_no" value="<?= $data['tracking_no']; ?>">
        <label for="return_reason">Lý do trả hàng:</label>
        <textarea name="return_reason" id="return_reason" rows="4" required></textarea>
        <button type="submit" class="btn btn-danger">Xác nhận trả hàng</button>
        <button type="button" class="btn btn-secondary" onclick="closeReturnConfirmation()">Hủy</button>
    </form>
</div>
<script>
    // Hiển thị thông báo xác nhận
    function confirmCancel() {
        document.getElementById('cancelConfirmation').style.display = 'block';
        return false; // Ngăn form gửi ngay lập tức
    }

    // Đóng thông báo xác nhận
    function closeConfirmation() {
        document.getElementById('cancelConfirmation').style.display = 'none';
    }
    function confirmExchange() {
    document.getElementById('exchangeConfirmation').style.display = 'block';
    }

    // Đóng thông báo xác nhận đổi hàng
    function closeExchangeConfirmation() {
        document.getElementById('exchangeConfirmation').style.display = 'none';
    }

    // Hiển thị thông báo xác nhận trả hàng
    function confirmReturn() {
        document.getElementById('returnConfirmation').style.display = 'block';
    }

    // Đóng thông báo xác nhận trả hàng
    function closeReturnConfirmation() {
        document.getElementById('returnConfirmation').style.display = 'none';
    }
    </script>


<?php include('includes/footer.php'); ?>