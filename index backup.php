<?php 
session_start();
include('config/db.php'); 

// Cek apakah sudah login
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}

// Ambil tanggal patokan dari tabel pengaturan
$patokan_result = mysqli_query($conn, "SELECT nilai FROM pengaturan WHERE nama='tanggal_patokan'");
$row = mysqli_fetch_assoc($patokan_result);
$tanggal_patokan = $row['nilai']; // format YYYY-MM-DD
?>
<!DOCTYPE html>
<html>
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Peserta MTQ</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .logout-btn {
      position: fixed;
      top: 20px;
      right: 20px;
      background-color: #bdc3c7;
      color: black;
      padding: 8px 12px;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }
    .logout-btn:hover {
      background-color: #95a5a6;
    }
    @media screen and (max-width: 768px) {
      table {
        font-size: 12px;
        overflow-x: auto;
        display: block;
      }
    }
  </style>
  <script>
    const batasUsiaCabang = {
      "FAHM AL-QURAN PUTERA": 16,
      "FAHM AL-QURAN PUTERI": 16,
      "SYARH AL-QURAN PUTERA": 16,
      "SYARH AL-QURAN PUTERI": 16,
      "TARTIL/MUROTTAL QURAN PUTERA":10,
      "TARTIL/MUROTTAL QURAN PUTERI":10,
      "TILAWAH ANAK-ANAK PUTERA": 13,
      "TILAWAH ANAK-ANAK PUTERI": 13,
      "TILAWAH REMAJA PUTERA": 22,
      "TILAWAH REMAJA PUTERI": 22,
      "TILAWAH TUNA NETRA PUTERA": 48,
      "TILAWAH TUNA NETRA PUTERI": 48,
      "TILAWAH DEWASA PUTERA": 39,
      "TILAWAH DEWASA PUTERI": 39,
      "1 JUZ DAN TILAWAH PUTERA": 13,
      "1 JUZ DAN TILAWAH PUTERI": 13,
      "5 JUZ DAN TILAWAH PUTERA": 18,
      "5 JUZ DAN TILAWAH PUTERI": 18,
      "10 JUZ PUTERA": 20,
      "10 JUZ PUTERI": 20,
      "20 JUZ PUTERA": 20,
      "20 JUZ PUTERI": 20,
      "30 JUZ PUTERA": 21,
      "30 JUZ PUTERI": 21,
      "MUJAWWAD DEWASA PUTERA": 39, 
      "MUJAWWAD DEWASA PUTERI": 39,
      "MUROTTAL DEWASA PUTERA":39,
      "MUROTTAL DEWASA PUTERI":39,
      "MUROTTAL REMAJA PUTERA":22,
      "MUROTTAL REMAJA PUTERI":22,
      "NASKAH PUTERA":33,
      "NASKAH PUTERI":33,
      "HIASAN MUSHAF PUTERA":33,
      "HIASAN MUSHAF PUTERI":33,
      "DEKORASI PUTERA":33,
      "DEKORASI PUTERI":33,
      "KOTEMPORER PUTERA":33,
      "KOTEMPORER PUTERI":33,
      "KARYA TULIS ILMIAH AL-QURAN":22
    };

    function updateCabangOptions() {
      const golonganSelect = document.getElementById("golongan");
      const cabangSelect = document.getElementById("cabang");
      const golongan = golonganSelect.value;

      fetch("get_cabang_by_golongan.php?golongan=" + encodeURIComponent(golongan))
        .then(response => response.json())
        .then(data => {
          cabangSelect.innerHTML = '<option value="">-- Pilih Cabang --</option>';
          data.forEach(cabang => {
            const option = document.createElement("option");
            option.value = cabang;
            option.textContent = cabang;
            cabangSelect.appendChild(option);
          });
        });

      cabangSelect.onchange = function () {
        const selectedCabang = cabangSelect.value;
        const batas = batasUsiaCabang[selectedCabang] ? batasUsiaCabang[selectedCabang] + ' tahun' : 'Tidak ditentukan';
        document.getElementById("batasan_display").innerText = batas;
      };
    }
  </script>
</head>
<body>
  <h2>SISTEM MANAJEMEN PENDATAAN PESERTA MTQ</h2>
  <h2>TINGKAT KECAMATAN TAJURHALANG</h2>
  <p><strong>Tanggal Patokan Usia:</strong> <?= date('d-m-Y', strtotime($tanggal_patokan)) ?> 
  | <a href="pengaturan.php">Pengaturan Usia</a></p>
  <a href="logout.php" class="logout-btn">Logout</a>

  <a href="tambah.php" style="margin-right:10px;">➕ Tambah Peserta</a>
  <a href="export_excel.php">📤 Export Keseluruhan</a>
  <a href="export_excel.php?search=<?= $_GET['search'] ?? '' ?>&desa=<?= $_GET['desa'] ?? '' ?>&golongan=<?= $_GET['golongan'] ?? '' ?>&cabang=<?= $_GET['cabang'] ?? '' ?>">📤 Export Golongan</a>

  <br><br>

  <!-- Form Filter -->
  <form method="GET" style="margin-bottom: 20px;">
    <input type="text" name="search" placeholder="Cari Nama..." value="<?= $_GET['search'] ?? '' ?>">

    <select name="desa">
      <option value="">-- Pilih Desa --</option>
      <?php
      $desa_query = mysqli_query($conn, "SELECT DISTINCT desa FROM peserta");
      while ($desa = mysqli_fetch_assoc($desa_query)) {
        $selected = ($_GET['desa'] ?? '') == $desa['desa'] ? 'selected' : '';
        echo "<option value='{$desa['desa']}' $selected>{$desa['desa']}</option>";
      }
      ?>
    </select>

    <select name="golongan" id="golongan" onchange="updateCabangOptions()">
      <option value="">-- Pilih Golongan --</option>
      <?php
      $golongan_query = mysqli_query($conn, "SELECT DISTINCT golongan_lomba FROM peserta");
      while ($g = mysqli_fetch_assoc($golongan_query)) {
        $selected = ($_GET['golongan'] ?? '') == $g['golongan_lomba'] ? 'selected' : '';
        echo "<option value='{$g['golongan_lomba']}' $selected>{$g['golongan_lomba']}</option>";
      }
      ?>
    </select>

    <select name="cabang" id="cabang">
      <option value="">-- Pilih Cabang --</option>
      <?php
      $cabang_query = mysqli_query($conn, "SELECT DISTINCT cabang_lomba FROM peserta");
      while ($c = mysqli_fetch_assoc($cabang_query)) {
        $selected = ($_GET['cabang'] ?? '') == $c['cabang_lomba'] ? 'selected' : '';
        echo "<option value='{$c['cabang_lomba']}' $selected>{$c['cabang_lomba']}</option>";
      }
      ?>
    </select>

    <span id="batasan_display" style="margin-left: 10px; font-weight: bold;"></span>

    <select name="status_validasi">
      <option value="">-- Status Validasi --</option>
      <option value="Belum Divalidasi" <?= ($_GET['status_validasi'] ?? '') == "Belum Divalidasi" ? "selected" : "" ?>>Belum Divalidasi</option>
      <option value="Sudah Divalidasi" <?= ($_GET['status_validasi'] ?? '') == "Sudah Divalidasi" ? "selected" : "" ?>>Sudah Divalidasi</option>
      <option value="Perlu Revisi" <?= ($_GET['status_validasi'] ?? '') == "Perlu Revisi" ? "selected" : "" ?>>Perlu Revisi</option>
    </select>

    <button type="submit">Filter</button>
    <a href="index.php" style="background: #c0392b; padding: 5px; color: white; text-decoration: none;">Reset</a>
  </form>

  <?php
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

    if (!empty($_GET['status_validasi'])) {
      $status = mysqli_real_escape_string($conn, $_GET['status_validasi']);
      $where[] = "status_validasi = '$status'";
    }

    $sql = "SELECT * FROM peserta";
    if (!empty($where)) {
      $sql .= " WHERE " . implode(" AND ", $where);
    }

    $result = mysqli_query($conn, $sql);
    $jumlah_peserta = mysqli_num_rows($result);

    echo "<p><strong>Jumlah Peserta:</strong> $jumlah_peserta orang</p>";
  ?>

  <table border="1" cellpadding="8" cellspacing="0">
    <tr style="background-color:#ecf0f1;">
      <th>No</th>
      <th>Nama</th>
      <th>No Peserta</th>
      <th>Desa</th>
      <th>Golongan</th>
      <th>Cabang</th>
      <th>Batasan Usia</th>
      <th>Jenis Kelamin</th>
      <th>Tempat Lahir</th>
      <th>Tanggal Lahir</th>
      <th>Usia</th>
      <th>Alamat</th>
      <th>Alamat Domisili</th>
      <th>Makro</th>
      <th>Status Validasi</th>
      <th>Aksi</th>
    </tr>
    <?php
    $no = 1;
    while ($row = mysqli_fetch_assoc($result)) {
      $tanggal_lahir = new DateTime($row['tanggal_lahir']);
      $patokan = new DateTime($tanggal_patokan);
      $usia = $tanggal_lahir->diff($patokan)->y;

      $batasanUsia = isset($row['cabang_lomba']) && isset($batasUsiaCabang[$row['cabang_lomba']]) ? $batasUsiaCabang[$row['cabang_lomba']] . ' tahun' : 'Tidak ditentukan';

      echo "<tr>
              <td>$no</td>
              <td>{$row['nama']}</td>
              <td>{$row['no_peserta']}</td>
              <td>{$row['desa']}</td>
              <td>{$row['golongan_lomba']}</td>
              <td>{$row['cabang_lomba']}</td>
              <td>$batasanUsia</td>
              <td>{$row['jenis_kelamin']}</td>
              <td>{$row['tempat_lahir']}</td>
              <td>{$row['tanggal_lahir']}</td>
              <td>$usia</td>
              <td>{$row['alamat']}</td>
              <td>{$row['alamat_domisili']}</td>
              <td>{$row['makro']}</td>
              <td>{$row['status_validasi']}</td>
              <td>
                <a href='edit.php?id={$row['id']}'>Edit</a> | 
                <a href='hapus.php?id={$row['id']}' onclick='return confirm(\"Yakin ingin menghapus?\")'>Hapus</a>
              </td>
            </tr>";
      $no++;
    }
    ?>
  </table>

  <footer style="margin-top: 40px; text-align: center; color: #888; font-size: 14px;">
    <hr>
    <p>© 2025 Fransisco. All rights reserved.</p>
  </footer>
</body>
</html>
