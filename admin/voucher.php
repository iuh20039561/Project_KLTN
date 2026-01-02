<?php
include('includes/header.php');
include('../middleware/adminMiddleware.php');
?>
<style>
    .text-truncate {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    table th, table td {
        text-align: center;
        vertical-align: middle;
    }
</style>
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary">
                    <h4 class="text-white">Quản lý Voucher
                        <a href="add-voucher.php" class="btn btn-info float-end">Thêm Voucher</a>
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Bảng có thể cuộn ngang -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm">
                            <thead>
                                <tr>
                                    <th style="width: 10%;">Mã Voucher</th>
                                    <th style="width: 10%;">Phần trăm giảm</th>
                                    <th style="width: 10%;">Số tiền giảm</th>
                                    <th style="width: 10%;">Giảm tối đa</th>
                                    <th style="width: 10%;">Giá trị tối thiểu</th>
                                    <th style="width: 15%;">Danh mục áp dụng</th>
                                    <th style="width: 10%;">Ngày bắt đầu</th>
                                    <th style="width: 10%;">Ngày kết thúc</th>
                                    <th style="width: 10%;">Lượt còn lại</th>
                                    <th style="width: 15%;">Tùy chỉnh</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $vouchers = getAll("voucher");
                                if (mysqli_num_rows($vouchers) > 0) {
                                    foreach ($vouchers as $item) {
                                        ?>
                                        <tr>
                                            <td class="text-truncate" style="max-width: 100px;" title="<?= $item['code'] ?>">
                                                <?= $item['code'] ?>
                                            </td>
                                            <td><?= $item['discount_percentage'] ?>%</td>
                                            <td><?= number_format($item['discount_amount'], 0, ',', '.') ?> VNĐ</td>
                                            <td><?= number_format($item['max_discount'], 0, ',', '.') ?> VNĐ</td>
                                            <td><?= number_format($item['min_order_value'], 0, ',', '.') ?> VNĐ</td>
                                            <td><?= $item['category_id'] ?></td>
                                            <td><?= date('d/m/Y', strtotime($item['start_date'])) ?></td>
                                            <td><?= date('d/m/Y', strtotime($item['end_date'])) ?></td>
                                            <td><?= $item['usage_limit'] ?> lần</td>
                                            <td>
                                                <a href="edit-voucher.php?id=<?= $item['id']; ?>" class="btn btn-primary btn-sm">Sửa</a>
                                                <form action="code.php" method="POST" style="display:inline;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa voucher này?');">
                                                    <input type="hidden" name="voucher_id" value="<?= $item['id'] ?>">
                                                    <button type="submit" class="btn btn-danger btn-sm" name="delete_voucher">Xóa</button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='10'>Không có voucher nào</td></tr>";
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
