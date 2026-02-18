<?php
include('config/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $tanggal = $_POST['tanggal_patokan'];
  mysqli_query($conn, "UPDATE pengaturan SET nilai='$tanggal' WHERE nama='tanggal_patokan'");
  header("Location: index.php");
}
$hasil = mysqli_query($conn, "SELECT nilai FROM pengaturan WHERE nama='tanggal_patokan'");
$data = mysqli_fetch_assoc($hasil);
$tanggal_patokan = $data['nilai'];
?>
<!DOCTYPE html>
<html>
<head>
  <title>Pengaturan Tanggal Patokan</title>
</head>
<body>
  <h3>Ubah Tanggal Patokan Usia</h3>
  <form method="POST">
    <input type="date" name="tanggal_patokan" value="<?= $tanggal_patokan ?>" required>
    <button type="submit">Simpan</button>
  </form>
  <a href="index.php">Kembali ke Dashboard</a>
</body>
</html>