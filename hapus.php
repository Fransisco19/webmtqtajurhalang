<?php
include('config/db.php');
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}

// Pastikan ada parameter id
if (isset($_GET['id'])) {
  $id = $_GET['id'];

  // Hapus data dari database
  $query = "DELETE FROM peserta WHERE id = $id";
  $result = mysqli_query($conn, $query);

  if ($result) {
    echo "<script>alert('Data berhasil dihapus.'); window.location='index.php';</script>";
  } else {
    echo "<script>alert('Gagal menghapus data: " . mysqli_error($conn) . "'); window.location='index.php';</script>";
  }
} else {
  echo "<script>alert('ID tidak ditemukan.'); window.location='index.php';</script>";
}
?>
