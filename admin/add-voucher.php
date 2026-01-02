<?php
include('includes/header.php');
include('../middleware/adminMiddleware.php');
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Card tạo mã voucher -->
            <div class="card mb-3">
                <div class="card-header bg-primary">
                    <h4 class="text-white">Tạo Mã Voucher</h4>
                </div>
                <div class="card-body">
                    <form action="process.php" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="code">Mã Voucher:</label>
                                <input type="text" id="code" name="code" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="discount_percentage">Phần Trăm Giảm Giá:</label>
                                <input type="number" id="discount_percentage" name="discount_percentage" class="form-control" step="0.01">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="discount_amount">Số Tiền Giảm Giá:</label>
                                <input type="number" id="discount_amount" name="discount_amount" class="form-control" step="0.01">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="max_discount">Giảm Giá Tối Đa:</label>
                                <input type="number" id="max_discount" name="max_discount" class="form-control" step="0.01">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="min_order_value">Giá Trị Đơn Hàng Tối Thiểu:</label>
                                <input type="number" id="min_order_value" name="min_order_value" class="form-control" step="0.01">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="start_date">Ngày Bắt Đầu:</label>
                                <input type="date" id="start_date" name="start_date" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="end_date">Ngày Kết Thúc:</label>
                                <input type="date" id="end_date" name="end_date" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="category_id">ID Danh Mục Áp Dụng:</label>
                                <input type="number" id="category_id" name="category_id" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="usage_limit">Giới Hạn Sử Dụng:</label>
                                <input type="number" id="usage_limit" name="usage_limit" class="form-control" value="1">
                            </div>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Tạo Voucher</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include('includes/footer.php');
?>
