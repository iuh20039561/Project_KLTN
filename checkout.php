<?php

include('function/userfunctions.php');
include('includes/header.php');
include('authenticate.php');
unset($_SESSION['discount_code']);
unset($_SESSION['discount_amount']);
unset($_SESSION['total_price']);

$cartItems = getCartItems();
if (mysqli_num_rows($cartItems) == 0) {
    header('Location: index.php');
}

$catIds = [];
foreach ($cartItems as $item) {
    $catIds[] = $item['catid'];
}
$catIds = implode(',', $catIds);

if (isset($_POST['apply_discount'])) {
    $discountCode = mysqli_real_escape_string($con, $_POST['discount_code']);
    $cartItems = getCartItems(); // Lấy giỏ hàng hiện tại
    // Thêm phần kiểm tra nếu $cartItems không rỗng
    if (!empty($cartItems)) {
        $message = applyDiscount($discountCode, $cartItems); // Gọi hàm xử lý mã giảm giá
    } else {
        $message = "Giỏ hàng của bạn đang rỗng.";
    }
}


// include('function/handlecart.php') ?>

<div class="py-3 bg-primary">
    <div class="container">
        <h6 class="text-white">
            <a class="text-white" href="index.php">Home /</a>
            <a class="text-white" href="cart.php">Thanh Toán</a>
        </h6>
    </div>
</div>

<div class="py-5">
    <div class="container">
        <div class="card">
            <div class="card-body">
                <form action="function/placeorder.php" method="POST">
                    <div id="message"></div>
                    <div class="row">
                        <div class="col-md-7">
                            <h5>Vận chuyển</h5>
                            <hr>
                            <div class="row">
                                <!-- Các trường nhập liệu -->
                                <div class="col-md-12 mb-3">
                                    <label class="fw-bold">Họ và tên</label>
                                    <input type="text" name="name" id="name" required placeholder="Nhập tên..." class="form-control">
                                    <small class="text-danger name"></small>
                                </div>
                                <div class="col-md-7 mb-3">
                                    <label class="fw-bold">Email</label>
                                    <input type="email" name="email" id="email" required placeholder="Nhập email..." class="form-control">
                                    <small class="text-danger email"></small>
                                </div>
                                <div class="col-md-5 mb-3">
                                    <label class="fw-bold">Số điện thoại</label>
                                    <input type="number" name="phone" id="phone" required placeholder="Nhập SĐT..." class="form-control">
                                    <small class="text-danger phone"></small>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="fw-bold">Địa chỉ</label>
                                    <textarea name="address" id="address" rows="6" required placeholder="Nhập địa chỉ..." class="form-control"></textarea>
                                    <small class="text-danger address"></small>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="fw-bold">Hình thức vận chuyển:</label>
                                    <select class="form-select" name="shipping" id="shippingSelect">
                                        <option selected>Chọn đơn vị vận chuyển</option>
                                        <?php
                                        $shipping = getAll("shipping_unit");
                                        if (mysqli_num_rows($shipping) > 0) {
                                            foreach ($shipping as $item) {
                                                echo '<option value="'.$item['price'].'">'.$item['name_ship'].'</option>';
                                            }
                                        } else {
                                            echo "Đơn vị vận chuyển trống";
                                        }
                                        ?>
                                    </select>
                                    <small class="text-danger shipping"></small>
                                </div>  
                                
                            </div>
                        </div>
                        <div class="col-md-5">
                            <h5>Sản phẩm mua</h5>
                            <hr>
                            <div class="row">
                                <div class="col-md-2"><label style="font-weight: bold;">Ảnh</label></div>
                                <div class="col-md-5"><label style="font-weight: bold;">Tên</label></div>
                                <div class="col-md-2"><label style="font-weight: bold;">SL</label></div>
                                <div class="col-md-3"><label style="font-weight: bold;">Giá</label></div>
                            </div>
                            
                            <?php
                            $items = getCartItems();
                            $shippingCost = isset($_POST['shipping']) ? (float)$_POST['shipping'] : 0;
                            $discountCode = isset($_SESSION['discount_code']) ? $_SESSION['discount_code'] : '';
                            $grandTotal = 0;

                            foreach ($items as $citem) {
                                $discountAmount = isset($_SESSION['discount_amount']) ? $_SESSION['discount_amount'] : 0;
                                $grandTotal += $citem['price'] * $citem['prod_qty'];
                                ?>
                                <div class="card product_data shadow mb-2">
                                    <div class="row align-items-center mt-3">
                                        <div class="col-md-2"><img src="uploads/<?= $citem['image'] ?>" width="40" height="50" style="margin-left : 1rem;"></div>
                                        <div class="col-md-5"><?= $citem['productName'] ?></div>
                                        <div class="col-md-2">X <?= $citem['prod_qty'] ?></div>
                                        <div class="col-md-3"><?= number_format($citem['price'], 0, ',', '.') ?></div>
                                    </div>
                                </div>
                            <?php } ?>

                            <h5 style="font-weight: bold;">Phí vận chuyển: 
                            <span id="selectedShipping" class="float-end"><?= number_format($shippingCost, 0, ',', '.') ?> VNĐ</span>
                        </h5>
                        <h5 style="font-weight: bold;">Giá đã giảm: 
                            <span class="float-end"><?= number_format(isset($_SESSION['discount_amount']) ? $_SESSION['discount_amount'] : 0, 0, ',', '.') ?> VNĐ</span>
                        </h5>
                        <h5 style="font-weight: bold;">Tổng giá: 
                            <span class="float-end" id="totalPrice">
                                <?= number_format($grandTotal + $shippingCost - (isset($_SESSION['discount_amount']) ? $_SESSION['discount_amount'] : 0), 0, ',', '.') ?> VNĐ
                            </span>
                        </h5>
                        <div class="">
                            <h5>Thông tin giảm giá</h5>
                            <p>Mã giảm giá: <?= isset($_SESSION['discount_code']) ? $_SESSION['discount_code'] : 'Không có' ?></p>
                            <p>Số tiền giảm: <?= number_format(isset($_SESSION['discount_amount']) ? $_SESSION['discount_amount'] : 0, 0, ',', '.') ?> VNĐ</p>
                            <p> giá trị giảm: <?= number_format(isset($_SESSION['discount_percentage']) ? $_SESSION['discount_percentage'] : 0, 0, ',', '.') ?> %</p>
                        </div>
                        <div class="">
                            <input type="hidden" value="Thanh toán khi nhận hàng" name="payment_mode">
                            <button type="submit" name="placeOrderBtn" class="btn btn-outline-info w-100 fw-bold">Thanh toán khi nhận hàng</button>
                            <div id="paypal-button-container" class="mt-2"></div>

                            <!-- Nút thanh toán VNPay -->
                            <button type="button" class="btn btn-outline-danger w-100 fw-bold mt-2" id="vnpay-button">Thanh toán bằng VNPay</button>
                        </div>
                        </div>
                    </div>
                </form>
                <form action="" method="POST">
                <div class="mt-4">
                    <h5>Nhập mã giảm giá </h5>
                    <div class="input-group" style="width:300px;">
                        <input type="text" class="form-control" placeholder="Mã giảm giá" name="discount_code" required>
                        <button type="submit" name="apply_discount">Áp dụng</button>
                    </div>
                    <div class="mt-2">
                        <?php if (isset($message)) echo $message; ?>
                    </div>
                </div>
            </form>
            </div>
        </div>
    </div>
</div>


<script>
 document.addEventListener('DOMContentLoaded', function () {
    var shippingSelect = document.getElementById('shippingSelect');
    var selectedShippingSpan = document.getElementById('selectedShipping');
    var totalPriceElement = document.getElementById('totalPrice');
    var initialGrandTotal = <?= $grandTotal ?>; // Tổng giá của giỏ hàng
    var discountAmount = <?= isset($_SESSION['discount_amount']) ? $_SESSION['discount_amount'] : 0; ?>;

    shippingSelect.addEventListener('change', function () {
        var selectedShippingPrice = parseFloat(shippingSelect.value) || 0;
        var newTotalPrice = initialGrandTotal + selectedShippingPrice - discountAmount;

        if (selectedShippingPrice) {
            selectedShippingSpan.textContent = numberWithCommas(selectedShippingPrice) + ' VNĐ';
        } else {
            selectedShippingSpan.textContent = "Chưa chọn";
        }

        totalPriceElement.textContent = numberWithCommas(newTotalPrice) + ' VNĐ';

        // Gửi giá trị tổng tiền về server qua AJAX
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "update_total_price.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.send("total_price=" + newTotalPrice);

        // Cập nhật giá trị tổng tiền vào session
        <?php $_SESSION['total_price'] = " + newTotalPrice + "; ?>
    });
});

function numberWithCommas(x) {
    return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

</script>

<?php include('includes/footer.php'); ?>
<script>
document.getElementById('vnpay-button').addEventListener('click', function () {
    // Trước khi chuyển hướng, lưu thông tin vào session
    <?php
    $_SESSION['total_price'] = $grandTotal + $shippingCost - (isset($_SESSION['discount_amount']) ? $_SESSION['discount_amount'] : 0);
    $_SESSION['shipping_cost'] = $shippingCost;
    $_SESSION['cart_items'] = $cartItems;
    $_SESSION['discount_code'] = isset($_SESSION['discount_code']) ? $_SESSION['discount_code'] : '';
    $_SESSION['discount_amount'] = isset($_SESSION['discount_amount']) ? $_SESSION['discount_amount'] : 0;
    $_SESSION['discount_percentage'] = isset($_SESSION['discount_percentage']) ? $_SESSION['discount_percentage'] : 0;
    ?>
    // Chuyển hướng tới trang xử lý thanh toán VNPay
    window.location.href = "function/vnpay_payment.php";
});
</script>