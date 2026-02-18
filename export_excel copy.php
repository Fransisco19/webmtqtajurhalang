<?php 
include('config/db.php');

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=data_peserta_mtq.xls");

$where = [];

if (!empty($_GET['search'])) {
  $search = mysqli_real_escape_string($conn, $_GET['search']);
  $where[] = "nama LIKE '%$search%'";
}

if (!empty($_GET['desa'])) {
  $desa = mysqli_real_escape_string($conn, $_GET['desa']);
  $where[] = "desa = '$desa'";
}

if (!empty($_GET['golongan'])) {
  $golongan = mysqli_real_escape_string($conn, $_GET['golongan']);
  $where[] = "golongan_lomba = '$golongan'";
}

if (!empty($_GET['cabang'])) {
  $cabang = mysqli_real_escape_string($conn, $_GET['cabang']);
  $where[] = "cabang_lomba = '$cabang'";
}

$patokan_result = mysqli_query($conn, "SELECT nilai FROM pengaturan WHERE nama='tanggal_patokan'");
$row_patokan = mysqli_fetch_assoc($patokan_result);
$tanggal_patokan = $row_patokan['nilai'];

$sql = "SELECT * FROM peserta";
if (!empty($where)) {
  $sql .= " WHERE " . implode(" AND ", $where);
}
$result = mysqli_query($conn, $sql);

echo "<table border='1'>
<tr>
  <th>No</th>
  <th>Nama</th>
  <th>No Peserta</th>
  <th>Desa</th>
  <th>Golongan</th>
  <th>Cabang</th>
  <th>Jenis Kelamin</th>
  <th>Tempat Lahir</th>
  <th>Tanggal Lahir</th>
  <th>Usia</th>
  <th>Alamat</th>
  <th>Alamat Domisili</th>
  <th>Makro</th>
</tr>";

$no = 1;
while($row = mysqli_fetch_assoc($result)){
  $tanggal_lahir = new DateTime($row['tanggal_lahir']);
  $patokan = new DateTime($tanggal_patokan);
  $usia = $tanggal_lahir->diff($patokan)->y;

  echo "<tr>
    <td>$no</td>
    <td>{$row['nama']}</td>
    <td>{$row['no_peserta']}</td>
    <td>{$row['desa']}</td>
    <td>{$row['golongan_lomba']}</td>
    <td>{$row['cabang_lomba']}</td>
    <td>{$row['jenis_kelamin']}</td>
    <td>{$row['tempat_lahir']}</td>
    <td>{$row['tanggal_lahir']}</td>
    <td>$usia</td>
    <td>{$row['alamat']}</td>
    <td>{$row['alamat_domisili']}</td>
    <td>{$row['makro']}</td>
  </tr>";
  $no++;
}
echo "</table>";
?>
