<?php 
session_start();
include('config/db.php'); 

if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}

$patokan_result = mysqli_query($conn, "SELECT nilai FROM pengaturan WHERE nama='tanggal_patokan'");
$row = mysqli_fetch_assoc($patokan_result);
$tanggal_patokan = $row['nilai'];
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
    .overage {
      background-color: #fff3cd;
    }
    .modal {
      display: none;
      position: fixed;
      z-index: 9999;
      left: 0; top: 0; width: 100%; height: 100%;
      background-color: rgba(0,0,0,0.5);
    }
    .modal-content {
      background-color: #fff;
      margin: 5% auto;
      padding: 20px;
      width: 90%;
      max-width: 600px;
      border-radius: 8px;
    }
    .close {
      float: right;
      font-size: 20px;
      font-weight: bold;
      cursor: pointer;
    }
  </style>
  <script>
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
    }
  </script>
</head>
<body>
<div class="header-container">
  <img src="logo.png" alt="Logo" class="logo">
  <div class="judul-header">
    <h2>SISTEM MANAJEMEN PENDATAAN PESERTA MTQ</h2>
    <h2>TINGKAT KECAMATAN TAJURHALANG</h2>
  </div>
</div>
<hr>
  <p><strong>Tanggal Patokan Usia:</strong> <?= date('d-m-Y', strtotime($tanggal_patokan)) ?> 
  | <a href="pengaturan.php">Pengaturan Usia</a></p>
  <a href="logout.php" class="logout-btn">Logout</a>

  <a href="#" onclick="openTambahModal()" style="margin-right:10px;">➕ Tambah Peserta</a>
  <a href="export_excel.php">📤 Export Keseluruhan</a>
  <a href="export_excel.php?search=<?= $_GET['search'] ?? '' ?>&desa=<?= $_GET['desa'] ?? '' ?>&golongan=<?= $_GET['golongan'] ?? '' ?>&cabang=<?= $_GET['cabang'] ?? '' ?>">📤 Export Golongan</a>
  <a href="laporan.php" class="btn btn-success">Laporan Peserta</a>

  <br><br>

 <!-- Modal Tambah -->
<div id="modalTambah" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('modalTambah')">&times;</span>
    <h3>Tambah Peserta MTQ</h3>
    <form id="formTambah">
      <input type="text" name="nama" placeholder="Nama" required><br><br>
      <input type="text" name="no_peserta" placeholder="No Peserta" required><br><br>
      <input type="text" name="desa" placeholder="Desa" required><br><br>

      <label>Golongan Lomba:</label><br>
      <select name="golongan_lomba" id="golongan_lomba_modal" onchange="updateCabang()" required>
        <option value="">-- Pilih Golongan --</option>
        <option value="HAFALAN AL-QURAN">HAFALAN AL-QURAN</option>
        <option value="TILAWAH AL-QURAN">TILAWAH AL-QURAN</option>
        <option value="QIROAT AL-QURAN">QIROAT AL-QURAN</option>
        <option value="FAHM AL-QURAN">FAHM AL-QURAN</option>
        <option value="SYARH AL-QURAN">SYARH AL-QURAN</option>
        <option value="KHATH AL-QURAN">KHATH AL-QURAN</option>
        <option value="KARYA TULIS ILMIAH AL-QURAN">KARYA TULIS ILMIAH AL-QURAN</option>
      </select><br><br>

      <label>Cabang Lomba:</label><br>
      <select name="cabang_lomba" id="cabang_lomba_modal" required>
        <option value="">-- Pilih Cabang --</option>
      </select><br><br>

      <label>Jenis Kelamin:</label><br>
      <select name="jenis_kelamin" required>
        <option value="">-- Pilih --</option>
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
      </select><br><br>

      <input type="text" name="tempat_lahir" placeholder="Tempat Lahir" required><br><br>
      <input type="date" name="tanggal_lahir" required><br><br>
      <input type="text" name="alamat" placeholder="Alamat" required><br><br>
      <input type="text" name="alamat_domisili" placeholder="Alamat Domisili" required><br><br>
      <input type="text" name="makro" placeholder="Makro" required><br><br>

      <label>Status Validasi:</label><br>
      <select name="status_validasi" required>
        <option value="Belum Divalidasi">Belum Divalidasi</option>
        <option value="Sudah Divalidasi">Sudah Divalidasi</option>
        <option value="Perlu Revisi">Perlu Revisi</option>
      </select><br><br>

      <button type="submit">Simpan</button>
    </form>
  </div>
</div>

<script>
  const cabangOptions = {
    "HAFALAN AL-QURAN": [
      "1 JUZ DAN TILAWAH PUTERA", "1 JUZ DAN TILAWAH PUTERI",
      "5 JUZ DAN TILAWAH PUTERA", "5 JUZ DAN TILAWAH PUTERI",
      "10 JUZ PUTERA", "10 JUZ PUTERI", "20 JUZ PUTERA", "20 JUZ PUTERI",
      "30 JUZ PUTERA", "30 JUZ PUTERI"
    ],
    "TILAWAH AL-QURAN": [
      "TARTIL/MUROTTAL QURAN PUTERA", "TARTIL/MUROTTAL QURAN PUTERI",
      "TILAWAH ANAK-ANAK PUTERA", "TILAWAH ANAK-ANAK PUTERI",
      "TILAWAH REMAJA PUTERA", "TILAWAH REMAJA PUTERI",
      "TILAWAH DEWASA PUTERA", "TILAWAH DEWASA PUTERI",
      "TILAWAH TUNA NETRA PUTERA", "TILAWAH TUNA NETRA PUTERI"
    ],
    "QIROAT AL-QURAN": [
      "MUJAWWAD DEWASA PUTERA", "MUJAWWAD DEWASA PUTERI",
      "MUROTTAL DEWASA PUTERA", "MUROTTAL DEWASA PUTERI",
      "MUROTTAL REMAJA PUTERA", "MUROTTAL REMAJA PUTERI"
    ],
    "FAHM AL-QURAN": ["FAHM AL-QURAN PUTERA", "FAHM AL-QURAN PUTERI"],
    "SYARH AL-QURAN": ["SYARH AL-QURAN PUTERA", "SYARH AL-QURAN PUTERI"],
    "KHATH AL-QURAN": [
      "NASKAH PUTERA", "NASKAH PUTERI",
      "HIASAN MUSHAF PUTERA", "HIASAN MUSHAF PUTERI",
      "DEKORASI PUTERA", "DEKORASI PUTERI",
      "KOTEMPORER PUTERA", "KOTEMPORER PUTERI"
    ],
    "KARYA TULIS ILMIAH AL-QURAN": ["KARYA TULIS ILMIAH AL-QURAN"]
  };

  function updateCabang() {
    const golongan = document.getElementById('golongan_lomba_modal').value;
    const cabangSelect = document.getElementById('cabang_lomba_modal');
    cabangSelect.innerHTML = '<option value="">-- Pilih Cabang --</option>';
    if (cabangOptions[golongan]) {
      cabangOptions[golongan].forEach(function(cabang) {
        const opt = document.createElement("option");
        opt.value = cabang;
        opt.text = cabang;
        cabangSelect.appendChild(opt);
      });
    }
  }

  function openTambahModal() {
    document.getElementById("modalTambah").style.display = "block";
  }

  function closeModal(id) {
    document.getElementById(id).style.display = "none";
  }

  document.getElementById("formTambah").addEventListener("submit", function(e) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);
    fetch("tambah_ajax.php", {
      method: "POST",
      body: formData
    })
    .then(res => res.text())
    .then(res => {
      if (res.trim() === "OK") {
        alert("Data berhasil ditambahkan!");
        closeModal('modalTambah');
        location.reload();
      } else {
        alert("Gagal: " + res);
      }
    });
  });
</script>

<!-- Modal Edit -->
<div id="modalEdit" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('modalEdit')">&times;</span>
    <h3>Edit Peserta MTQ</h3>
    <form id="formEdit">
      <input type="hidden" name="id" id="edit_id">
      <input type="text" name="nama" id="edit_nama" placeholder="Nama" required><br><br>
      <input type="text" name="no_peserta" id="edit_no_peserta" placeholder="No Peserta" required><br><br>
      <input type="text" name="desa" id="edit_desa" placeholder="Desa" required><br><br>

      <label>Golongan Lomba:</label><br>
      <select name="golongan_lomba" id="edit_golongan_lomba" onchange="updateCabangEdit()" required>
        <option value="">-- Pilih Golongan --</option>
        <option value="HAFALAN AL-QURAN">HAFALAN AL-QURAN</option>
        <option value="TILAWAH AL-QURAN">TILAWAH AL-QURAN</option>
        <option value="QIROAT AL-QURAN">QIROAT AL-QURAN</option>
        <option value="FAHM AL-QURAN">FAHM AL-QURAN</option>
        <option value="SYARH AL-QURAN">SYARH AL-QURAN</option>
        <option value="KHATH AL-QURAN">KHATH AL-QURAN</option>
        <option value="KARYA TULIS ILMIAH AL-QURAN">KARYA TULIS ILMIAH AL-QURAN</option>
      </select><br><br>

      <label>Cabang Lomba:</label><br>
      <select name="cabang_lomba" id="edit_cabang_lomba" required>
        <option value="">-- Pilih Cabang --</option>
      </select><br><br>

      <label>Jenis Kelamin:</label><br>
      <select name="jenis_kelamin" id="edit_jenis_kelamin" required>
        <option value="">-- Pilih --</option>
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
      </select><br><br>

      <input type="text" name="tempat_lahir" id="edit_tempat_lahir" placeholder="Tempat Lahir" required><br><br>
      <input type="date" name="tanggal_lahir" id="edit_tanggal_lahir" required><br><br>
      <input type="text" name="alamat" id="edit_alamat" placeholder="Alamat" required><br><br>
      <input type="text" name="alamat_domisili" id="edit_alamat_domisili" placeholder="Alamat Domisili" required><br><br>
      <input type="text" name="makro" id="edit_makro" placeholder="Makro" required><br><br>

      <label>Status Validasi:</label><br>
      <select name="status_validasi" id="edit_status_validasi" required>
        <option value="Belum Divalidasi">Belum Divalidasi</option>
        <option value="Sudah Divalidasi">Sudah Divalidasi</option>
        <option value="Perlu Revisi">Perlu Revisi</option>
      </select><br><br>

      <button type="submit">Simpan Perubahan</button>
    </form>
  </div>
</div>

<script>
function updateCabangEdit() {
  const golongan = document.getElementById('edit_golongan_lomba').value;
  const cabangSelect = document.getElementById('edit_cabang_lomba');
  cabangSelect.innerHTML = '<option value="">-- Pilih Cabang --</option>';
  if (cabangOptions[golongan]) {
    cabangOptions[golongan].forEach(function(cabang) {
      const opt = document.createElement("option");
      opt.value = cabang;
      opt.text = cabang;
      cabangSelect.appendChild(opt);
    });
  }
}

function openEditModal(id) {
  fetch("get_peserta.php?id=" + id)
    .then(response => response.json())
    .then(data => {
      document.getElementById("edit_id").value = data.id;
      document.getElementById("edit_nama").value = data.nama;
      document.getElementById("edit_no_peserta").value = data.no_peserta;
      document.getElementById("edit_desa").value = data.desa;
      document.getElementById("edit_golongan_lomba").value = data.golongan_lomba;
      updateCabangEdit();
      document.getElementById("edit_cabang_lomba").value = data.cabang_lomba;
      document.getElementById("edit_jenis_kelamin").value = data.jenis_kelamin;
      document.getElementById("edit_tempat_lahir").value = data.tempat_lahir;
      document.getElementById("edit_tanggal_lahir").value = data.tanggal_lahir;
      document.getElementById("edit_alamat").value = data.alamat;
      document.getElementById("edit_alamat_domisili").value = data.alamat_domisili;
      document.getElementById("edit_makro").value = data.makro;
      document.getElementById("edit_status_validasi").value = data.status_validasi;
      document.getElementById("modalEdit").style.display = "block";
    });
}

document.getElementById("formEdit").addEventListener("submit", function(e) {
  e.preventDefault();
  const formData = new FormData(this);
  fetch("edit_ajax.php", {
    method: "POST",
    body: formData
  })
  .then(res => res.text())
  .then(res => {
    if (res.trim() === "OK") {
      alert("Data berhasil diperbarui!");
      closeModal('modalEdit');
      location.reload();
    } else {
      alert("Gagal: " + res);
    }
  });
});
</script>


  <!-- Filter -->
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
      <th>Cabang</th>
      <th>Golongan</th>
      <th>Jenis Kelamin</th>
      <th>Tempat Lahir</th>
      <th>Tanggal Lahir</th>
      <th>Usia</th>
      <th>Batas Usia</th>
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
    
      // Ambil batas usia dari tabel batas_usia_cabang
      $cabang = mysqli_real_escape_string($conn, $row['cabang_lomba']);
      $batas_query = mysqli_query($conn, "SELECT batas_usia FROM batas_usia_cabang WHERE nama_cabang = '$cabang'");
      $batas_row = mysqli_fetch_assoc($batas_query);
      $batas_usia = $batas_row['batas_usia'] ?? '-';
    
      $row_class = ($batas_usia !== '-' && $usia > $batas_usia) ? "overage" : "";
    
      echo "<tr class='$row_class'>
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
        <td>$batas_usia</td>
        <td>{$row['alamat']}</td>
        <td>{$row['alamat_domisili']}</td>
        <td>{$row['makro']}</td>
        <td>{$row['status_validasi']}</td>
        <td>
          <button type='button' onclick='openEditModal({$row['id']})'>Edit</button> | 
          <a href='hapus.php?id={$row['id']}' onclick='return confirm(\"Yakin ingin menghapus?\")'>Hapus</a>
        </td>
      </tr>";
    
      $no++;
    } // <- ✅ ini penutup while wajib
    ?>
    </table>
    
    <footer style="margin-top: 40px; text-align: center; color: #888; font-size: 14px;">
      <hr>
      <p>© 2025 Fransisco. All rights reserved.</p>
    </footer>
    </body>
    </html>    