<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../login.php");
    exit();
}

$email    = trim($_POST['email']);
$password = trim($_POST['password']);

if (empty($email) || empty($password)) {
    $_SESSION['error'] = "Email dan password wajib diisi!";
    header("Location: ../login.php");
    exit();
}

$email = mysqli_real_escape_string($koneksi, $email);
$query = "SELECT * FROM tb_user WHERE email = '$email' LIMIT 1";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) === 1) {
    $user = mysqli_fetch_assoc($result);
    if (password_verify($password, $user['password'])) {
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama']    = $user['nama'];
        $_SESSION['email']   = $user['email'];
        header("Location: ../pages/dashboard.php");
        exit();
    }
}

$_SESSION['error'] = "Email atau password salah!";
header("Location: ../login.php");
exit();
?>