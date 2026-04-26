<?php
require 'koneksi.php';

$nd = $_POST['nama_depan'];
$nb = $_POST['nama_belakang'];
$un = $_POST['user_name'];
$pass = password_hash($_POST['password'], PASSWORD_BCRYPT);
$foto = 'default.png';

// Proses Upload Foto dengan FINFO & Size Validation
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
  if ($_FILES['foto']['size'] > 2097152) { // 2MB
    die(json_encode(['status' => 'error', 'pesan' => 'Ukuran file maks 2MB']));
  }

  $finfo = new finfo(FILEINFO_MIME_TYPE);
  $mime = $finfo->file($_FILES['foto']['tmp_name']);
  $allowed = ['image/jpeg', 'image/png'];

  if (in_array($mime, $allowed)) {
    $ext = ($mime == 'image/png') ? '.png' : '.jpg';
    $foto = time() . '_' . uniqid() . $ext;
    move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads_penulis/' . $foto);
  } else {
    die(json_encode(['status' => 'error', 'pesan' => 'Format file harus JPG/PNG']));
  }
}

// Prepared Statement
$stmt = $conn->prepare("INSERT INTO penulis (nama_depan, nama_belakang, user_name, password, foto) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $nd, $nb, $un, $pass, $foto);

if ($stmt->execute()) {
  echo json_encode(['status' => 'sukses']);
} else {
  echo json_encode(['status' => 'error', 'pesan' => 'Username mungkin sudah ada.']);
}
$stmt->close();
