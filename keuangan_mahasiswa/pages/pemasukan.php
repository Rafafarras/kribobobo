<?php
require_once __DIR__ . '/../includes/header.php';

$msg = $_SESSION['msg'] ?? '';
$msg_type = $_SESSION['msg_type'] ?? '';
unset($_SESSION['msg'], $_SESSION['msg_type']);

// Ambil kategori pemasukan milik user
$kategori = mysqli_query($koneksi,
    "SELECT * FROM tb_kategori WHERE id_user='$id_user' AND jenis='pemasukan' ORDER BY nama_kategori");

// Ambil semua pemasukan
$pemasukan = mysqli_query($koneksi,
    "SELECT p.*, k.nama_kategori, k.warna FROM tb_pemasukan p
     JOIN tb_kategori k ON p.id_kategori = k.id_kategori
     WHERE p.id_user='$id_user' ORDER BY p.tanggal DESC");
?>

<?php include __DIR__ . '/../includes/navbar.php'; ?>
<?php include __DIR__ . '/../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="page-header">
        <h4>Pemasukan</h4>
        <p>Catat dan kelola seluruh pemasukan kamu</p>
    </div>

    <?php if ($msg): ?>
        <div class="alert alert-<?= $msg_type ?>"><?= $msg ?></div>
    <?php endif; ?>

    <!-- Form Tambah -->
    <div class="card">
        <div class="card-title">Tambah Pemasukan</div>
        <form action="../proses/proses_pemasukan.php" method="POST">
            <input type="hidden" name="aksi" value="tambah">
            <div class="form-row">
                <div class="form-group">
                    <label>Nominal (Rp)</label>
                    <input type="number" name="nominal" placeholder="Contoh: 500000" min="1" required>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="id_kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
                            <option value="<?= $k['id_kategori'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="form-group">
                    <label>Keterangan (opsional)</label>
                    <input type="text" name="keterangan" placeholder="Keterangan singkat">
                </div>
            </div>
            <button type="submit" class="btn-primary">+ Simpan Pemasukan</button>
        </form>
    </div>

    <!-- Tabel Pemasukan -->
    <div class="card">
        <div class="card-title">Daftar Pemasukan</div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Keterangan</th>
                        <th>Nominal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($pemasukan)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                        <td><span class="badge badge-green"><?= htmlspecialchars($row['nama_kategori']) ?></span></td>
                        <td><?= htmlspecialchars($row['keterangan'] ?: '-') ?></td>
                        <td style="color:#0F6E56;font-weight:600">Rp <?= number_format($row['nominal'], 0, ',', '.') ?></td>
                        <td>
                            <a href="../proses/proses_pemasukan.php?aksi=hapus&id=<?= $row['id_pemasukan'] ?>"
                               onclick="return confirm('Yakin hapus data ini?')" class="btn-danger">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>