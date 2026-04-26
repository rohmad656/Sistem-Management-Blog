<?php
require 'koneksi.php';

$id = $_POST['id'];
$id_penulis = $_POST['id_penulis'];
$id_kategori = $_POST['id_kategori'];
$judul = $_POST['judul'];
$isi = $_POST['isi'];

$stmt_old = $conn->prepare("SELECT gambar FROM artikel WHERE id = ?");
$stmt_old->bind_param("i", $id);
$stmt_old->execute();
$gambar = $stmt_old->get_result()->fetch_assoc()['gambar'];
$stmt_old->close();

if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
  if ($_FILES['gambar']['size'] > 2097152) die(json_encode(['status' => 'error', 'pesan' => 'Maks 2MB']));
  $finfo = new finfo(FILEINFO_MIME_TYPE);
  if (in_array($finfo->file($_FILES['gambar']['tmp_name']), ['image/jpeg', 'image/png'])) {
    if (file_exists('uploads_artikel/' . $gambar)) unlink('uploads_artikel/' . $gambar);
    $gambar = time() . '_' . uniqid() . '.jpg';
    move_uploaded_file($_FILES['gambar']['tmp_name'], 'uploads_artikel/' . $gambar);
  }
}

$stmt = $conn->prepare("UPDATE artikel SET id_penulis=?, id_kategori=?, judul=?, isi=?, gambar=? WHERE id=?");
$stmt->bind_param("iisssi", $id_penulis, $id_kategori, $judul, $isi, $gambar, $id);
if ($stmt->execute()) echo json_encode(['status' => 'sukses']);
else echo json_encode(['status' => 'error', 'pesan' => 'Gagal update']);
