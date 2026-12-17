<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli('127.0.0.1', 'jobsite_app', 'YOUR_LOCAL_PASSWORD', 'jobsite_tracker', 3306);
    $conn->set_charset('utf8mb4');
    
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    echo 'Could not connect to the jobsite database.';
    exit;
    
}