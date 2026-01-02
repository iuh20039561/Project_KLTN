<?php
// session_start();
include('function/userfunctions.php');
include('includes/header.php');
include('authenticate.php');
?>

<div class="py-3 bg-primary">
    <div class="container">
        <h6 class="text-white">
            <a class="text-white" href="index.php">Home /</a> 
            <a class="text-white" href="my-orders.php">Đơn Hàng</a>
        </h6>
    </div>
</div>

<div class="py-5">
    <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="card shadow">
                        <div class="card-body">
                            <h5 class="card-title">Trạng thái đơn hàng</h5>
                            <ul class="list-group">
                                <li class="list-group-item"><a href="my-orders.php?status=pending">Chờ xác nhận</a></li>
                                <li class="list-group-item"><a href="my-orders2.php?status=processing">Đang xử lý</a></li>
                                <li class="list-group-item"><a href="my-orders3.php?status=shipped">Đang giao hàng</a></li>
                                <li class="list-group-item"><a href="my-orders4.php?status=completed">Hoàn thành</a></li>
                                <li class="list-group-item"><a href="my-orders5.php?status=canceled">Chờ xác nhận huỷ</a></li>
                                <li class="list-group-item"><a href="my-orders6.php?status=canceled">Đã hủy</a></li>
                                
                            </ul>
                        </div>
                    </div>
                </div>
            <div class="col-md-9">
                <div class="card card-body shadow">
                    <div id="message"></div>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Mã đơn hàng</th>
                                        <th>Giá</th>
                                        <th>Ngày đặt</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody class="table-group-divider">
                                    <?php
                                    $orders = getOrders6();

                                    if (mysqli_num_rows($orders) > 0) {
                                        foreach ($orders as $item) {
                                            ?>
                                            <tr>
                                                <td><?= $item['id'] ?></td>
                                                <td><?= $item['tracking_no'] ?></td>
                                                <td><?= number_format($item['total_price'], 0, ',', '.') ?> VNĐ</td>
                                                <td><?= date('H:i - d/m/Y', strtotime($item['created_at'])) ?></td>
                                                <td>
                                                    <a href="view-order.php?t=<?= $item['tracking_no'] ?>" class="btn btn-primary">Xem chi tiết</a>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td colspan="5">Đơn hàng trống</td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>

<style>
    .card {
        margin-bottom: 20px;
    }

    .list-group-item {
        cursor: pointer;
    }

    .list-group-item:hover {
        background-color: #f8f9fa;
    }

    .list-group-item a {
        text-decoration: none;
        color: #333;
    }

    .list-group-item a:hover {
        color: #007bff;
    }
</style>
