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
            <a class="text-white" href="my-orders5.php">Đơn Đã Hủy</a>
        </h6>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <h3 class="text-center">Đơn hàng đã hủy và đổi trả</h3>
        <div class="row">
            <div class="col-md-12">
                <div class="card card-body shadow">
                    <div id="message"></div>
                    <div class="row">
                        <?php
                        $orders = getOrders5();  // Lấy các đơn hàng có status = 5, 9, hoặc 10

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

                                // Set status text and color based on status
                                $status_text = '';
                                $status_class = '';
                                switch ($item['status']) {
                                    case 5:
                                        $status_text = 'Đã hủy';
                                        $status_class = 'text-danger';
                                        break;
                                    case 9:
                                        $status_text = 'Đã xác nhận đổi';
                                        $status_class = 'text-success';
                                        break;
                                    case 10:
                                        $status_text = 'Đã xác nhận trả';
                                        $status_class = 'text-info';
                                        break;
                                    default:
                                        $status_text = 'Trạng thái không xác định';
                                        $status_class = 'text-warning';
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
                                            <p class="<?= $status_class ?>"><?= $status_text ?></p>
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
</style>