<?php
include("config/db.php");

if (isset($_GET['golongan'])) {
  $golongan = mysqli_real_escape_string($conn, $_GET['golongan']);
  $query = "SELECT cabang FROM golongan_cabang WHERE golongan = '$golongan'";
  $result = mysqli_query($conn, $query);

  echo '<option value="">-- Pilih Cabang --</option>';
  while ($row = mysqli_fetch_assoc($result)) {
    echo "<option value=\"{$row['cabang']}\">{$row['cabang']}</option>";
  }
}
?>