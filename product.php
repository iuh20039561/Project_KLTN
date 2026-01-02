<style>
    .card {
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.3s, box-shadow 0.3s;
        border: none;
        border-radius: 10px;
        overflow: hidden;
        background-color: white;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .card img {
        height: 150px; /* Giảm chiều cao ảnh */
    }

    .card-body {
        padding: 15px;
        display: flex;
        flex-direction: column;
        justify-content: space-between; /* Ensures button is at the bottom */
    }

    .card-title {
        font-size: 1.1rem;
        font-weight: bold;
        margin: 10px 0 5px;
        color: #333;
    }

    .card-price {
        font-size: 1rem;
        color: #28a745;
        font-weight: bold;
        margin: 10px 0;
    }

    .btn-primary {
        background-color: #007bff;
        color: white;
        border: none;
        padding: 10px;
        border-radius: 5px;
        text-align: center;
        transition: background-color 0.3s;
    }

    .btn-primary:hover {
        background-color: #0056b3;
    }

    .col-custom {
        flex: 0 0 20%; /* Giảm kích thước mỗi cột xuống 5 cột trên màn hình lớn */
        max-width: 20%;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .col-custom {
            flex: 0 0 50%; /* Vẫn giữ 2 cột trên màn hình nhỏ */
            max-width: 50%;
        }
        .sidebar {
            margin-bottom: 20px;
        }
    }

    @media (max-width: 768px) {
        .sidebar {
            position: static; /* Trở về vị trí bình thường trên màn hình nhỏ */
            margin-bottom: 20px; /* Tạo khoảng cách giữa sidebar và nội dung */
        }
    }

    /* Underline */
    .underline {
        display: block;
        width: 50px;
        height: 2px;
        background: #dc3545;
        margin: 10px auto;
    }

    /* Section styles */
    .section-title {
        text-align: center;
        margin-bottom: 20px;
    }

    /* Animated title styles */
    .animated-title {
        font-size: 2rem;
        font-weight: bold;
        color: #dc3545;
        display: inline-block;
    }
    /* Đảm bảo sidebar không tràn qua header và footer */
    .sidebar {
        position: sticky;
        top: 200px;
        z-index: 10;
        background-color: #fff;
        padding: 15px;
        margin-left: -10px; /* Lùi sát thêm về bên trái */
        box-shadow: none; /* Loại bỏ hiệu ứng đổ bóng */
        border: none; /* Loại bỏ khung viền */
    }

    .sidebar ul {
        list-style-type: none;
        padding-left: 0; /* Đảm bảo danh sách sát trái */
        margin: 0;
    }

    .sidebar ul li {
        margin: 10px 0;
    }

    .sidebar ul li a {
        text-decoration: none;
        color: #333;
        font-size: 18px;
        display: flex;
        align-items: center;
        padding: 10px;
        transition: all 0.3s ease;
        font-weight: bold;
    }

    .sidebar ul li a:hover {
        background-color: #007bff;
        color: #fff;
        transform: scale(1.05);
        border-radius: 10px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
    }

    .category-image {
        width: 30px;
        height: auto;
        margin-right: 10px;
    }

    .content {
        margin-left: 0; /* Không cần margin nếu dùng Bootstrap */
        padding: 15px;
    }
    body {
        font-family: Arial, sans-serif;
        background-color: #f9f9f9;
        color: #333;
    }
    body, .card-title, .btn-primary, .section-title, .sidebar ul li a {
        font-family: 'Roboto', Arial, sans-serif;
    }
    .owl-carousel .item {
        width: 100%;
        margin-right: 0;
        padding: 0 5px;
    }
</style>
<?php
// session_start();

include('function/userfunctions.php');
include('includes/header.php');



if (isset($_GET['category'])) {
    $category_id = $_GET['category'];

    // echo $category_id;
// $product_get_cid = getID('product',$category_id);
// $product_get_cid_run = mysqli_fetch_array($product_get_cid);
//lấy tên cho thằng dưới
    $category_name = getID('category', $category_id);
    $category_name_run = mysqli_fetch_array($category_name);


    if ($category_name_run) {
        ?>

            <div class="py-3 bg-primary">
                <div class="container">
                    <h6 class="text-white">
                        <a class="text-white" href="index.php">Home</a> /
                        <span><?= htmlspecialchars($category_name_run['name']) ?></span>
                    </h6>
                </div>
            </div>
            <div class="container py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3">
            <div class="sidebar">
                <h4>Danh Mục</h4>
                <ul>
                    <?php
                    $categories = getAll('category');
                    if (mysqli_num_rows($categories) > 0) {
                        foreach ($categories as $item) {
                            ?>
                            <li>
                                <a href="product.php?category=<?= $item['id'] ?>">
                                    <img src="uploads/<?= $item['image'] ?>" alt="<?= $item['name']; ?>" class="category-image">
                                    <?= $item['name']; ?>
                                </a>
                            </li>
                            <?php
                        }
                    } else {
                        echo "<li>Không có danh mục nào</li>";
                    }
                    ?>
                </ul>
            </div>
        </div>
        
        <!-- Products -->
        <div class="col-md-9">
            <h1 class="text-center text-uppercase"><?= htmlspecialchars($category_name_run['name']) ?></h1>
            <hr>
            <div class="row">
                <?php
                $product = getProductbyCid('product', $category_id);
                if (mysqli_num_rows($product) > 0) {
                    foreach ($product as $item) {
                        ?>
                        <div class="col-md-4 mb-4 col-custom">
                            <div class="card category-card h-100">
                                <a href="product-view.php?productid=<?= $item['id'] ?>">
                                    <img src="uploads/<?= $item['image'] ?>" alt="<?= $item['productName']; ?>" class="card-img-top">
                                    <div class="card-body">
                                        <h5 class="card-title"><?= $item['productName']; ?></h5>
                                        <p class="card-price"><?= number_format($item['price'], 0, ',', '.') . ' VNĐ'; ?></p>
                                        <div class="mt-auto">
                                            <a href="product-view.php?productid=<?= $item['id'] ?>" class="btn btn-primary w-100">Xem chi tiết</a>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    ?>
                    <div class="text-center" style="height: 100vh;">
                        <h4 class="text-info fs-2 fw-bold">Danh mục không có sản phẩm!</h4>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </div>
</div>

        <?php

    } else {
        echo "Đừng có phá dùm";
    }
} else {
    echo "Danh mục không có id đó đừng có cố chấp!";
}

include('includes/footer.php'); ?>