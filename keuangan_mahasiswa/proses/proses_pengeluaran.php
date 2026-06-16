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

    // Cek limit pengeluaran kategori ini bulan berjalan
    $bulan = date('m', strtotime($tanggal));
    $tahun = date('Y', strtotime($tanggal));

    $q_limit = mysqli_query($koneksi,
        "SELECT nominal_batas FROM tb_anggaran
         WHERE id_user='$id_user' AND id_kategori='$id_kategori'
           AND bulan='$bulan' AND tahun='$tahun'");

    if (mysqli_num_rows($q_limit) > 0) {
        $limit = mysqli_fetch_assoc($q_limit)['nominal_batas'];
        $q_total = mysqli_query($koneksi,
            "SELECT COALESCE(SUM(nominal),0) as total FROM tb_pengeluaran
             WHERE id_user='$id_user' AND id_kategori='$id_kategori'
               AND MONTH(tanggal)='$bulan' AND YEAR(tanggal)='$tahun'");
        $total_sudah = mysqli_fetch_assoc($q_total)['total'];

        if (($total_sudah + $nominal) > $limit) {
            $sisa = $limit - $total_sudah;
            $_SESSION['msg'] = "⚠️ Peringatan: Pengeluaran ini melebihi limit! Sisa limit Rp " . number_format($sisa, 0, ',', '.');
            $_SESSION['msg_type'] = "warning";
            // Tetap simpan tapi beri peringatan
        }
    }

    if ($nominal <= 0) {
        $_SESSION['msg'] = "Nominal harus lebih dari 0!";
        $_SESSION['msg_type'] = "danger";
    } else {
        mysqli_query($koneksi,
            "INSERT INTO tb_pengeluaran (id_user, id_kategori, nominal, tanggal, keterangan)
             VALUES ('$id_user', '$id_kategori', '$nominal', '$tanggal', '$keterangan')");
        if (!isset($_SESSION['msg'])) {
            $_SESSION['msg'] = "Pengeluaran berhasil ditambahkan!";
            $_SESSION['msg_type'] = "success";
        }
    }
}

if ($aksi == 'hapus') {
    $id = (int) $_GET['id'];
    mysqli_query($koneksi,
        "DELETE FROM tb_pengeluaran WHERE id_pengeluaran='$id' AND id_user='$id_user'");
    $_SESSION['msg'] = "Data berhasil dihapus!";
    $_SESSION['msg_type'] = "success";
}

header("Location: ../pages/pengeluaran.php");
exit();
?>