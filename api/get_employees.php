<?php
// api/get_employees.php
require '_api_header.php';
require 'db.php';

$response = ['success' => false, 'data' => []];

$sql = "SELECT manv, hoten, gt, ns, ngayvl FROM nhanvien ORDER BY hoten ASC";
$result = $conn->query($sql);

$data = [];
while($row = $result->fetch_assoc()) {
    $data[] = $row;
}

$response['success'] = true;
$response['data'] = $data;

echo json_encode($response);
$conn->close();
?>