<?php
include('includes/header.php');
include('../middleware/adminMiddleware.php');
?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <?php
            if (isset($_GET['id'])) {
                $id = $_GET['id'];
                $voucher = getByID("voucher", $id);

                if (mysqli_num_rows($voucher) > 0) {
                    $data = mysqli_fetch_array($voucher);
                    ?>
                    <div class="card">
                        <div class="card-header bg-primary">
                            <h4 class="text-white">Sửa Voucher</h4>
                        </div>
                        <div class="card-body">
                            <form action="code.php" method="POST">
                                <div class="row">
                                    <div class="col-md-12">
                                        <input type="hidden" name="voucher_id" value="<?= $data['id'] ?>">
                                        
                                        <label for="code">Mã Voucher</label>
                                        <input type="text" value="<?= $data['code'] ?>" class="form-control mb-2" name="code" required>
                                        
                                        <label for="discount_percentage">Phần trăm giảm giá</label>
                                        <input type="number" value="<?= $data['discount_percentage'] ?>" class="form-control mb-2" name="discount_percentage" min="0" max="100" placeholder="0 - 100">
                                        
                                        <label for="discount_amount">Số tiền giảm</label>
                                        <input type="number" value="<?= $data['discount_amount'] ?>" class="form-control mb-2" name="discount_amount" min="0">
                                        
                                        <label for="max_discount">Giảm tối đa</label>
                                        <input type="number" value="<?= $data['max_discount'] ?>" class="form-control mb-2" name="max_discount" min="0">
                                        
                                        <label for="min_order_value">Giá trị tối thiểu</label>
                                        <input type="number" value="<?= $data['min_order_value'] ?>" class="form-control mb-2" name="min_order_value" min="0">
                                        
                                        <label for="category_id">Danh mục áp dụng</label>
                                        <select name="category_id" class="form-control mb-2" required>
                                            <option value="">Chọn danh mục</option>
                                            <?php
                                            $categories = getAll("category");
                                            foreach ($categories as $category) {
                                                ?>
                                                <option value="<?= $category['id'] ?>" <?= $data['category_id'] == $category['id'] ? 'selected' : '' ?>>
                                                    <?= $category['name'] ?>
                                                </option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                        
                                        <label for="start_date">Ngày bắt đầu</label>
                                        <input type="date" value="<?= $data['start_date'] ?>" class="form-control mb-2" name="start_date" required>
                                        
                                        <label for="end_date">Ngày kết thúc</label>
                                        <input type="date" value="<?= $data['end_date'] ?>" class="form-control mb-2" name="end_date" required>
                                        <label for="usage_limit">Số lần dùng</label>
                                        <input type="number" value="<?= $data['usage_limit'] ?>" class="form-control mb-2" name="usage_limit" min="0">

                                    </div>

                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-primary" name="edit_voucher_btn">Lưu</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php
                } else {
                    echo "<div class='alert alert-danger'>Voucher không tồn tại!</div>";
                }
            } else {
                echo "<div class='alert alert-danger'>ID không được truyền vào!</div>";
            }
            ?>
        </div>
    </div>
</div>

<?php
include('includes/footer.php');
?>
