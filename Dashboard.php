<?php
require 'db.php';
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$stmt = $conn->prepare("SELECT * FROM tasks WHERE user_id = :id ORDER BY due_date ASC");
$stmt->execute(['id' => $user_id]);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Hàm chuyển trạng thái sang tiếng Việt
function trangThaiViet($status){
    return match($status){
        'pending' => 'Chưa bắt đầu',
        'in progress' => 'Đang tiến hành',
        'completed' => 'Hoàn thành',
        default => $status,
    };
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bảng điều khiển</title>
    <link rel="stylesheet" href="Giao diện/Dashboard.css?v=3">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Tối ưu nhỏ cho cột checkbox */
        table td:first-child,
        table th:first-child {
            text-align: center;
            width: 56px;
        }
        /* Nếu bạn không muốn toàn bộ hàng có con trỏ pointer, chỉnh lại */
        table tr:hover {
            background-color: #d6eaf8;
            transition: background-color 0.3s ease;
            cursor: default; /* trước đó là pointer, đổi thành default để không gây hiểu nhầm */
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Xin chào, <?= htmlspecialchars($_SESSION["username"]) ?> 👋</h2>

    <h3>Danh sách công việc</h3>
    <a href="AddTask.php" class="btn">+ Thêm công việc</a>

    <table>
        <tr>
            <th>Chọn</th>
            <th>Tên công việc</th>
            <th>Mô tả</th>
            <th>Ngày hết hạn</th>
            <th>Trạng thái</th>
        </tr>
        <?php foreach ($tasks as $task): ?>
        <tr data-id="<?= $task['id'] ?>">
            <td>
                <input type="checkbox" class="task-checkbox" value="<?= $task['id'] ?>">
            </td>
            <td><?= htmlspecialchars($task["title"]) ?></td>
            <td><?= isset($task["description"]) ? htmlspecialchars($task["description"]) : "—" ?></td>
            <td><?= !empty($task["due_date"]) ? date("d/m/Y", strtotime($task["due_date"])) : "—" ?></td>
            <td><?= trangThaiViet($task["status"]) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="action-bar">
        <!-- Nút Sửa cho công việc được chọn đầu tiên -->
        <button id="edit-selected">
            ✏️ Sửa
        </button>

        <!-- Nút Xóa: xóa các công việc đã chọn -->
        <button id="delete-selected" class="delete-btn">
            🗑️ Xóa công việc đã chọn
        </button>

        <!-- Nút Đăng xuất -->
        <a href="Logout.php" class="logout">
            🔒 Đăng xuất
        </a>
    </div>

</div>

<script>
/* Nút Sửa: chuyển tới EditTask.php?id=<first selected id> */
document.getElementById('edit-selected').addEventListener('click', function() {
    const selected = Array.from(document.querySelectorAll('.task-checkbox:checked'))
                          .map(cb => cb.value);

    if(selected.length === 0){
        Swal.fire('Chưa chọn công việc', 'Vui lòng chọn 1 công việc để sửa.', 'info');
        return;
    }

    // Chỉ lấy phần tử đầu tiên để sửa (theo yêu cầu)
    const firstId = selected[0];
    window.location.href = 'EditTask.php?id=' + encodeURIComponent(firstId);
});

/* Nút Xóa: giống trước, giữ nguyên form POST */
document.getElementById('delete-selected').addEventListener('click', function() {
    const selected = Array.from(document.querySelectorAll('.task-checkbox:checked'))
                          .map(cb => cb.value);

    if(selected.length === 0){
        Swal.fire('Chưa chọn công việc', 'Vui lòng chọn ít nhất 1 công việc để xóa.', 'info');
        return;
    }

    Swal.fire({
        title: 'Xóa công việc?',
        text: `Bạn có chắc muốn xóa ${selected.length} công việc đã chọn không?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74c3c',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Xóa',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if(result.isConfirmed){
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'DeleteTask.php';

            selected.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'task_ids[]';
                input.value = id;
                form.appendChild(input);
            });

            document.body.appendChild(form);
            form.submit();
        }
    });
});
</script>

</body>
</html>
