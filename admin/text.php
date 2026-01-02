<?php
include('includes/header.php');
include('../middleware/adminMiddleware.php');
include('../admin/config/dbcon.php');

// Biến để lưu thông báo lỗi (nếu có)
$error = "";

// Xử lý khi form được gửi đi
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Kiểm tra xem ID sản phẩm có được nhập vào không
    if (empty($_POST["product_id"])) {
        $error = "Vui lòng nhập ID sản phẩm";
    } else {
        // Lấy ID sản phẩm từ form và tránh SQL injection
        $product_id = intval($_POST['product_id']);

        // Truy vấn để lấy thông tin của sản phẩm được chọn
        $sql = "SELECT order_items.prod_id, product.productName, product.quantity, product.price, SUM(order_items.qty) AS total, MONTH(order_items.created_at) AS Month, product.views 
                FROM product 
                JOIN order_items ON product.id = order_items.prod_id 
                WHERE product.id = ? 
                GROUP BY order_items.prod_id";
        
        $stmt = $con->prepare($sql);
        $stmt->bind_param('i', $product_id);
        $stmt->execute();
        $result = $stmt->get_result();

        // Kiểm tra xem có kết quả trả về hay không
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $_SESSION['report'] = $row;
        } else {
            $error = "Không tìm thấy sản phẩm với ID này";
        }
        $stmt->close();
    }
}

if (isset($_POST["report_btn"])) {
    // Kiểm tra xem có dữ liệu sản phẩm đã được tìm kiếm hay không
    if (!empty($_SESSION['report'])) {
        $row = $_SESSION['report'];
        $productName = $row["productName"];
        $quantity = $row["quantity"];
        $total_sales = $row["total"];
        $price = $row["price"];
        $time_sales = $row["Month"];
        $prod_id = $row["prod_id"];

        // Chuẩn bị câu lệnh SQL để thêm dữ liệu vào bảng sales_report
        $report_sql = "INSERT INTO sales_report (productName, quantity, total_sales, price, time_sales, prod_id) 
                      VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $con->prepare($report_sql);
        $stmt->bind_param('siidis', $productName, $quantity, $total_sales, $price, $time_sales, $prod_id);

        if ($stmt->execute() === TRUE) {
            echo "Báo cáo đã được tạo thành công";
        } else {
            echo "Lỗi: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Không có thông tin sản phẩm để tạo báo cáo";
    }
}
$con->close();
?>

<form method="post" id="report-form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    Nhập ID sản phẩm: <input type="text" name="product_id">
    <input type="submit" name="submit" value="Tìm kiếm">
</form>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="col-12 center-content">
        <h2 style="text-align:center">Báo cáo bán hàng</h2>
        <form id="report-form" style="margin-left:370px" onsubmit="return validateForm()" method="post">
            <div class="mb-3">
                <label for="product-name" class="form-label">Tên sản phẩm:</label>
                <input type="text" class="form-control w-50" id="product-name" name="product-name" value="<?php echo isset($row['productName']) ? $row['productName'] : ''; ?>" disabled>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Giá:</label>
                <input type="number" class="form-control w-50" id="price" name="price" value="<?php echo isset($row['price']) ? $row['price'] : ''; ?>" disabled>
            </div>
            <div class="mb-3">
                <label for="quantity-sold" class="form-label">Số lượng đã bán:</label>
                <input type="number" class="form-control w-50" id="quantity-sold" name="quantity-sold" value="<?php echo isset($row['total']) ? $row['total'] : ''; ?>" disabled>
            </div>
            <div class="mb-3">
                <label for="quantity-in-stock" class="form-label">Số lượng tồn kho:</label>
                <input type="number" class="form-control w-50" id="quantity-in-stock" name="quantity-in-stock" value="<?php echo isset($row['quantity']) ? $row['quantity'] : ''; ?>" disabled>
            </div>
            <div class="mb-3">
                <label for="quantity-in-stock" class="form-label">Số lượt truy cập:</label>
                <input type="number" class="form-control w-50" id="quantity-in-stock" name="quantity-in-stock" value="<?php echo isset($row['views']) ? $row['views'] : ''; ?>" disabled>
            </div>
            <button type="submit" class="btn btn-primary" name="report_btn">Báo cáo</button>
            <button type="button" class="btn btn-primary" name="quaylai" onclick="goBack()">Quay Lại</button>
        </form>
    </div>

<script>
    function validateForm() {
        var productName = document.getElementById("product-name").value;
        var price = document.getElementById("price").value;
        var quantitySold = document.getElementById("quantity-sold").value;
        var quantityInStock = document.getElementById("quantity-in-stock").value;

        if (productName == "" || price == "" || quantitySold == "" || quantityInStock == "") {
            alert("Vui lòng điền đầy đủ thông tin sản phẩm để tạo báo cáo");
            return false;
        }
    }

    function goBack() {
        window.history.back();
    }
</script>

</body>
</html>

<?php
// Hiển thị thông báo lỗi (nếu có)
if (!empty($error)) {
    echo "<p>$error</p>";
}

include('includes/footer.php');
?>
