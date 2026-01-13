<?php
header("Content-Type: application/json");
include "koneksi.php";

// Ambil semua data dari tabel layanan
$sql = "SELECT * FROM layanan";
$result = mysqli_query($conn, $sql);
$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
?>