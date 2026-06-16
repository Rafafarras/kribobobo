<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

// Cek apakah sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit();
}

$id_user  = $_SESSION['id_user'];
$nama     = $_SESSION['nama'];
$inisial  = strtoupper(substr($nama, 0, 1));
$halaman  = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KeuanganKu - <?= ucfirst($halaman) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>