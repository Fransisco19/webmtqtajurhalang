<?php
session_start();
include('config/db.php');

if (!isset($_SESSION['login'])) {
  echo "Akses ditolak";
  exit;
}

// Ambil semua field dari POST
$nama            = $_POST['nama'] ?? '';
$no_peserta      = $_POST['no_peserta'] ?? '';
$desa            = $_POST['desa'] ?? '';
$golongan_lomba  = $_POST['golongan_lomba'] ?? '';
$cabang_lomba    = $_POST['cabang_lomba'] ?? '';
$jenis_kelamin   = $_POST['jenis_kelamin'] ?? '';
$tempat_lahir    = $_POST['tempat_lahir'] ?? '';
$tanggal_lahir   = $_POST['tanggal_lahir'] ?? '';
$alamat          = $_POST['alamat'] ?? '';
$alamat_domisili = $_POST['alamat_domisili'] ?? '';
$makro           = $_POST['makro'] ?? '';
$status_validasi = $_POST['status_validasi'] ?? '';

if ($nama && $no_peserta && $desa && $golongan_lomba && $cabang_lomba && $jenis_kelamin && $tempat_lahir && $tanggal_lahir && $alamat && $alamat_domisili && $makro && $status_validasi) {
  // Hitung usia
  $lahir = new DateTime($tanggal_lahir);
  $today = new DateTime();
  $usia = $today->diff($lahir)->y;

  $stmt = mysqli_prepare($conn, "INSERT INTO peserta (
    nama, no_peserta, desa, golongan_lomba, cabang_lomba, jenis_kelamin, tempat_lahir,
    tanggal_lahir, usia, alamat, alamat_domisili, makro, status_validasi
  ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

  mysqli_stmt_bind_param($stmt, "ssssssssissss",
    $nama, $no_peserta, $desa, $golongan_lomba, $cabang_lomba, $jenis_kelamin,
    $tempat_lahir, $tanggal_lahir, $usia, $alamat, $alamat_domisili, $makro, $status_validasi
  );

  if (mysqli_stmt_execute($stmt)) {
    echo "OK";
  } else {
    echo "DB Error: " . mysqli_error($conn);
  }

  mysqli_stmt_close($stmt);
} else {
  echo "Data tidak lengkap";
}
?>
