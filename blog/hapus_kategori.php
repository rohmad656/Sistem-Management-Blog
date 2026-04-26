<?php
require 'koneksi.php';
$stmt = $conn->prepare("DELETE FROM kategori_artikel WHERE id = ?");
$stmt->bind_param("i", $_GET['id']);
try {
  if ($stmt->execute()) echo json_encode(['status' => 'sukses']);
} catch (mysqli_sql_exception $e) {
  echo json_encode(['status' => 'error', 'pesan' => 'Kategori masih digunakan di artikel. Tidak dapat dihapus.']);
}
