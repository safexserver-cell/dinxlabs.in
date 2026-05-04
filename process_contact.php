<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get form data
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $company = isset($_POST['company']) ? trim($_POST['company']) : '';
    $services = isset($_POST['service']) ? $_POST['service'] : []; // now array
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    
    // Validate required fields
    if (empty($name) || empty($email) || empty($phone) || empty($services)) {
        header("Location: contact.html?status=error");
        exit;
    }
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: contact.html?status=error");
        exit;
    }
    
    // Combine multiple services into a single string
    $serviceText = is_array($services) ? implode(", ", $services) : $services;
    
    // Telegram bot configuration
    $botToken = '8325484157:AAElCbZOR6UBcU8eVELOOLkEaMPj4OxYihU';
    $chatId = '1393501676';
    
    // Create message for Telegram
    $telegramMessage = "🆕 *New Contact Form Submission*\n\n"
                     . "*Name:* $name\n"
                     . "*Email:* $email\n"
                     . "*Phone:* +91 $phone\n"
                     . (!empty($company) ? "*Company:* $company\n" : "")
                     . "*Service Interested In:* $serviceText\n"
                     . (!empty($message) ? "*Message:*\n$message\n" : "")
                     . "📅 _Submitted on: " . date('Y-m-d H:i:s') . "_";
    
    // Prepare data for Telegram API
    $data = [
        'chat_id' => $chatId,
        'text' => $telegramMessage,
        'parse_mode' => 'Markdown'
    ];
    
    // Initialize cURL
    $ch = curl_init();
    
    // Set cURL options
    curl_setopt_array($ch, [
        CURLOPT_URL => "https://api.telegram.org/bot{$botToken}/sendMessage",
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $data,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_FOLLOWLOCATION => true
    ]);
    
    // Execute the request
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    
    // Close cURL
    curl_close($ch);
    
    // Check if the request was successful
    if ($response !== false && $httpCode === 200) {
        $responseData = json_decode($response, true);
        if ($responseData && $responseData['ok']) {
            // Success - redirect back with success status
            header("Location: contact.html?status=success");
            exit;
        }
    }
    
    // If we reach here, there was an error
    error_log("Telegram API Error: " . $curlError);
    error_log("HTTP Code: " . $httpCode);
    error_log("Response: " . $response);
    
    header("Location: contact.html?status=error");
    exit;
    
} else {
    // If not POST request, redirect to contact page
    header("Location: contact.html");
    exit;
}
?>
