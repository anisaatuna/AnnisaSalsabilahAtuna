<?php
$host     = "localhost";     // Ganti sesuai host server
$user     = "root";          // Username database kamu
$password = "";              // Password database kamu (kosongkan jika default XAMPP)
$database = "nisa"; // Ganti dengan nama database kamu

$conn = new mysqli($host, $user, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}
