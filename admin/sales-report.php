<?php
include('includes/header.php');
include('../middleware/adminMiddleware.php');
include('../admin/config/dbcon.php');

// Truy vấn để lấy thông tin từ bảng operation, users và status
$query = "SELECT op.id,     op.order_id, op.user_id, op.timestamp, s.name_status, u.id_user, u.name as user_name
          FROM operation op
          JOIN users u ON op.user_id = u.id_user
          JOIN status s ON op.status_id = s.id
          ORDER BY op.timestamp DESC"; // Sắp xếp theo thời gian sửa đổi mới nhất

$result = mysqli_query($con, $query);
?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary">
                    <span class="text-white fs-3">Danh sách đơn hàng đã sửa</span>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Order ID</th>
                                <th>User ID</th>
                                <th>Tên người thay đổi</th>
                                <th>Thời gian sửa đổi</th>
                                <th>Trạng thái </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                    <tr>
                                    <td><?= $row['id'] ?></td>
                                        <td><?= $row['order_id'] ?></td>
                                        <td><?= $row['user_id'] ?></td>
                                        <td><?= $row['user_name'] ?></td> <!-- Hiển thị tên người dùng -->
                                        <td><?= date('d-m-Y H:i:s', strtotime($row['timestamp'])) ?></td>
                                        <td><?= $row['name_status'] ?></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo '<tr><td colspan="5" class="text-center">Không có đơn hàng nào đã sửa.</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); // Kết nối footer ?>

