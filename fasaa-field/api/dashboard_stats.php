<?php
header("Content-Type: application/json");
include "koneksi.php";

// Hitung total jumlah booking
$query_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings");
$row_count = mysqli_fetch_assoc($query_count);

// Hitung total pendapatan (sum dari total_harga)
$query_income = mysqli_query($conn, "SELECT SUM(total_harga) as pendapatan FROM bookings");
$row_income = mysqli_fetch_assoc($query_income);

echo json_encode([
    "total_booking" => $row_count['total'],
    "total_pendapatan" => $row_income['pendapatan'] ?? 0
]);
?>