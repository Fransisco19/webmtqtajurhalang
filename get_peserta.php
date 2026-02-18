<?php
session_start();
include('config/db.php');
if (!isset($_SESSION['login'])) {
  http_response_code(403);
  exit;
}

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM peserta WHERE id=$id");
if ($row = mysqli_fetch_assoc($result)) {
  echo json_encode($row);
} else {
  echo json_encode(null);
}
?>