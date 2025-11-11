<?php
// api/get_order_history.php
require '_api_header.php';
require 'db.php'; // (Hoặc 'db.php' tùy theo cấu trúc của bạn)

$response = ['success' => false, 'data' => []];

// CÂU SQL ĐÃ ĐƯỢC NÂNG CẤP
// 1. JOIN thêm chitietdh
// 2. GROUP BY sodh để tính tổng
// 3. Tính tongtien = SUM(sl * gia) - donhang.giamgia
$sql = "SELECT 
            dh.sodh, 
            dh.ngaytao, 
            nv.hoten, 
            dh.giamgia,
            (SUM(ct.sl * ct.gia) - dh.giamgia) AS tongtien
        FROM donhang AS dh
        LEFT JOIN nhanvien AS nv ON dh.manv = nv.manv
        LEFT JOIN chitietdh AS ct ON dh.sodh = ct.sodh
        GROUP BY dh.sodh, dh.ngaytao, nv.hoten, dh.giamgia
        ORDER BY dh.ngaytao DESC
        LIMIT 50";

$result = $conn->query($sql);
$data = [];
while($row = $result->fetch_assoc()) {
    // Đảm bảo kiểu dữ liệu
    $row['giamgia'] = (float)$row['giamgia'];
    $row['tongtien'] = (float)$row['tongtien']; // Thêm trường tongtien
    $data[] = $row;
}

$response['success'] = true;
$response['data'] = $data;

echo json_encode($response);
$conn->close();
?>