<?php
// api/get_categories_and_units.php
require '_api_header.php';
require 'db.php';

$response = ['success' => false, 'data' => []];

try {
    // Lấy danh mục
    $sql_dm = "SELECT madm, tendm FROM danhmuc ORDER BY tendm ASC";
    $result_dm = $conn->query($sql_dm);
    $danhmuc = [];
    while($row = $result_dm->fetch_assoc()) { $danhmuc[] = $row; }

    // Lấy đơn vị tính
    $sql_dv = "SELECT madv, tendv FROM donvitinh ORDER BY tendv ASC";
    $result_dv = $conn->query($sql_dv);
    $donvitinh = [];
    while($row = $result_dv->fetch_assoc()) { $donvitinh[] = $row; }

    $response['success'] = true;
    $response['data'] = ['categories' => $danhmuc, 'units' => $donvitinh];

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
$conn->close();
?>