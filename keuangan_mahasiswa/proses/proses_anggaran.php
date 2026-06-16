<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
if (!isset($_SESSION['id_user'])) { header("Location: ../login.php"); exit(); }
$id_user = $_SESSION['id_user'];

$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? '';

if ($aksi == 'simpan') {
    $id_kategori   = (int)   $_POST['id_kategori'];
    $nominal_batas = (float) $_POST['nominal_batas'];
    $bulan         = str_pad((int)$_POST['bulan'], 2, '0', STR_PAD_LEFT);
    $tahun         = (int)   $_POST['tahun'];

    // Cek apakah sudah ada limit untuk kategori + bulan + tahun ini
    $cek = mysqli_query($koneksi,
        "SELECT id_anggaran FROM tb_anggaran
         WHERE id_user='$id_user' AND id_kategori='$id_kategori'
           AND bulan='$bulan' AND tahun='$tahun'");

    if (mysqli_num_rows($cek) > 0) {
        // Update
        $existing = mysqli_fetch_assoc($cek);
        mysqli_query($koneksi,
            "UPDATE tb_anggaran SET nominal_batas='$nominal_batas'
             WHERE id_anggaran='{$existing['id_anggaran']}'");
        $_SESSION['msg'] = "Limit berhasil diperbarui!";
    } else {
        // Insert baru
        mysqli_query($koneksi,
            "INSERT INTO tb_anggaran (id_user, id_kategori, bulan, tahun, nominal_batas)
             VALUES ('$id_user', '$id_kategori', '$bulan', '$tahun', '$nominal_batas')");
        $_SESSION['msg'] = "Limit berhasil ditambahkan!";
    }
    $_SESSION['msg_type'] = "success";
}

if ($aksi == 'hapus') {
    $id = (int) $_GET['id'];
    mysqli_query($koneksi,
        "DELETE FROM tb_anggaran WHERE id_anggaran='$id' AND id_user='$id_user'");
    $_SESSION['msg'] = "Limit berhasil dihapus!";
    $_SESSION['msg_type'] = "success";
}

header("Location: ../pages/anggaran.php");
exit();
?>