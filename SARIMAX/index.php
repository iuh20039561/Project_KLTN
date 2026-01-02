<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forecast Prediction</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>Predict Using SARIMAX API</h1>
    <form method="post">
        <label for="product_id">Product ID (1-40):</label>
        <input type="number" id="product_id" name="product_id" min="1" max="40" required>
        <br>
        <label for="forecast_months">Months to Forecast:</label>
        <input type="number" id="forecast_months" name="forecast_months" min="1" required>
        <br>
        <input type="submit" value="Submit">
    </form>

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
            echo "<h2>Forecast Results for Product ID: " . htmlspecialchars($product_id) . "</h2>";

            if (isset($result)) {
                $forecastData = json_decode($result, true);
                echo "<h3>Forecast Data:</h3>";
                echo "<table>";
                echo "<tr><th>Date</th><th>Forecast Value</th></tr>";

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
            echo "<h3>Forecast Chart:</h3>";
            $chartPath = "./Assets/Chart/" . $product_id . "_*.png"; // Adjust the path if needed
            $chartFiles = glob($chartPath);
            if ($chartFiles) {
                foreach ($chartFiles as $chartFile) {
                    echo "<img src='$chartFile' alt='Forecast Chart' style='max-width: 600px;'><br>";
                }
            } else {
                echo "<p>No chart available.</p>";
            }
        }

        // Close cURL
        curl_close($ch);
    }
    ?>
</body>
</html>
