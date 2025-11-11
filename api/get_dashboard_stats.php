<?php
// api/get_dashboard_stats.php
require '_api_header.php';
require 'db.php';

$response = ['success' => false, 'data' => []];

try {
    // Lấy doanh thu hôm nay
    $sql_doanhthu = "SELECT SUM(chitietdh.sl * chitietdh.gia) as total 
                     FROM donhang
                     JOIN chitietdh ON donhang.sodh = chitietdh.sodh
                     WHERE DATE(donhang.ngaytao) = CURDATE()";
    $doanhthu = $conn->query($sql_doanhthu)->fetch_assoc()['total'] ?: 0;

    // Lấy số đơn hàng hôm nay
    $sql_don = "SELECT COUNT(*) as total FROM donhang WHERE DATE(ngaytao) = CURDATE()";
    $don = $conn->query($sql_don)->fetch_assoc()['total'] ?: 0;

    // Lấy tổng số sản phẩm
    $sql_sp = "SELECT COUNT(*) as total FROM sanpham";
    $sp = $conn->query($sql_sp)->fetch_assoc()['total'] ?: 0;
    
    $response['success'] = true;
    $response['data'] = [
        'revenue_today' => (float)$doanhthu,
        'orders_today' => (int)$don,
        'total_products' => (int)$sp
    ];

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
$conn->close();
?>