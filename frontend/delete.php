<?php
require_once '../backend/db.php';

// Kiểm tra ID hợp lệ
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  die("ID không hợp lệ!");
}

$id = $_GET['id'];

// Xóa sinh viên
try {
  $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
  $stmt->execute([$id]);
  header("Location: index.php");
  exit;
} catch (PDOException $e) {
  die("Lỗi khi xóa sinh viên: " . $e->getMessage());
}
