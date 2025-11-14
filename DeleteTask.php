<?php
require 'db.php';
session_start();

// Kiểm tra người dùng đã đăng nhập
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Kiểm tra có task_ids được gửi từ form không
if(isset($_POST['task_ids']) && is_array($_POST['task_ids'])) {
    $task_ids = $_POST['task_ids'];

    // Tạo chuỗi placeholders cho SQL IN
    $placeholders = implode(',', array_fill(0, count($task_ids), '?'));

    // Chuẩn bị câu lệnh SQL: chỉ xóa công việc thuộc user hiện tại
    $sql = "DELETE FROM tasks WHERE user_id = ? AND id IN ($placeholders)";
    $stmt = $conn->prepare($sql);

    // Kết hợp user_id + danh sách task_ids vào mảng tham số
    $params = array_merge([$user_id], $task_ids);

    // Thực thi câu lệnh
    $stmt->execute($params);
}

// Quay lại Dashboard
header("Location: Dashboard.php");
exit;
