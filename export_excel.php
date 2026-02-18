<?php 
include('config/db.php');

// Ambil filter dari URL
$search   = isset($_GET['search'])   ? mysqli_real_escape_string($conn, $_GET['search'])   : '';
$desa     = isset($_GET['desa'])     ? mysqli_real_escape_string($conn, $_GET['desa'])     : '';
$golongan = isset($_GET['golongan']) ? mysqli_real_escape_string($conn, $_GET['golongan']) : '';
$cabang   = isset($_GET['cabang'])   ? mysqli_real_escape_string($conn, $_GET['cabang'])   : '';

// Menentukan nama file export
if (!empty($desa) && !empty($golongan)) {
  $filename = "MTQ_desa_{$desa}_golongan_{$golongan}.xls";
} elseif (!empty($desa)) {
  $filename = "MTQ_desa_{$desa}.xls";
} elseif (!empty($golongan)) {
  $filename = "MTQ_golongan_{$golongan}.xls";
} else {
  $filename = "data_peserta_MTQ.xls";
}

// Set header Excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");

// Bangun query WHERE
$where = [];
if (!empty($search))   $where[] = "nama LIKE '%$search%'";
if (!empty($desa))     $where[] = "desa = '$desa'";
if (!empty($golongan)) $where[] = "golongan_lomba = '$golongan'";
if (!empty($cabang))   $where[] = "cabang_lomba = '$cabang'";

// Ambil tanggal patokan usia
$patokan_result = mysqli_query($conn, "SELECT nilai FROM pengaturan WHERE nama='tanggal_patokan'");
$row_patokan = mysqli_fetch_assoc($patokan_result);
$tanggal_patokan = $row_patokan ? $row_patokan['nilai'] : date('Y-m-d');

// Array batas usia berdasarkan cabang
$batasUsiaCabang = [
  "FAHM AL-QURAN PUTERA" => 16,
  "FAHM AL-QURAN PUTERI" => 16,
  "SYARH AL-QURAN PUTERA" => 16,
  "SYARH AL-QURAN PUTERI" => 16,
  "TARTIL/MUROTTAL ANAK-ANAK PUTERA" => 10,
  "TARTIL/MUROTTAL ANAK-ANAK PUTERI" => 10,
  "TILAWAH ANAK-ANAK PUTERA" => 13,
  "TILAWAH ANAK-ANAK PUTERI" => 13,
  "TILAWAH REMAJA PUTERA" => 22,
  "TILAWAH REMAJA PUTERI" => 22,
  "TILAWAH TUNA NETRA PUTERA" => 48,
  "TILAWAH TUNA NETRA PUTERI" => 48,
  "TILAWAH DEWASA PUTERA" => 39,
  "TILAWAH DEWASA PUTERI" => 39,
  "1 JUZ DAN TILAWAH PUTERA" => 13,
  "1 JUZ DAN TILAWAH PUTERI" => 13,
  "5 JUZ DAN TILAWAH PUTERA" => 18,
  "5 JUZ DAN TILAWAH PUTERI" => 18,
  "10 JUZ PUTERA" => 20,
  "10 JUZ PUTERI" => 20,
  "20 JUZ PUTERA" => 20,
  "20 JUZ PUTERI" => 20,
  "30 JUZ PUTERA" => 21,
  "30 JUZ PUTERI" => 21,
  "MUJAWWAD DEWASA PUTERA" => 39,
  "MUJAWWAD DEWASA PUTERI" => 39,
  "MUROTTAL DEWASA PUTERA" => 39,
  "MUROTTAL DEWASA PUTERI" => 39,
  "MUROTTAL REMAJA PUTERA" => 22,
  "MUROTTAL REMAJA PUTERI" => 22,
  "NASKAH PUTERA" => 33,
  "NASKAH PUTERI" => 33,
  "HIASAN MUSHAF PUTERA" => 33,
  "HIASAN MUSHAF PUTERI" => 33,
  "DEKORASI PUTERA" => 33,
  "DEKORASI PUTERI" => 33,
  "KOTEMPORER PUTERA" => 33,
  "KOTEMPORER PUTERI" => 33,
  "KARYA TULIS ILMIAH AL-QURAN" => 22
];

// Query data peserta
$sql = "SELECT * FROM peserta";
if (!empty($where)) {
  $sql .= " WHERE " . implode(" AND ", $where);
}
$result = mysqli_query($conn, $sql);

// Cetak tabel Excel
echo "<table border='1'>
<tr>
  <th>No</th>
  <th>Nama</th>
  <th>No Peserta</th>
  <th>Desa</th>
  <th>Cabang</th>
  <th>Golongan</th>
  <th>Batas Usia</th>
  <th>Usia</th>
  <th>Jenis Kelamin</th>
  <th>Tempat Lahir</th>
  <th>Tanggal Lahir</th>
  <th>Alamat</th>
  <th>Alamat Domisili</th>
  <th>Makro</th>
  <th>Status Validasi Berkas</th>
</tr>";

$no = 1;
while($row = mysqli_fetch_assoc($result)){
  $tanggal_lahir = new DateTime($row['tanggal_lahir']);
  $patokan = new DateTime($tanggal_patokan);
  $usia = $tanggal_lahir->diff($patokan)->y;

  // Ambil batas usia sesuai cabang
  $cabang = $row['cabang_lomba'];
  $batasUsia = isset($batasUsiaCabang[$cabang]) ? $batasUsiaCabang[$cabang] . ' tahun' : 'Tidak ditentukan';

  echo "<tr>
    <td>$no</td>
    <td>{$row['nama']}</td>
    <td>{$row['no_peserta']}</td>
    <td>{$row['desa']}</td>
    <td>{$row['golongan_lomba']}</td>
    <td>{$cabang}</td>
    <td>{$batasUsia}</td>
    <td>{$usia} tahun</td>
    <td>{$row['jenis_kelamin']}</td>
    <td>{$row['tempat_lahir']}</td>
    <td>{$row['tanggal_lahir']}</td>
    <td>{$row['alamat']}</td>
    <td>{$row['alamat_domisili']}</td>
    <td>{$row['makro']}</td>
    <td>{$row['status_validasi']}</td>
  </tr>";
  $no++;
}

echo "</table>";
?>
