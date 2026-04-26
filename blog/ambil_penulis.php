<?php
// Dua baris ini akan menampilkan error PHP yang sebenarnya ke layar
ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'koneksi.php';

// Gunakan query() biasa yang lebih aman untuk server tanpa driver mysqlnd
$query = "SELECT id, nama_depan, nama_belakang, user_name, foto FROM penulis ORDER BY id DESC";
$result = $conn->query($query);

// Cek apakah query gagal (misal: tabel belum ada)
if (!$result) {
  die("Error Database: " . $conn->error);
}

$data = [];
while ($row = $result->fetch_assoc()) {
  $row['nama_depan'] = htmlspecialchars($row['nama_depan']);
  $row['nama_belakang'] = htmlspecialchars($row['nama_belakang']);
  $row['user_name'] = htmlspecialchars($row['user_name']);
  $data[] = $row;
}

echo json_encode($data);
