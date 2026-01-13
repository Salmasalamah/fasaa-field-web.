<?php
ob_start(); // Memulai buffer untuk mencegah teks bocor
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = mysqli_query($conn, "DELETE FROM bookings WHERE id = '$id'");

    if ($query) {
        // Langsung pindah halaman tanpa nunggu teks muncul
        header("Location: ../booking_list.php?status=deleted");
        exit();
    } else {
        echo "Gagal menghapus.";
    }
}
?>