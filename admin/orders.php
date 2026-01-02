<?php
// session_start();
include('includes/header.php');
include('../middleware/adminMiddleware.php');

if (isset($_SESSION['message'])) {
    echo '
    <div class="alert alert-success alert-dismissible fade show custom-alert" role="alert">
        ' . $_SESSION['message'] . '
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
    unset($_SESSION['message']); // Xóa thông báo sau khi hiển thị
}

// include('function/handlecart.php') ?>
<style>
    .custom-alert {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1050;
        width: auto;
        max-width: 300px;
    }

    .container {
        margin-top: 20px;
    }

    .card {
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
    }

    .table {
        border-collapse: collapse;
        width: 100%;
        margin: 20px 0;
    }

    .table th, .table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    .table th {
        background-color: #f8f9fa;
    }

    .table-hover tbody tr:hover {
        background-color: #f1f1f1;
    }

    .btn {
        border-radius: 5px;
        padding: 8px 12px;
        margin-left: 5px;
    }
</style>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="fs-3">Đơn hàng</h4>
                    <div class="float-end">
                        <a href="order-history1.php" class="btn btn-danger">Đơn hàng đã hủy</a>
                        <a href="order-history.php" class="btn btn-info">Đơn hàng đã hoàn thành</a>
                        <a href="order-history2.php" class="btn btn-info">Đơn hàng đang giao</a>
                        <a href="order-exchange.php" class="btn btn-warning">Yêu cầu đổi hàng</a>
                        <a href="order-return.php" class="btn btn-secondary">Yêu cầu trả hàng</a>
                        <a href="order-completed.php" class="btn btn-success">Đơn đã đổi trả</a>
                    </div>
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
                            $orders = getAllOrders();

                            if (mysqli_num_rows($orders) > 0) {
                                foreach ($orders as $item) {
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
                                    <td colspan="5" class="text-center">Bạn chưa mua sản phẩm nào</td>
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

<script>
    setTimeout(function() {
        let alert = document.querySelector('.custom-alert');
        if (alert) {
            alert.style.display = 'none';
        }
    }, 3000); // 3 giây
</script>
<?php include('includes/footer.php'); ?>