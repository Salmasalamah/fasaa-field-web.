<?php
include 'koneksi.php';

// Menangkap data dari form edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nama = $_POST['nama_penyewa'];
    $tanggal = $_POST['tanggal_main'];

    // Update ke database
    $query = mysqli_query($conn, "UPDATE bookings SET nama_penyewa='$nama', tanggal_main='$tanggal' WHERE id='$id'");

    if ($query) {
        echo json_encode(['status' => 'success', 'message' => 'Data berhasil diupdate!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal update data.']);
    }
}
?>