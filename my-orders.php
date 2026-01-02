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
        <div class="row text-center">
            <!-- Card for Quản lý đơn hàng -->
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="card-title">Quản lý đơn hàng</h5>
                        <p class="card-text">Xem và quản lý các đơn hàng của bạn.</p>
                        <a href="my-orders2.php" class="btn btn-primary">Xem chi tiết</a>
                    </div>
                </div>
            </div>
            <!-- Card for Đã hoàn thành -->
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="card-title">Đã hoàn thành</h5>
                        <p class="card-text">Xem các đơn hàng đã hoàn thành.</p>
                        <a href="my-orders4.php" class="btn btn-success">Xem chi tiết</a>
                    </div>
                </div>
            </div>
            <!-- Card for Đã hủy -->
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="card-title">Đã hủy</h5>
                        <p class="card-text">Xem các đơn hàng đã bị hủy.</p>
                        <a href="my-orders5.php" class="btn btn-danger">Xem chi tiết</a>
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
    .card h5 {
        font-weight: bold;
    }
    .card p {
        color: #666;
    }
</style>
