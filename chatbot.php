<?php
// Định nghĩa URL của API Flask
$apiUrl = "http://localhost:3333/api/chatbot/";

// chatbot.php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $question = isset($_POST['question']) ? $_POST['question'] : '';

    if (!empty($question)) {
        // Thực hiện cURL request với phương thức POST
        $ch = curl_init();
        
        // Cấu hình cURL cho POST
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['question' => $question]));  // Dữ liệu POST
        
        // Thực hiện yêu cầu
        $response = curl_exec($ch);
        
        if ($response === false) {
            $error = curl_error($ch);
            echo json_encode(['error' => 'cURL Error: ' . $error]);
        } else {
            // Giả sử chatbot trả về JSON với key 'result'
            $responseData = json_decode($response, true);
            if (isset($responseData['result'])) {
                echo json_encode(['result' => $responseData['result']]);
            } else {
                echo json_encode(['error' => 'No result from chatbot.']);
            }
        }
        curl_close($ch);
    } else {
        echo json_encode(['error' => 'Please provide a question.']);
    }
}
?>
