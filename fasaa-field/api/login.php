<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// 1. Hubungkan ke database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_fasaa_field"; // Harus sama persis dengan di phpMyAdmin kamu

$conn = mysqli_connect($host, $user, $pass, $db);

// 2. Ambil data dari form login
// Perhatikan: di screenshot kamu nama kolomnya 'user name' (pakai spasi)
$username = $_POST['username'];
$password = $_POST['password'];

// 3. Cari di database
// Sesuai screenshot kamu: tabelnya 'users', kolomnya 'user name' dan 'password'
$sql = "SELECT * FROM users WHERE `user name`='$username' AND `password`='$password'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    echo json_encode([
        "status" => "success",
        "username" => $row['user name']
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Username atau Password salah!"
    ]);
}
?>