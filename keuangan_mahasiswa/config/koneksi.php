<?php
$host     = "localhost";
$user     = "root";
$password = "";
$database = "db_keuangan_mahasiswa";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset agar karakter Indonesia tampil dengan benar
mysqli_set_charset($koneksi, "utf8");
?>