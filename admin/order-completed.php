<?php
include('includes/header.php');
include('../middleware/adminMiddleware.php');
include('config/dbcon.php');  // Kết nối cơ sở dữ liệu
?>
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h4 class="fs-3">Đơn hàng đã đổi hoặc đã trả hàng</h4>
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
                            // Lấy các đơn hàng yêu cầu đổi hoặc trả hàng
                            $completedOrders = getCompletedOrders();

                            // Kiểm tra xem có đơn hàng nào không
                            if (mysqli_num_rows($completedOrders) > 0) {
                                // Lặp qua từng đơn hàng và hiển thị
                                while ($item = mysqli_fetch_assoc($completedOrders)) {
                                    ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item['name']) ?></td>
                                        <td><?= htmlspecialchars($item['tracking_no']) ?></td>
                                        <td><?= number_format($item['total_price'], 0, ',', '.') ?></td>
                                        <td><?= date('H:i - d/m/Y', strtotime($item['created_at'])) ?></td>
                                        <td>
                                            <a href="view-orders.php?t=<?= htmlspecialchars($item['tracking_no']) ?>" class="btn btn-primary">Xem chi tiết</a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                // Nếu không có đơn hàng
                                ?>
                                <tr>
                                    <td colspan="5" class="text-center">Không có yêu cầu đổi hoặc trả hàng nào</td>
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
