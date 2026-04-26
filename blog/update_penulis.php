<?php
require 'koneksi.php';

$id = $_POST['id'];
$nd = $_POST['nama_depan'];
$nb = $_POST['nama_belakang'];
$un = $_POST['user_name'];

// Mengambil data lama untuk update foto/password opsional
$stmt_old = $conn->prepare("SELECT password, foto FROM penulis WHERE id = ?");
$stmt_old->bind_param("i", $id);
$stmt_old->execute();
$old_data = $stmt_old->get_result()->fetch_assoc();
$stmt_old->close();

$pass = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_BCRYPT) : $old_data['password'];
$foto = $old_data['foto'];

// Logika upload foto sama persis seperti simpan_penulis.php
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
  if ($_FILES['foto']['size'] > 2097152) die(json_encode(['status' => 'error', 'pesan' => 'Maks 2MB']));
  $finfo = new finfo(FILEINFO_MIME_TYPE);
  if (in_array($finfo->file($_FILES['foto']['tmp_name']), ['image/jpeg', 'image/png'])) {
    // Hapus foto lama jika bukan default
    if ($foto != 'default.png' && file_exists('uploads_penulis/' . $foto)) unlink('uploads_penulis/' . $foto);
    $foto = time() . '_' . uniqid() . '.jpg'; // Simplifikasi ekstensi
    move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads_penulis/' . $foto);
  }
}

$stmt = $conn->prepare("UPDATE penulis SET nama_depan=?, nama_belakang=?, user_name=?, password=?, foto=? WHERE id=?");
$stmt->bind_param("sssssi", $nd, $nb, $un, $pass, $foto, $id);

if ($stmt->execute()) echo json_encode(['status' => 'sukses']);
else echo json_encode(['status' => 'error', 'pesan' => 'Gagal update']);
$stmt->close();
