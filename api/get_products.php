<?php
// api/get_products.php
require '_api_header.php'; // Gọi header chung
require 'db.php';     // Gọi kết nối CSDL (đi ra 1 cấp)

$response = ['success' => false, 'data' => []];

// Lấy tham số tìm kiếm (nếu có)
$search = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';
$sql = "SELECT masp, tensp, giaban, giamgia, tendm 
        FROM sanpham 
        LEFT JOIN danhmuc ON sanpham.madm = danhmuc.madm
        WHERE tensp LIKE '%$search%'
        ORDER BY tensp ASC";

$result = $conn->query($sql);
$data = [];
while($row = $result->fetch_assoc()) {
    $data[] = $row;
}

$response['success'] = true;
$response['data'] = $data;

echo json_encode($response);
$conn->close();
echo "test";
?>