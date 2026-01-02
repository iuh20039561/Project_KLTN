<?php
// session_start();
include('function/userfunctions.php');
include('includes/header.php');
include('authenticate.php');
?>

<div class="py-3 bg-primary">
    <div class="container">
        <h6 class="text-white breadcrumb">
            <a class="text-white" href="index.php">Home</a> 
            <span class="mx-2">/</span>
            <a class="text-white" href="my-orders.php">Đơn Hàng</a>
            <span class="mx-2">/</span>
            <a class="text-white" href="my-orders2.php">Quản Lý Đơn Hàng</a>
        </h6>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <!-- Thanh điều hướng trạng thái đơn hàng -->
        <div class="row">
            <div class="col-md-12">
                <div class="btn-group" role="group">
                    <a href="my-orders2.php" class="btn btn-outline-primary <?= !isset($_GET['status']) ? 'active' : '' ?>">Tất cả</a>
                    <a href="my-orders2.php?status=1" class="btn btn-outline-primary <?= isset($_GET['status']) && $_GET['status'] == 1 ? 'active' : '' ?>">Đang xử lý</a>
                    <a href="my-orders2.php?status=2" class="btn btn-outline-primary <?= isset($_GET['status']) && $_GET['status'] == 2 ? 'active' : '' ?>">Đang lấy hàng</a>
                    <a href="my-orders2.php?status=3" class="btn btn-outline-primary <?= isset($_GET['status']) && $_GET['status'] == 3 ? 'active' : '' ?>">Đang giao hàng</a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card card-body shadow">
                    <div id="message"></div>
                    <div class="row">
                        <?php
                        // Lọc đơn hàng theo trạng thái nếu có
                        $status_filter = isset($_GET['status']) ? $_GET['status'] : null;

                        // Cập nhật hàm getOrders để hỗ trợ lọc trạng thái và chỉ lấy đơn hàng của người dùng hiện tại
                        $orders = getOrdersByStatus($status_filter);

                        if (mysqli_num_rows($orders) > 0) {
                            foreach ($orders as $item) {
                                $order_id = $item['id'];
                                $product_query = "
                                    SELECT p.productName, p.image 
                                    FROM order_items oi 
                                    JOIN product p ON oi.prod_id = p.id 
                                    WHERE oi.order_id = $order_id 
                                    LIMIT 1";
                                $product_result = mysqli_query($con, $product_query);
                                $product_row = mysqli_fetch_assoc($product_result);
                                $product_name = $product_row ? mb_strimwidth($product_row['productName'], 0, 20, '...') : 'Sản phẩm không xác định';
                                $product_image = $product_row ? $product_row['image'] : 'default_image.jpg';

                                $status_text = '';
                                switch ($item['status']) {
                                    case 1:
                                        $status_text = 'Đang xử lý';
                                        break;
                                    case 2:
                                        $status_text = 'Đang lấy hàng';
                                        break;
                                    case 3:
                                        $status_text = 'Đang giao hàng';
                                        break;
                                    default:
                                        $status_text = 'Trạng thái không xác định';
                                }
                                ?>
                                <div class="order-card">
                                    <div class="row">
                                        <div class="col-md-2">
                                            <img src="uploads/<?= $product_image ?>" alt="Product Image" width="80" height="80" class="order-img">
                                        </div>
                                        <div class="col-md-6">
                                            <h5><?= $product_name ?></h5>
                                            <p>Mã đơn hàng: <?= $item['tracking_no'] ?></p>
                                            <p><strong>Giá:</strong> <?= number_format($item['total_price'], 0, ',', '.') ?> VNĐ</p>
                                        </div>
                                        <div class="col-md-2">
                                            <p><strong>Trạng thái:</strong></p>
                                            <p class="status-text"><?= $status_text ?></p>
                                        </div>
                                        <div class="col-md-2">
                                            <a href="view-order.php?t=<?= $item['tracking_no'] ?>" class="btn btn-primary btn-sm">Xem chi tiết</a>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        } else {
                            ?>
                            <div class="text-center">Đơn hàng trống</div>
                            <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Cải thiện giao diện của các liên kết trong thanh điều hướng */
    .breadcrumb-link {
        transition: color 0.3s ease, opacity 0.3s ease; /* Hiệu ứng chuyển màu và mờ */
    }

    .breadcrumb-link:hover {
        color: #ffcc00; /* Màu khi di chuột vào */
        opacity: 0.7; /* Làm mờ chữ khi hover */
        text-decoration: underline; /* Thêm gạch dưới khi hover */
    }

    /* Nếu muốn thêm hiệu ứng cho các chữ không phải là liên kết */
    .breadcrumb .text-white {
        transition: opacity 0.3s ease;
    }

    .breadcrumb .text-white:hover {
        opacity: 0.7;
    }
    .order-card {
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .order-img {
        object-fit: cover;
        border-radius: 5px;
    }

    .status-text {
        font-weight: bold;
        color: #007bff;
    }

    .btn-primary {
        background-color: #007bff;
        border: none;
    }

    .btn-sm {
        padding: 5px 10px;
    }

    .order-card .row {
        display: flex;
        align-items: center;
    }

    .btn-group .btn.active {
        background-color: #007bff;
        color: white;
    }
    /* Căn chỉnh thanh điều hướng để nó luôn trải dài */
    .btn-group {
        display: flex;
        justify-content: space-between; /* Đảm bảo các nút đều cách đều nhau */
        width: 100%; /* Đảm bảo thanh điều hướng chiếm toàn bộ chiều rộng */
    }

    /* Căn chỉnh các nút trong thanh điều hướng */
    .btn-group .btn {
        flex: 1; /* Các nút trong thanh điều hướng chiếm cùng một phần chiều rộng */
        margin-right: 5px; /* Thêm khoảng cách nhỏ giữa các nút */
    }

    /* Đảm bảo phần danh sách đơn hàng không bị chật */
    .row {
        display: flex;
        flex-wrap: wrap; /* Giúp các đơn hàng có thể tự động xuống dòng khi không đủ không gian */
        justify-content: space-between; /* Các đơn hàng cách đều nhau */
    }

    /* Đảm bảo các thẻ card đơn hàng có chiều rộng hợp lý */
    /* Khi màn hình nhỏ, sẽ cho các đơn hàng chiếm toàn bộ chiều rộng */
    @media (max-width: 768px) {
        .order-card {
            flex: 1 1 100%;
        }
    }
</style>
