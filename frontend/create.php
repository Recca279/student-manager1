<?php
require_once '../backend/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $fullname = trim($_POST['fullname']);
  $email = trim($_POST['email']);
  $phone = trim($_POST['phone']);
  $address = trim($_POST['address']);

  // Kiểm tra dữ liệu cơ bản
  if ($fullname === '' || $email === '') {
    $error = "Họ tên và email là bắt buộc!";
  } else {
    try {
      $stmt = $pdo->prepare("INSERT INTO students (fullname, email, phone, address) VALUES (?, ?, ?, ?)");
      $stmt->execute([$fullname, $email, $phone, $address]);
      header("Location: index.php");
      exit;
    } catch (PDOException $e) {
      if ($e->getCode() == 23000) {
        $error = "Email đã tồn tại trong hệ thống!";
      } else {
        $error = "Lỗi thêm sinh viên: " . $e->getMessage();
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Thêm sinh viên</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f6f9;
      padding: 30px;
    }
    h1 {
      color: #333;
      text-align: center;
    }
    form {
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      max-width: 500px;
      margin: auto;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    label {
      display: block;
      margin-top: 10px;
    }
    input[type="text"], input[type="email"] {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    button {
      background-color: #009879;
      color: white;
      padding: 10px 15px;
      border: none;
      border-radius: 4px;
      margin-top: 15px;
      cursor: pointer;
    }
    button:hover {
      background-color: #007d63;
    }
    .error {
      color: red;
      text-align: center;
      margin-bottom: 10px;
    }
    .back-link {
      display: block;
      text-align: center;
      margin-top: 15px;
      text-decoration: none;
      color: #009879;
    }
  </style>
</head>
<body>
  <h1>➕ Thêm sinh viên mới</h1>

  <?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="POST" action="">
    <label>Họ tên:</label>
    <input type="text" name="fullname" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Điện thoại:</label>
    <input type="text" name="phone">

    <label>Địa chỉ:</label>
    <input type="text" name="address">

    <button type="submit">Lưu sinh viên</button>
  </form>

  <a class="back-link" href="index.php">← Quay lại danh sách</a>
</body>
</html>
