<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
if (!isset($_SESSION['id_user'])) { header("Location: ../login.php"); exit(); }
$id_user = $_SESSION['id_user'];

$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? '';

if ($aksi == 'tambah') {
    $nominal     = (float) $_POST['nominal'];
    $id_kategori = (int)   $_POST['id_kategori'];
    $tanggal     = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $keterangan  = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    if ($nominal <= 0) {
        $_SESSION['msg'] = "Nominal harus lebih dari 0!";
        $_SESSION['msg_type'] = "danger";
    } else {
        mysqli_query($koneksi,
            "INSERT INTO tb_pemasukan (id_user, id_kategori, nominal, tanggal, keterangan)
             VALUES ('$id_user', '$id_kategori', '$nominal', '$tanggal', '$keterangan')");
        $_SESSION['msg'] = "Pemasukan berhasil ditambahkan!";
        $_SESSION['msg_type'] = "success";
    }
}

if ($aksi == 'hapus') {
    $id = (int) $_GET['id'];
    mysqli_query($koneksi,
        "DELETE FROM tb_pemasukan WHERE id_pemasukan='$id' AND id_user='$id_user'");
    $_SESSION['msg'] = "Data berhasil dihapus!";
    $_SESSION['msg_type'] = "success";
}

header("Location: ../pages/pemasukan.php");
exit();
?>