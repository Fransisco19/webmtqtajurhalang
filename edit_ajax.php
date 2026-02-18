<?php
session_start();
include('config/db.php');

if (!isset($_SESSION['login'])) {
  echo "Akses ditolak";
  exit;
}

// Ambil data dari POST
$id               = $_POST['id'] ?? '';
$nama             = $_POST['nama'] ?? '';
$no_peserta       = $_POST['no_peserta'] ?? '';
$desa             = $_POST['desa'] ?? '';
$golongan_lomba   = $_POST['golongan_lomba'] ?? '';
$cabang_lomba     = $_POST['cabang_lomba'] ?? '';
$jenis_kelamin    = $_POST['jenis_kelamin'] ?? '';
$tempat_lahir     = $_POST['tempat_lahir'] ?? '';
$tanggal_lahir    = $_POST['tanggal_lahir'] ?? '';
$alamat           = $_POST['alamat'] ?? '';
$alamat_domisili  = $_POST['alamat_domisili'] ?? '';
$makro            = $_POST['makro'] ?? '';
$status_validasi  = $_POST['status_validasi'] ?? '';

// Validasi lengkap
if (
  $id && $nama && $no_peserta && $desa && $golongan_lomba && $cabang_lomba &&
  $jenis_kelamin && $tempat_lahir && $tanggal_lahir && $alamat &&
  $alamat_domisili && $makro && $status_validasi
) {
  // Hitung usia berdasarkan tanggal lahir
  try {
    $lahir = new DateTime($tanggal_lahir);
    $today = new DateTime();
    $usia = $today->diff($lahir)->y;
  } catch (Exception $e) {
    echo "Tanggal lahir tidak valid";
    exit;
  }

  // Update data ke database
  $stmt = mysqli_prepare($conn, "UPDATE peserta SET
    nama=?, no_peserta=?, desa=?, golongan_lomba=?, cabang_lomba=?, jenis_kelamin=?,
    tempat_lahir=?, tanggal_lahir=?, usia=?, alamat=?, alamat_domisili=?, makro=?, status_validasi=?
    WHERE id=?");

  if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ssssssssissssi",
      $nama, $no_peserta, $desa, $golongan_lomba, $cabang_lomba, $jenis_kelamin,
      $tempat_lahir, $tanggal_lahir, $usia, $alamat, $alamat_domisili, $makro, $status_validasi,
      $id
    );

    if (mysqli_stmt_execute($stmt)) {
      echo "OK";
    } else {
      echo "DB Error: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
  } else {
    echo "DB Error: " . mysqli_error($conn);
  }
} else {
  echo "Data tidak lengkap";
}
?>
