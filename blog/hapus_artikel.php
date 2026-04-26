<?php
require 'koneksi.php';
$id = $_GET['id'];

// Cek gambar
$stmt = $conn->prepare("SELECT gambar FROM artikel WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

$del_stmt = $conn->prepare("DELETE FROM artikel WHERE id = ?");
$del_stmt->bind_param("i", $id);

if ($del_stmt->execute()) {
  if ($row['gambar'] && file_exists('uploads_artikel/' . $row['gambar'])) {
    unlink('uploads_artikel/' . $row['gambar']);
  }
  echo json_encode(['status' => 'sukses']);
} else {
  echo json_encode(['status' => 'error', 'pesan' => 'Gagal menghapus artikel.']);
}
