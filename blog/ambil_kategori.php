<?php
require 'koneksi.php';
$stmt = $conn->prepare("SELECT * FROM kategori_artikel ORDER BY id DESC");
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
  $row['nama_kategori'] = htmlspecialchars($row['nama_kategori']);
  $row['keterangan'] = htmlspecialchars($row['keterangan']);
  $data[] = $row;
}
echo json_encode($data);
