<?php
require_once '../backend/db.php';

// Lấy ID từ URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  die("ID không hợp lệ!");
}
$id = $_GET['id'];

// Lấy dữ liệu sinh viên cũ
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
  die("Không tìm thấy sinh viên!");
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $fullname = trim($_POST['fullname']);
  $email = trim($_POST['email']);
  $phone = trim($_POST['phone']);
  $address = trim($_POST['address']);

  if ($fullname === '' || $email === '') {
    $error = "Họ tên và email là bắt buộc!";
  } else {
    try {
      $stmt = $pdo->prepare("UPDATE students SET fullname=?, email=?, phone=?, address=? WHERE id=?");
      $stmt->execute([$fullname, $email, $phone, $address, $id]);
      header("Location: index.php");
      exit;
    } catch (PDOException $e) {
      if ($e->getCode() == 23000) {
        $error = "Email đã tồn tại!";
      } else {
        $error = "Lỗi cập nhật: " . $e->getMessage();
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Sửa sinh viên</title>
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
  <h1>✏️ Sửa thông tin sinh viên</h1>

  <?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="POST" action="">
    <label>Họ tên:</label>
    <input type="text" name="fullname" value="<?= htmlspecialchars($student['fullname']) ?>" required>

    <label>Email:</label>
    <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>

    <label>Điện thoại:</label>
    <input type="text" name="phone" value="<?= htmlspecialchars($student['phone']) ?>">

    <label>Địa chỉ:</label>
    <input type="text" name="address" value="<?= htmlspecialchars($student['address']) ?>">

    <button type="submit">Cập nhật</button>
  </form>

  <a class="back-link" href="index.php">← Quay lại danh sách</a>
</body>
</html>
