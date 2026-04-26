<?php
require 'koneksi.php';
$query = "SELECT a.id, a.judul, a.gambar, a.hari_tanggal, k.nama_kategori as kategori, 
          CONCAT(p.nama_depan, ' ', p.nama_belakang) as penulis 
          FROM artikel a 
          JOIN penulis p ON a.id_penulis = p.id 
          JOIN kategori_artikel k ON a.id_kategori = k.id 
          ORDER BY a.id DESC";
$result = $conn->query($query);
$data = [];
while ($row = $result->fetch_assoc()) {
  $row['judul'] = htmlspecialchars($row['judul']);
  $data[] = $row;
}
echo json_encode($data);
