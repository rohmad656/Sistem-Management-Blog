<?php
require 'koneksi.php';

$id = $_POST['id'];

// Mengambil data penulis untuk menghapus foto
$stmt = $conn->prepare("SELECT foto FROM penulis WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

$del_stmt = $conn->prepare("DELETE FROM penulis WHERE id = ?");
$del_stmt->bind_param("i", $id);

try {
  if ($del_stmt->execute()) {
    if ($row['foto'] != 'default.png' && file_exists('upload_penulis/' . $row['foto'])) {
      unlink('upload_penulis/' . $row['foto']);
    }
    echo json_encode(['status' => 'sukses']);
  } else {
    echo json_encode(['status' => 'error', 'pesan' => 'Gagal dihapus. Mungkin data sedang digunakan']);
  }
} catch (mysqli_sql_exception $e) {
  echo json_encode(['status' => 'error', 'pesan' => 'Penulis masih memiliki artikel. Tidak dapat dihapus.']);
}
$del_stmt->close();
