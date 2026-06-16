<?php
require_once __DIR__ . '/../includes/header.php';

$msg = $_SESSION['msg'] ?? '';
$msg_type = $_SESSION['msg_type'] ?? '';
unset($_SESSION['msg'], $_SESSION['msg_type']);

$user = mysqli_fetch_assoc(mysqli_query($koneksi,
    "SELECT * FROM tb_user WHERE id_user='$id_user'"));
?>

<?php include __DIR__ . '/../includes/navbar.php'; ?>
<?php include __DIR__ . '/../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="page-header">
        <h4>👤 Profil Saya</h4>
        <p>Kelola informasi akun kamu</p>
    </div>

    <?php if ($msg): ?>
        <div class="alert alert-<?= $msg_type ?>"><?= $msg ?></div>
    <?php endif; ?>

    <div class="card" style="max-width:480px">
        <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid #f0f0f0">
            <div style="width:56px;height:56px;border-radius:50%;background:#0F6E56;display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:700;color:white">
                <?= strtoupper(substr($user['nama'],0,1)) ?>
            </div>
            <div>
                <div style="font-size:16px;font-weight:600"><?= htmlspecialchars($user['nama']) ?></div>
                <div style="font-size:13px;color:#888"><?= htmlspecialchars($user['email']) ?></div>
            </div>
        </div>

        <form action="../proses/proses_profil.php" method="POST">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($user['nama']) ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>
            <div class="form-group">
                <label>Password Baru (kosongkan jika tidak ingin ganti)</label>
                <input type="password" name="password" placeholder="••••••••">
            </div>
            <div class="form-group">
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="konfirmasi" placeholder="••••••••">
            </div>
            <button type="submit" class="btn-primary">💾 Simpan Perubahan</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>