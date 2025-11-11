<?php
// api/save_product.php
require '_api_header.php';
require 'db.php';

$response = ['success' => false, 'message' => 'Lỗi không xác định'];

// Lấy dữ liệu JSON gửi lên bằng POST
$postData = json_decode(file_get_contents('php://input'), true);

if ($postData) {
    // CẢNH BÁO: Cần dùng prepared statements trong thực tế!
    $masp = $postData['masp'];
    $tensp = $conn->real_escape_string($postData['tensp']);
    $giaban = (float)$postData['giaban'];
    $madm = !empty($postData['madm']) ? (int)$postData['madm'] : 'NULL'; // Cho phép NULL
    $madv = !empty($postData['madv']) ? (int)$postData['madv'] : 'NULL'; // Cho phép NULL

    if (empty($masp)) { // Tạo mới
        $sql = "INSERT INTO sanpham (tensp, giaban, madm, madv) 
                VALUES ('$tensp', $giaban, $madm, $madv)";
    } else { // Cập nhật
        $sql = "UPDATE sanpham 
                SET tensp='$tensp', giaban=$giaban, madm=$madm, madv=$madv 
                WHERE masp=" . (int)$masp;
    }
    
    if ($conn->query($sql) === TRUE) {
        $response['success'] = true;
        $response['message'] = 'Lưu sản phẩm thành công';
    } else {
        $response['message'] = 'Lỗi CSDL: ' . $conn->error;
    }
} else {
    $response['message'] = 'Không nhận được dữ liệu POST';
}

echo json_encode($response);
$conn->close();
?>