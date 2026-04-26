<?php
require 'koneksi.php';
$stmt = $conn->prepare("UPDATE kategori_artikel SET nama_kategori = ?, keterangan = ? WHERE id = ?");
$stmt->bind_param("sssi", $_POST['nama_kategori'], $_POST['keterangan'], $_POST['id']);
if ($stmt->execute()) {
  echo json_encode(["status" => "sukses"]);
} else {
  echo json_encode(["status" => "error", "pesan" => "Gagal update."]);
}
