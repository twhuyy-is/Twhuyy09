<?php
require 'db.php';
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $due_date = $_POST["due_date"];
    $status = $_POST["status"];
    $user_id = $_SESSION["user_id"];

    $stmt = $conn->prepare("INSERT INTO tasks (user_id, title, description, due_date, status) 
                            VALUES (:u, :t, :d, :dd, :s)");
    $stmt->execute([
        'u' => $user_id,
        't' => $title,
        'd' => $description,
        'dd' => $due_date,
        's' => $status
    ]);
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm công việc</title>
    <link rel="stylesheet" href="Giao diện/AddTask.css">
</head>

<body>
<div class="wrapper">
    <!-- BÊN TRÁI: ẢNH GIF -->
    <div class="left-side">
        <img src="Giao diện/Twhuyylist.gif" alt="Ảnh công việc" class="gif-image">
    </div>

    <!-- BÊN PHẢI: FORM -->
    <div class="right-side">
        <div class="container">
            <h2>THÊM CÔNG VIỆC MỚI</h2>
            <form method="POST">
                <input type="text" name="title" placeholder="Tên công việc" required><br>
                <textarea name="description" placeholder="Mô tả chi tiết công việc"></textarea><br>

                <label for="due_date">Ngày hết hạn</label>
                <input type="date" id="due_date" name="due_date"><br>

                <select name="status" required>
                    <option value="" disabled selected>Chọn trạng thái</option>
                    <option value="pending">Chưa bắt đầu</option>
                    <option value="in progress">Đang tiến hành</option>
                    <option value="completed">Hoàn thành</option>
                </select><br>

                <button type="submit">Thêm</button>
            </form>
            <a href="dashboard.php">← Quay lại</a>
        </div>
    </div>
</div>
</body>
</html>
