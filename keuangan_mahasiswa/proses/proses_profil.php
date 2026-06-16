<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
if (!isset($_SESSION['id_user'])) { header("Location: ../login.php"); exit(); }
$id_user = $_SESSION['id_user'];

$nama      = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
$email     = mysqli_real_escape_string($koneksi, trim($_POST['email']));
$password  = trim($_POST['password']);
$konfirmasi = trim($_POST['konfirmasi']);

if (empty($nama) || empty($email)) {
    $_SESSION['msg'] = "Nama dan email wajib diisi!";
    $_SESSION['msg_type'] = "danger";
    header("Location: ../pages/profil.php");
    exit();
}

// Cek email duplikat (selain milik sendiri)
$cek = mysqli_query($koneksi,
    "SELECT id_user FROM tb_user WHERE email='$email' AND id_user != '$id_user'");
if (mysqli_num_rows($cek) > 0) {
    $_SESSION['msg'] = "Email sudah digunakan akun lain!";
    $_SESSION['msg_type'] = "danger";
    header("Location: ../pages/profil.php");
    exit();
}

if (!empty($password)) {
    if (strlen($password) < 6) {
        $_SESSION['msg'] = "Password minimal 6 karakter!";
        $_SESSION['msg_type'] = "danger";
        header("Location: ../pages/profil.php");
        exit();
    }
    if ($password !== $konfirmasi) {
        $_SESSION['msg'] = "Konfirmasi password tidak cocok!";
        $_SESSION['msg_type'] = "danger";
        header("Location: ../pages/profil.php");
        exit();
    }
    $pass_hash = password_hash($password, PASSWORD_DEFAULT);
    mysqli_query($koneksi,
        "UPDATE tb_user SET nama='$nama', email='$email', password='$pass_hash'
         WHERE id_user='$id_user'");
} else {
    mysqli_query($koneksi,
        "UPDATE tb_user SET nama='$nama', email='$email' WHERE id_user='$id_user'");
}

$_SESSION['nama']  = $nama;
$_SESSION['email'] = $email;
$_SESSION['msg']   = "Profil berhasil diperbarui!";
$_SESSION['msg_type'] = "success";
header("Location: ../pages/profil.php");
exit();
?>