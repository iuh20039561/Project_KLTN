<?php
session_start();
include('admin/config/dbcon.php');
include('includes/header.php');
include('includes/slider.php');

// Kiểm tra kết nối
if ($con->connect_error) {
    die("Kết nối cơ sở dữ liệu thất bại: " . $con->connect_error);
}

// Xử lý từ khóa tìm kiếm
if (isset($_GET['query'])) {
    $searchQuery = $_GET['query'];

    // Truy vấn CSDL an toàn
    $stmt = $con->prepare("SELECT * FROM product WHERE productName LIKE ?");
    $likeQuery = "%$searchQuery%";
    $stmt->bind_param("s", $likeQuery);
    $stmt->execute();
    $result = $stmt->get_result();
    $searchResults = $result->fetch_all(MYSQLI_ASSOC);

} else {
    header("Location: index.php");
    exit();
}
?>

<body>
    <div class="container">
        <h1 class="mt-4">Kết quả tìm kiếm cho "<?php echo htmlspecialchars($searchQuery); ?>"</h1>

        <div class="row mt-4">
            <?php
            if (!empty($searchResults)) {
                foreach ($searchResults as $item) {
            ?>
                    <div class="col-md-3 mb-2">
                        <a href="product-view.php?productid=<?= $item['id'] ?>">
                            <div class="card shadow category-card">
                                <div class="card-body">
                                    <img src="uploads/<?= htmlspecialchars($item['image']) ?>" alt="" class="w-100" style='height: 160px;'>
                                    <h4><?= htmlspecialchars($item['productName']); ?></h4>
                                </div>
                            </div>
                        </a>
                    </div>
            <?php
                }
            } else {
                echo "<p class='mt-4'>Không tìm thấy sản phẩm nào.</p>";
            }
            ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

<?php include('includes/footer.php'); ?>
