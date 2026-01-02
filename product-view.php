<?php
// session_start();
include('function/userfunctions.php');
include('includes/header.php');



if (isset($_GET['productid'])) {

    $product_id = $_GET['productid'];
    $product_data = getPID('product', $product_id);
    $product = mysqli_fetch_array($product_data);
    
        ?>

        <div class="py-3 bg-primary">
            <div class="container">
                <h6 class="text-white">
                    <a class="text-white" href="index.php">
                        Home /
                    </a>
                    <?= $product['productName'] ?>



                </h6>
            </div>
        </div>
        <div id="message" class="message"></div>
        <div class="py-4 bg-light">
            <div class="container product_data mt-3">
                <div class="row">
                    <div class="col-md-4">
                        <div class="shadow">
                            <img src="uploads/<?= $product['image'] ?>" alt="" class="w-100">
                        </div>

                    </div>
                    <div class="col-md-8 ">
                        <h4 style="font-weight: bold; position: relative; ">
                            <?= $product['productName'] ?>

                        </h4>
                        <h4 class=" text-danger mt-3" style="font-weight: bold; ">

                            <?= number_format($product['price'], 0, ',', '.') ?>

                            VNĐ

                        </h4>
                        <div class="row">
                            <div class="col-md-4">

                                <div class="input-group mb-3 " style="width:130px">
                                    <button class="input-group-text tru_btn">-</button>
                                    <input type="text" class="form-control text-center input-qty bg-white" value="1" disabled>
                                    <button class="input-group-text cong_btn">+</button>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-md-4">
                                <button class="btn btn-primary px-4 AddtoCartbtn" value="<?= $product['id'] ?>"> <i
                                        class="fa fa-shopping-cart me-2"> Thêm giỏ
                                        hàng</i></button>
                            </div>
                            <div class="col-md-6">
                                <button href="textww.php" name="AddtoWishlist" class="btn btn-danger px-4 AddtoWishlist" value="<?= $product['id'] ?>"> <i
                                        class="fa fa-heart me-2"> Sản phẩm yêu
                                        thích</i></button>
                            </div>
                        </div>
                        <hr>
                        <div>
                            <h4 class="fw-bold">Chi tiết sản phẩm</h4>
                            <h6 style="word-wrap: break-word; overflow-wrap: break-word;width: 60ch; ">
                                <?= $product['product_desc'] ?>
                            </h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php
} else {
    echo "Bị lỗi rồi!";
}


include('includes/footer.php'); ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        $('#likeBtn').click(function() {
            var product_id = $(this).val();
            $.ajax({
                url: '', // Gửi yêu cầu đến cùng trang
                type: 'POST',
                data: {
                    action: 'like',
                    product_id: product_id
                },
                success: function(response) {
                    if (response == "success") {
                        alert('Đã thêm vào sản phẩm yêu thích!');
                    } else if (response == "error") {
                        alert('Có lỗi xảy ra, vui lòng thử lại!');
                    } else {
                        alert('Yêu cầu không hợp lệ!');
                    }
                }
            });
        });
    });
</script>