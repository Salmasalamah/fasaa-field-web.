<?php
header("Content-Type: application/json");
include "koneksi.php";

// Cek apakah 'nomor_lapangan' ada (sesuai name di dashboard.php terbaru)
if (isset($_POST['nama_penyewa']) && isset($_POST['nomor_lapangan'])) {
    
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_penyewa']);
    $layanan  = mysqli_real_escape_string($conn, $_POST['layanan']);
    $lapangan = mysqli_real_escape_string($conn, $_POST['nomor_lapangan']); // Menangkap 'nomor_lapangan'
    $tanggal  = mysqli_real_escape_string($conn, $_POST['tanggal_main']);
    $harga    = mysqli_real_escape_string($conn, $_POST['total_harga']);

    // Di sini 'nomor_lapangan' disimpan ke kolom 'nama_lapangan' (sesuai DB)
    $sql = "INSERT INTO bookings (nama_penyewa, layanan, nama_lapangan, tanggal_main, total_harga) 
            VALUES ('$nama', '$layanan', '$lapangan', '$tanggal', '$harga')";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(["status" => "success", "message" => "Booking Berhasil Disimpan!"]);
    } else {
        echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
    }
} else {
    // Pesan ini yang muncul di gambar kamu karena variabel POST tidak cocok
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap. Pastikan semua field terisi."]);
}
?>