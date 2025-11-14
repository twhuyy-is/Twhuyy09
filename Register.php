<?php
require 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    // Kiểm tra trùng username/email
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = :u OR email = :e");
    $stmt->execute(['u' => $username, 'e' => $email]);
    if ($stmt->rowCount() > 0) {
        $error = "Tên đăng nhập hoặc email đã tồn tại!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, password, email) VALUES (:u, :p, :e)");
        $stmt->execute(['u' => $username, 'p' => $password, 'e' => $email]);
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký tài khoản</title>
    <link rel="stylesheet" href="Giao diện/Register.css">
</head>

<body>
  <div class="register-container">
    <div class="register-box">
      <h2>ĐĂNG KÝ TÀI KHOẢN</h2>

      <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

      <form method="POST">
        <input type="text" name="username" placeholder="Tên đăng nhập" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Mật khẩu" required>
        <button type="submit">Đăng ký</button>
      </form>

      <p>Bạn đã có tài khoản? <a href="login.php">Đăng nhập tại đây</a></p>
    </div>
  </div>
</body>
</html>
