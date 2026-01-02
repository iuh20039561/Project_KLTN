<?php
include('includes/header.php');
include('../middleware/adminMiddleware.php');
?>
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h4 class="fs-3">Yêu cầu đổi hàng</h4>
                </div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Người dùng</th>
                                <th>Mã đơn hàng</th>
                                <th>Giá (VNĐ)</th>
                                <th>Ngày đặt</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="table-group-divider">
                            <?php
                            $exchangeOrders = getExchangeOrders();

                            if (mysqli_num_rows($exchangeOrders) > 0) {
                                foreach ($exchangeOrders as $item) {
                                    ?>
                                    <tr>
                                        <td><?= $item['name'] ?></td>
                                        <td><?= $item['tracking_no'] ?></td>
                                        <td><?= number_format($item['total_price'], 0, ',', '.') ?></td>
                                        <td><?= date('H:i - d/m/Y', strtotime($item['created_at'])) ?></td>
                                        <td>
                                            <a href="view-orders.php?t=<?= $item['tracking_no'] ?>" class="btn btn-primary">Xem chi tiết</a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="5" class="text-center">Không có yêu cầu đổi hàng nào</td>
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
<?php include('includes/footer.php'); ?>
