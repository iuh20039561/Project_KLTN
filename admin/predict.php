<?php
include('includes/header.php');
include('../middleware/adminMiddleware.php');
include('../admin/config/dbcon.php');

// Fetch product names from the database
$query = "SELECT id, productName FROM product";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dự đoán sản phẩm</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f9fafb;
            font-family: Arial, sans-serif;
        }
        .container {
            margin-top: 50px;
        }
        .form-container {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }
        .form-title {
            text-align: center;
            font-size: 24px;
            color: #007bff;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .table-container {
            margin-top: 30px;
        }
        .table th {
            background-color: #007bff;
            color: white;
        }
        .table, th, td {
            border: 1px solid #ddd;
            border-collapse: collapse;
            text-align: center;
            padding: 8px;
        }
        .table-container h3 {
            color: #007bff;
            margin-bottom: 15px;
        }
        .chart-container {
            text-align: center;
            margin-top: 30px;
        }
        .btn-primary {
            width: 100%;
            font-size: 16px;
        }
        .btn-back {
            margin-top: 20px;
            display: block;
            text-align: center;
        }
        .btn-back a {
            color: #fff;
            background-color: #6c757d;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
        }
        .btn-back a:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Form Section -->
        <div class="form-container">
            <h1 class="form-title">Dự đoán số lượng sản phẩm</h1>
            <form method="post">
                <div class="mb-3">
                    <label for="product_id" class="form-label">Chọn sản phẩm:</label>
                    <select class="form-select" name="product_id" id="product_id" required>
                        <option value="">Chọn sản phẩm</option>
                        <?php
                        // Hiển thị sản phẩm từ cơ sở dữ liệu
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<option value='" . $row['id'] . "'>" . $row['productName'] . "</option>";
                            }
                        } else {
                            echo "<option value=''>Không có sản phẩm nào</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="forecast_months" class="form-label">Số tháng muốn dự đoán:</label>
                    <input type="number" id="forecast_months" name="forecast_months" class="form-control" min="1" required>
                </div>
                <button type="submit" class="btn btn-primary">Dự đoán</button>
            </form>
        </div>

    <?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Start the Python server if it's not already running
    exec("nohup python /path/to/your/app.py > /dev/null 2>&1 &");

    // API URL
    $apiUrl = "http://localhost:3333/api/SARIMAX/";

    // Get data from form
    $product_id = intval($_POST['product_id']);
    $forecast_months = intval($_POST['forecast_months']);
    $current_date = "12-2023"; // Updated current date to December 2023 in MM-YYYY format

    // Fetch product name from the database
    $productName = "Unknown Product"; // Default value in case the query fails
    $productQuery = "SELECT productName FROM product WHERE id = $product_id";
    $productResult = mysqli_query($con, $productQuery);
    if ($productResult && mysqli_num_rows($productResult) > 0) {
        $productRow = mysqli_fetch_assoc($productResult);
        $productName = $productRow['productName'];
    }

    // Data to send
    $data = [
        "product_id" => strval($product_id),
        "current_date" => $current_date,
        "forecast_months" => $forecast_months
    ];

    // Initialize cURL
    $ch = curl_init($apiUrl);

    // Set cURL options
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
    ]);

    // Send request and receive response
    $response = curl_exec($ch);

    // Check for cURL errors
    if (curl_errno($ch)) {
        echo 'Error: ' . curl_error($ch);
    } else {
        // Display forecast results and chart image
        $result = json_decode($response, true);
        echo "<div class='table-container'>";
        echo "<h2>Sản phẩm dự đoán: " . htmlspecialchars($productName) . "</h2>";

        if (isset($result)) {
            $forecastData = json_decode($result, true);
            echo "<h3>Kết quả dự đoán:</h3>";
            echo "<table class='table'>";
            echo "<tr><th>Tháng dự đoán</th><th>Số lượng cần nhập kho</th></tr>";

            foreach ($forecastData as $date => $value) {
                // Convert the date to MM-YYYY format
                $formattedDate = date("m-Y", strtotime($date));
                echo "<tr><td>" . htmlspecialchars($formattedDate) . "</td><td>" . round($value) . "</td></tr>";
            }

            echo "</table>";
        } else {
            echo "<p>No forecast data available.</p>";
        }

        // Display chart image
        echo "<h3>Biểu đồ dự đoán:</h3>";
        $chartPath = "../SARIMAX/Assets/Chart/" . $product_id . "_*.png"; // Adjust the path if needed
        $chartFiles = glob($chartPath);
        if ($chartFiles) {
            foreach ($chartFiles as $chartFile) {
                echo "<img src='$chartFile' alt='Forecast Chart' style='max-width: 600px;'><br>";
            }
        } else {
            echo "<p>No chart available.</p>";
        }

        echo "</div>";
    }

    // Close cURL
    curl_close($ch);
}
?>

        <div class="btn-back">
            <a href="index.php">Quay lại</a>
        </div>
    </div>
</body>
</html>
