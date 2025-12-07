<?php
// Konfigurasi koneksi database
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'spk_dbcoba_v4';
$port = 3306;

// Membuat koneksi ke MySQL
$conn = new mysqli($host, $user, $password, $database, $port);

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

// Koneksi siap digunakan
?>
