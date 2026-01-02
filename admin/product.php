<?php
include('includes/header.php');
include('../middleware/adminMiddleware.php');

// Hàm cập nhật lượt truy cập của sản phẩm
//function updateProductViews($productId, $con) {
    // Tăng số lượt truy cập lên 1 cho sản phẩm có ID là $productId
    //$query = "UPDATE interact SET views = views + 1 WHERE prod_id = $productId";
    //mysqli_query($con, $query);
//}
?>

<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
    .product-name {
    white-space: nowrap;        /* Không cho phép xuống dòng */
    overflow: hidden;           /* Ẩn nội dung bị tràn */
    text-overflow: ellipsis;    /* Thêm dấu ba chấm khi nội dung quá dài */
    max-width: 200px;           /* Đặt giới hạn chiều rộng cho tên sản phẩm */
    display: inline-block;      /* Đảm bảo nội dung không vượt quá chiều rộng */
    vertical-align: middle;     /* Giữ nội dung căn giữa theo chiều dọc */
}

</style>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary">
                    <h4 class="text-white">Sản phẩm
                    <a href="add-product.php" class="btn btn-info float-end">Thêm sản phẩm</a>
                    </h4>
                </div>
                <div class="card-body" id="product_table">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Tên sản phẩm</th>
                                    <th>Hình ảnh</th>
                                    <th>Giá (VNĐ)</th>
                                    <th>Số lượng</th>
                                    <th>Tùy chỉnh</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $product = getAll("product");
                                if (mysqli_num_rows($product) > 0) {
                                    foreach ($product as $item) {
                                        ?>
                                        <tr>
                                            <td class="product-name"><?= $item['productName'] ?></td>
                                            <td><img src="../uploads/<?= $item['image'] ?>" width="50px" height="50px" alt="<?= $item['productName'] ?>"></td>
                                            <td><?= number_format($item['price'], 0, ',', '.') ?></td>
                                            <td><?= $item['quantity'] ?></td>
                                            <td>
                                                <a href="edit-product.php?id=<?= $item['id']; ?>" class="btn btn-primary">Sửa</a>
                                                <form action="process.php" method="POST" style="display:inline;">
                                                    <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                                    <button type="submit" class="btn btn-danger" name="delete_product_btn">Xóa</button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='6'>Không có danh mục</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php
include('includes/footer.php');
?>
