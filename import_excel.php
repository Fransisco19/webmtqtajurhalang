<!DOCTYPE html>
<html>
<head>
  <title>Import Data Excel ke MySQL</title>
</head>
<body>
  <h2>Import Peserta dari Excel</h2>
  <form method="POST" enctype="multipart/form-data" action="">
    <input type="file" name="file_csv" accept=".csv" required>
    <button type="submit" name="import">Import</button>
  </form>
</body>
</html>
<?php
include 'config/db.php';

if (isset($_POST['import'])) {
    $file = $_FILES['file_csv']['tmp_name'];

    if (($handle = fopen($file, "r")) !== FALSE) {
        // Lewati baris header
        fgetcsv($handle);

        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $nama = mysqli_real_escape_string($conn, $data[0]);
            $no_peserta = mysqli_real_escape_string($conn, $data[1]);
            $desa = mysqli_real_escape_string($conn, $data[2]);
            $golongan = mysqli_real_escape_string($conn, $data[3]);
            $cabang = mysqli_real_escape_string($conn, $data[4]);
            $jenis_kelamin = mysqli_real_escape_string($conn, $data[5]);
            $tempat_lahir = mysqli_real_escape_string($conn, $data[6]);
            $tanggal_lahir = mysqli_real_escape_string($conn, $data[7]);
            $alamat = mysqli_real_escape_string($conn, $data[8]);
            $alamat_domisili = mysqli_real_escape_string($conn, $data[9]);
            $makro = mysqli_real_escape_string($conn, $data[10]);

            mysqli_query($conn, "INSERT INTO peserta 
                (nama, no_peserta, desa, golongan_lomba, cabang_lomba, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, alamat_domisili, makro)
                VALUES ('$nama', '$no_peserta', '$desa', '$golongan', '$cabang', '$jenis_kelamin', '$tempat_lahir', '$tanggal_lahir', '$alamat', '$alamat_domisili', '$makro')");
        }

        fclose($handle);
        echo "<script>alert('Import berhasil!');window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal membuka file.');</script>";
    }
}
?>
