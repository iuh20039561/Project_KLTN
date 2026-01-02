<?php
include('includes/header.php');
include('../middleware/adminMiddleware.php');
include('../admin/config/dbcon.php');

// Fetch product names from the database
$product_query = "SELECT prod_id, productName FROM product";
$product_result = $con->query($product_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dự đoán bán hàng</title>
</head>
<body>
    <div class="col-12 center-content">
        <h2 style="text-align:center">Dự đoán bán hàng</h2>
        <form method="post" action="handle_prediction.php" id="prediction-form">
            <div class="mb-3">
                <label for="product-id" class="form-label">Chọn tên sản phẩm:</label>
                <select class="form-control w-50" id="product-id" name="product_id" required>
                    <option value="">Chọn sản phẩm</option>
                    <?php
                    if ($product_result->num_rows > 0) {
                        while ($row = $product_result->fetch_assoc()) {
                            echo "<option value='{$row['prod_id']}'>{$row['productName']}</option>";
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="prediction-month" class="form-label">Chọn tháng dự đoán:</label>
                <select class="form-control w-50" id="prediction-month" name="prediction_month" required>
                    <option value="">Chọn tháng</option>
                    <?php
                    for ($month = 1; $month <= 12; $month++) {
                        echo "<option value='$month'>$month</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="prediction-year" class="form-label">Nhập năm dự đoán:</label>
                <input type="number" class="form-control w-50" id="prediction-year" name="prediction_year" min="2000" max="2100" required>
            </div>
            <button type="submit" class="btn btn-primary" name="predict_btn">Dự đoán</button>
            <button type="button" class="btn btn-secondary" onclick="goBack()">Quay Lại</button>
        </form>
    </div>

    <script>
        function goBack() {
            window.history.back();
        }
    </script>
</body>
</html>

<?php
include('includes/footer.php');
?>
