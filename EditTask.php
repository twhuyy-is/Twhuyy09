<?php
require 'db.php';
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET["id"])) {
    die("Thiếu ID công việc!");
}

$id = $_GET["id"];
$user_id = $_SESSION["user_id"];

// Lấy dữ liệu công việc cần sửa
$stmt = $conn->prepare("SELECT * FROM tasks WHERE id = :id AND user_id = :uid");
$stmt->execute(['id' => $id, 'uid' => $user_id]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    die("Không tìm thấy công việc!");
}

// Xử lý cập nhật
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $description = $_POST["description"];
    $due_date = $_POST["due_date"];
    $status = $_POST["status"];

    $stmt = $conn->prepare("UPDATE tasks 
                            SET title = :t, description = :d, due_date = :dd, status = :s 
                            WHERE id = :id AND user_id = :uid");
    $stmt->execute([
        't' => $title,
        'd' => $description,
        'dd' => $due_date,
        's' => $status,
        'id' => $id,
        'uid' => $user_id
    ]);

    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa công việc</title>
    <link rel="stylesheet" href="Giao diện/EditTask.css">
</head>

<body>
<div class="container">
    <h2>CHỈNH SỬA CÔNG VIỆC</h2>

    <form method="POST">
        <input type="text" name="title" value="<?= htmlspecialchars($task['title']) ?>" required><br>
        <textarea name="description"><?= htmlspecialchars($task['description']) ?></textarea><br>
        <input type="date" name="due_date" value="<?= $task['due_date'] ?>"><br>

        <select name="status">
            <option value="pending" <?= $task['status']=='pending'?'selected':'' ?>>Chưa làm</option>
            <option value="in progress" <?= $task['status']=='in progress'?'selected':'' ?>>Đang làm</option>
            <option value="completed" <?= $task['status']=='completed'?'selected':'' ?>>Hoàn thành</option>
        </select><br>

        <button type="submit">Cập nhật thông tin</button>
    </form>

    <a href="dashboard.php">← Quay lại</a>
</div>
</body>
</html>
