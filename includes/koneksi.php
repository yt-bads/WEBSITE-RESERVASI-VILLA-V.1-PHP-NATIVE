<?php
// File: includes/koneksi.php
// Konfigurasi untuk koneksi ke database

$db_host = "localhost";    // Biasanya "localhost"
$db_user = "root";         // User default XAMPP
$db_pass = "";             // Password default XAMPP kosong
$db_name = "db_villa_bragi"; // Nama database yang sudah dibuat

// Membuat koneksi
$koneksi = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Memeriksa koneksi
if ($koneksi->connect_error) {
    // Jika koneksi gagal, hentikan eksekusi dan tampilkan pesan error
    die("Koneksi ke database gagal: " . $koneksi->connect_error);
}

// Mengatur character set ke utf8mb4 untuk mendukung karakter yang lebih luas
$koneksi->set_charset("utf8mb4");

?>
