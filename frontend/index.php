<?php
require_once '../backend/db.php';

// Lấy từ khóa tìm kiếm (nếu có)
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

// Câu lệnh SQL có tìm kiếm
if ($keyword) {
  $stmt = $pdo->prepare("SELECT * FROM students 
                         WHERE fullname LIKE ? OR email LIKE ? 
                         ORDER BY id DESC");
  $stmt->execute(["%$keyword%", "%$keyword%"]);
} else {
  $stmt = $pdo->query("SELECT * FROM students ORDER BY id DESC");
}

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý sinh viên</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">

  <div class="container">
    <h1 class="text-center mb-4">Quản lý sinh viên</h1>

    <!-- Form tìm kiếm -->
    <form class="d-flex mb-4" method="GET" action="index.php">
      <input type="text" name="keyword" class="form-control me-2" placeholder="Nhập tên hoặc email..." 
             value="<?= htmlspecialchars($keyword) ?>">
      <button class="btn btn-primary" type="submit">Tìm</button>
      <?php if ($keyword): ?>
        <a href="index.php" class="btn btn-secondary ms-2">Hủy</a>
      <?php endif; ?>
    </form>

    <a href="create.php" class="btn btn-success mb-3">+ Thêm sinh viên</a>

    <table class="table table-bordered table-striped bg-white">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Họ tên</th>
          <th>Email</th>
          <th>Điện thoại</th>
          <th>Địa chỉ</th>
          <th>Ngày tạo</th>
          <th>Hành động</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($students): ?>
          <?php foreach ($students as $s): ?>
            <tr>
              <td><?= $s['id'] ?></td>
              <td><?= htmlspecialchars($s['fullname']) ?></td>
              <td><?= htmlspecialchars($s['email']) ?></td>
              <td><?= htmlspecialchars($s['phone']) ?></td>
              <td><?= htmlspecialchars($s['address']) ?></td>
              <td><?= $s['created_at'] ?></td>
              <td>
                <a href="edit.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                <a href="delete.php?id=<?= $s['id'] ?>" 
                   onclick="return confirm('Xóa sinh viên này?')" 
                   class="btn btn-sm btn-danger">Xóa</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="7" class="text-center">Không tìm thấy kết quả</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

</body>
</html>
