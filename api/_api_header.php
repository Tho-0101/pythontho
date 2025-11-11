<?php
// api/_api_header.php
// File này sẽ được require bởi TẤT CẢ các file API khác

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Cho phép gọi từ bất kỳ đâu (để test)
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Xử lý request OPTIONS
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit;
}
?>