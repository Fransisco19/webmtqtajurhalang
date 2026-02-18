<?php
include('config/db.php');
?>

<!DOCTYPE html>
<html>
<head>
  <title>Laporan Peserta MTQ</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 30px;
    }
    table {
      border-collapse: collapse;
      width: 100%;
      margin-bottom: 40px;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 6px;
      text-align: left;
    }
    th {
      background-color: #f0f0f0;
    }
    h2 {
      margin-top: 40px;
    }
    h3 {
      margin-top: 20px;
      color: #444;
    }
    footer {
      margin-top: 60px;
      font-size: 13px;
      text-align: center;
      color: #777;
    }

    .print-button {
      margin-bottom: 20px;
    }

    @media print {
      .print-button {
        display: none;
      }
    }
  </style>
</head>
<body>

  <div class="print-button">
    <button onclick="window.print()">🖨️ Cetak PDF</button>
  </div>

  <h1>Laporan Jumlah Peserta MTQ Kecamatan Tajurhalang</h1>

  <?php
  // Ambil semua golongan
  $golongan_query = mysqli_query($conn, "SELECT DISTINCT golongan_lomba FROM peserta ORDER BY golongan_lomba");
  while ($golongan = mysqli_fetch_assoc($golongan_query)) {
    $gol = $golongan['golongan_lomba'];
    echo "<h2>Golongan: " . htmlspecialchars($gol) . "</h2>";

    // Ambil semua cabang untuk golongan ini
    $cabang_query = mysqli_query($conn, "SELECT DISTINCT cabang_lomba FROM peserta WHERE golongan_lomba='$gol' ORDER BY cabang_lomba");

    while ($cabang = mysqli_fetch_assoc($cabang_query)) {
      $cab = $cabang['cabang_lomba'];
      echo "<h3>Cabang: " . htmlspecialchars($cab) . "</h3>";

      // Hitung jumlah per desa
      $jumlah_query = mysqli_query($conn, "
        SELECT desa, COUNT(*) AS jumlah 
        FROM peserta 
        WHERE golongan_lomba='$gol' AND cabang_lomba='$cab' 
        GROUP BY desa 
        ORDER BY desa
      ");

      echo "<table>
              <tr>
                <th>No</th>
                <th>Desa</th>
                <th>Jumlah Peserta</th>
              </tr>";
      $no = 1;
      $total = 0;
      while ($row = mysqli_fetch_assoc($jumlah_query)) {
        echo "<tr>
                <td>" . $no++ . "</td>
                <td>" . htmlspecialchars($row['desa']) . "</td>
                <td>" . $row['jumlah'] . "</td>
              </tr>";
        $total += $row['jumlah'];
      }
      echo "<tr>
              <th colspan='2'>Total</th>
              <th>$total</th>
            </tr>";
      echo "</table>";
    }
  }
  ?>

  <!-- Tambahan: Laporan Jumlah Peserta per Desa -->
  <h2>Jumlah Total Peserta per Desa (Semua Golongan dan Cabang)</h2>
  <?php
  $desa_query = mysqli_query($conn, "
    SELECT desa, COUNT(*) AS jumlah 
    FROM peserta 
    GROUP BY desa 
    ORDER BY desa
  ");
  echo "<table>
          <tr>
            <th>No</th>
            <th>Desa</th>
            <th>Jumlah Peserta</th>
          </tr>";
  $no = 1;
  $grand_total = 0;
  while ($row = mysqli_fetch_assoc($desa_query)) {
    echo "<tr>
            <td>" . $no++ . "</td>
            <td>" . htmlspecialchars($row['desa']) . "</td>
            <td>" . $row['jumlah'] . "</td>
          </tr>";
    $grand_total += $row['jumlah'];
  }
  echo "<tr>
          <th colspan='2'>Total Keseluruhan</th>
          <th>$grand_total</th>
        </tr>";
  echo "</table>";
  ?>

  <footer>
    © <?= date('Y') ?> MTQ Tajurhalang. All rights reserved.
  </footer>
</body>
</html>
