<?php
require 'koneksi.php';
$nk = $_POST['nama_kategori'];
$ket = $_POST['keterangan'];

$stmt = $conn->prepare("INSERT INTO kategori_artikel (nama_kategori, keterangan) VALUES (?, ?)");
$stmt->bind_param("ss", $nk, $ket);
if ($stmt->execute()) {
  echo json_encode(["status" => "sukses"]);
} else {
  echo json_encode(["status" => "error", 'pesan' => 'Nama kategori mungkin sudah ada.']);
}
