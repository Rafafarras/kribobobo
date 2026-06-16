<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../register.php");
    exit();
}

$nama      = trim($_POST['nama']);
$email     = trim($_POST['email']);
$password  = trim($_POST['password']);
$konfirmasi = trim($_POST['konfirmasi']);

// Validasi
if (empty($nama) || empty($email) || empty($password)) {
    $_SESSION['error'] = "Semua field wajib diisi!";
    header("Location: ../register.php");
    exit();
}

if (strlen($password) < 6) {
    $_SESSION['error'] = "Password minimal 6 karakter!";
    header("Location: ../register.php");
    exit();
}

if ($password !== $konfirmasi) {
    $_SESSION['error'] = "Konfirmasi password tidak cocok!";
    header("Location: ../register.php");
    exit();
}

// Cek email sudah terdaftar
$email_esc = mysqli_real_escape_string($koneksi, $email);
$cek = mysqli_query($koneksi, "SELECT id_user FROM tb_user WHERE email = '$email_esc'");
if (mysqli_num_rows($cek) > 0) {
    $_SESSION['error'] = "Email sudah terdaftar!";
    header("Location: ../register.php");
    exit();
}

// Simpan user baru
$nama_esc  = mysqli_real_escape_string($koneksi, $nama);
$pass_hash = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO tb_user (nama, email, password) 
          VALUES ('$nama_esc', '$email_esc', '$pass_hash')";

if (mysqli_query($koneksi, $query)) {
    // Buat kategori default untuk user baru
    $id_user = mysqli_insert_id($koneksi);
    $kategori_default = [
        ['Uang Saku',     'pemasukan',   '#0F6E56'],
        ['Beasiswa',      'pemasukan',   '#2980b9'],
        ['Freelance',     'pemasukan',   '#8e44ad'],
        ['Makan',         'pengeluaran', '#e74c3c'],
        ['Transportasi',  'pengeluaran', '#e67e22'],
        ['Kebutuhan',     'pengeluaran', '#f39c12'],
        ['Hiburan',       'pengeluaran', '#9b59b6'],
        ['Kesehatan',     'pengeluaran', '#1abc9c'],
        ['Lainnya',       'pengeluaran', '#95a5a6'],
    ];
    foreach ($kategori_default as $kat) {
        $n = mysqli_real_escape_string($koneksi, $kat[0]);
        $j = $kat[1];
        $w = $kat[2];
        mysqli_query($koneksi, "INSERT INTO tb_kategori (id_user, nama_kategori, jenis, warna) 
                                VALUES ('$id_user', '$n', '$j', '$w')");
    }

    $_SESSION['success'] = "Akun berhasil dibuat! Silakan login.";
    header("Location: ../login.php");
} else {
    $_SESSION['error'] = "Gagal membuat akun. Coba lagi!";
    header("Location: ../register.php");
}
exit();
?>