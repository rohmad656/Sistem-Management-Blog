<?php
require 'koneksi.php';

$id_penulis = $_POST['id_penulis'];
$id_kategori = $_POST['id_kategori'];
$judul = $_POST['judul'];
$isi = $_POST['isi'];

// --- LOGIKA TANGGAL SESUAI MODUL ---
date_default_timezone_set('Asia/Jakarta');
$hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$bulan = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
$sekarang = new DateTime();
$nama_hari = $hari[$sekarang->format('w')];
$tanggal = $sekarang->format('j');
$nama_bulan = $bulan[(int)$sekarang->format('n')];
$tahun = $sekarang->format('Y');
$jam = $sekarang->format('H:i');
$hari_tanggal = "$nama_hari, $tanggal $nama_bulan $tahun | $jam";
// ------------------------------------

$gambar = '';
if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
  if ($_FILES['gambar']['size'] > 2097152) die(json_encode(['status' => 'error', 'pesan' => 'Ukuran maksimal 2MB']));
  $finfo = new finfo(FILEINFO_MIME_TYPE);
  $mime = $finfo->file($_FILES['gambar']['tmp_name']);
  if (in_array($mime, ['image/jpeg', 'image/png'])) {
    $ext = ($mime == 'image/png') ? '.png' : '.jpg';
    $gambar = time() . '_' . uniqid() . $ext;
    move_uploaded_file($_FILES['gambar']['tmp_name'], 'uploads_artikel/' . $gambar);
  } else {
    die(json_encode(['status' => 'error', 'pesan' => 'Format gambar harus JPG/PNG']));
  }
} else {
  die(json_encode(['status' => 'error', 'pesan' => 'Gambar wajib diupload']));
}

$stmt = $conn->prepare("INSERT INTO artikel (id_penulis, id_kategori, judul, isi, gambar, hari_tanggal) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("iissss", $id_penulis, $id_kategori, $judul, $isi, $gambar, $hari_tanggal);

if ($stmt->execute()) echo json_encode(['status' => 'sukses']);
else echo json_encode(['status' => 'error', 'pesan' => 'Gagal menyimpan artikel.']);
