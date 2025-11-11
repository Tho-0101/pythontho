<?php
// api/create_order.php
require '_api_header.php';
require 'db.php';

$response = ['success' => false, 'message' => 'Lỗi không xác định'];
$postData = json_decode(file_get_contents('php://input'), true);

if ($postData && !empty($postData['items'])) {
    
    $manv = (int)$postData['manv'];
    $giamgia = (float)$postData['giamgia'];
    $items = $postData['items'];

    // Bắt đầu một Transaction (quan trọng)
    $conn->begin_transaction();

    try {
        // 1. INSERT vào `donhang`
        // Cần dùng prepared statements!
        $sql_donhang = "INSERT INTO donhang (ngaytao, giamgia, manv) 
                        VALUES (NOW(), $giamgia, $manv)";
        
        if (!$conn->query($sql_donhang)) {
            throw new Exception("Lỗi khi tạo đơn hàng: " . $conn->error);
        }

        // 2. Lấy `sodh` (ID) của đơn hàng vừa tạo
        $sodh = $conn->insert_id;

        // 3. Loop qua sản phẩm và INSERT vào `chitietdh`
        foreach ($items as $item) {
            $masp = (int)$item['masp'];
            $sl = (int)$item['sl'];
            $gia = (float)$item['gia']; // Lấy giá bán tại thời điểm mua

            $sql_chitiet = "INSERT INTO chitietdh (sodh, masp, sl, gia) 
                            VALUES ($sodh, $masp, $sl, $gia)";
            
            if (!$conn->query($sql_chitiet)) {
                throw new Exception("Lỗi khi thêm chi tiết: " . $conn->error);
            }
            
            // (Trong thực tế, bạn cũng cần TRỪ KHO (UPDATE sanpham SET soluong = soluong - $sl))
        }

        // 4. Nếu mọi thứ thành công, COMMIT
        $conn->commit();
        $response['success'] = true;
        $response['message'] = "Tạo đơn hàng #$sodh thành công!";
        $response['new_order_id'] = $sodh;

    } catch (Exception $e) {
        // 5. Nếu có lỗi, ROLLBACK
        $conn->rollback();
        $response['message'] = $e->getMessage();
    }

} else {
    $response['message'] = 'Không có sản phẩm trong đơn hàng hoặc dữ liệu POST rỗng';
}

echo json_encode($response);
$conn->close();
?>