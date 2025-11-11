<?php
// api/save_employee.php
require '_api_header.php';
require 'db.php';

$response = ['success' => false, 'message' => 'Lỗi không xác định'];

// Lấy dữ liệu JSON gửi lên bằng POST
$postData = json_decode(file_get_contents('php://input'), true);

if ($postData) {
    // CẢNH BÁO: Cần dùng prepared statements trong thực tế!
    $manv = $postData['manv'];
    $hoten = $conn->real_escape_string($postData['hoten']);
    $gt = $conn->real_escape_string($postData['gt']);
    $ns = $conn->real_escape_string($postData['ns']);
    $ngayvl = $conn->real_escape_string($postData['ngayvl']);

    if (empty($manv)) { // Tạo mới
        $sql = "INSERT INTO nhanvien (hoten, gt, ns, ngayvl) VALUES ('$hoten', '$gt', '$ns', '$ngayvl')";
    } else { // Cập nhật
        $sql = "UPDATE nhanvien SET hoten='$hoten', gt='$gt', ns='$ns', ngayvl='$ngayvl' WHERE manv=$manv";
    }

    if ($conn->query($sql) === TRUE) {
        $response['success'] = true;
        $response['message'] = 'Lưu nhân viên thành công';
    } else {
        $response['message'] = 'Lỗi CSDL: ' . $conn->error;
    }
} else {
    $response['message'] = 'Không nhận được dữ liệu POST';
}

echo json_encode($response);
$conn->close();
?>