<?php
// session_start();
include('function/userfunctions.php');
include('includes/header.php');

include('authenticate.php');

// include('function/handlecart.php') ?>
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
    }
    .btn-danger {
        background-color: #dc3545;
        color: white;
        border: none;
        padding: 5px 10px;
        border-radius: 5px;
        transition: background-color 0.3s;
    }

    .btn-danger:hover {
        background-color: #bd2130;
    }
    .d-flex {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .btn-sm {
        padding: 5px 10px;
        font-size: 0.875rem;
    }

</style>
<div class="py-3 bg-primary">
    <div class="container">
        <h6 class="text-white">
            <a class="text-white" href="index.php">Home</a> /
            <a class="text-white" href="wishlist.php">Yêu thích</a>
        </h6>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <div class="col-md-12 text-center mb-4">
            <h4 class="text-uppercase fw-bold">Sản phẩm yêu thích của bạn</h4>
            <div id="message" class="message"></div>
        </div>

        <div class="row" id="wishlist">
            <?php
            $wishlist = getWishlistItems();
            if (mysqli_num_rows($wishlist) > 0) {
                foreach ($wishlist as $item) { ?>
                    <div class="col-md-3 mb-4 col-custom">
                        <div class="card category-card h-100">
                            <a href="product-view.php?productid=<?= $item['id'] ?>">
                                <img src="uploads/<?= $item['image'] ?>" alt="<?= $item['productName']; ?>" class="card-img-top">
                            </a>
                            <div class="card-body">
                                <h5 class="card-title"><?= $item['productName']; ?></h5>
                                <p class="card-price"><?= number_format($item['price'], 0, ',', '.') . ' VNĐ'; ?></p>
                                <div class="d-flex justify-content-between">
                                    <a href="product-view.php?productid=<?= $item['id'] ?>" class="btn btn-primary btn-sm">Xem chi tiết</a>
                                    <!-- Di chuyển nút xóa sản phẩm xuống đây -->
                                    <form action="delete-product.php" method="POST" class="d-inline">
                                        <input type="hidden" name="product_id" value="<?= $item['id']; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php }
            } else { ?>
                <div class="col-12 text-center" style="height: 100vh;">
                    <h4 class="text-info fw-bold">Danh mục không có sản phẩm yêu thích!</h4>
                </div>
            <?php } ?>
        </div>
    </div>
</div>


<?php include('includes/footer.php'); ?>