<?php
require_once __DIR__ . '/../includes/header.php';

$msg = $_SESSION['msg'] ?? '';
$msg_type = $_SESSION['msg_type'] ?? '';
unset($_SESSION['msg'], $_SESSION['msg_type']);

$bulan = date('m');
$tahun = date('Y');

// Kategori pengeluaran yang belum punya anggaran bulan ini
$kategori = mysqli_query($koneksi,
    "SELECT * FROM tb_kategori WHERE id_user='$id_user' AND jenis='pengeluaran' ORDER BY nama_kategori");

// Data anggaran + realisasi pengeluaran bulan ini
$anggaran = mysqli_query($koneksi,
    "SELECT a.*, k.nama_kategori, k.warna,
            COALESCE((SELECT SUM(p.nominal) FROM tb_pengeluaran p
                      WHERE p.id_kategori = a.id_kategori 
                        AND p.id_user = a.id_user
                        AND MONTH(p.tanggal) = '$bulan'
                        AND YEAR(p.tanggal) = '$tahun'), 0) AS terpakai
     FROM tb_anggaran a
     JOIN tb_kategori k ON a.id_kategori = k.id_kategori
     WHERE a.id_user='$id_user' AND a.bulan='$bulan' AND a.tahun='$tahun'
     ORDER BY k.nama_kategori");
?>

<?php include __DIR__ . '/../includes/navbar.php'; ?>
<?php include __DIR__ . '/../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="page-header">
        <h4>🎯 Limit Pengeluaran</h4>
        <p>Tetapkan dan pantau batas pengeluaran per kategori bulan ini</p>
    </div>

    <?php if ($msg): ?>
        <div class="alert alert-<?= $msg_type ?>"><?= $msg ?></div>
    <?php endif; ?>

    <!-- Form Tambah Limit -->
    <div class="card">
        <div class="card-title">Tambah / Update Limit</div>
        <form action="../proses/proses_anggaran.php" method="POST">
            <input type="hidden" name="aksi" value="simpan">
            <div class="form-row">
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="id_kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php
                        $kat_reset = mysqli_query($koneksi,
                            "SELECT * FROM tb_kategori WHERE id_user='$id_user' AND jenis='pengeluaran' ORDER BY nama_kategori");
                        while ($k = mysqli_fetch_assoc($kat_reset)):
                        ?>
                            <option value="<?= $k['id_kategori'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Batas Pengeluaran (Rp)</label>
                    <input type="number" name="nominal_batas" placeholder="Contoh: 500000" min="1" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Bulan</label>
                    <select name="bulan">
                        <?php
                        $bln = ['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April',
                                '05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus',
                                '09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];
                        foreach ($bln as $k => $v):
                        ?>
                            <option value="<?= $k ?>" <?= $k == date('m') ? 'selected' : '' ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tahun</label>
                    <input type="number" name="tahun" value="<?= date('Y') ?>" min="2020" max="2030">
                </div>
            </div>
            <button type="submit" class="btn-primary">💾 Simpan Limit</button>
        </form>
    </div>

    <!-- Progress Limit -->
    <div class="card">
        <div class="card-title">Progres Limit Pengeluaran — <?= date('F Y') ?></div>
        <?php if (mysqli_num_rows($anggaran) == 0): ?>
            <p style="color:#aaa;font-size:13px">Belum ada limit yang ditetapkan untuk bulan ini.</p>
        <?php endif; ?>
        <?php while ($row = mysqli_fetch_assoc($anggaran)):
            $persen = $row['nominal_batas'] > 0 ? ($row['terpakai'] / $row['nominal_batas'] * 100) : 0;
            $sisa   = $row['nominal_batas'] - $row['terpakai'];
            $kelas  = $persen >= 100 ? 'danger' : ($persen >= 75 ? 'warn' : 'safe');
        ?>
        <div style="margin-bottom:18px">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
                <span style="font-weight:600;font-size:13px">
                    <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:<?= $row['warna'] ?>;margin-right:6px"></span>
                    <?= htmlspecialchars($row['nama_kategori']) ?>
                </span>
                <span style="font-size:12px;color:#666">
                    Rp <?= number_format($row['terpakai'],0,',','.') ?> /
                    Rp <?= number_format($row['nominal_batas'],0,',','.') ?>
                </span>
            </div>
            <div style="display:flex;align-items:center;gap:10px">
                <div class="progress-wrap">
                    <div class="progress-bar <?= $kelas ?>" style="width:<?= min($persen,100) ?>%"></div>
                </div>
                <span style="font-size:12px;font-weight:600;width:40px;text-align:right;color:<?= $kelas=='danger'?'#c0392b':($kelas=='warn'?'#e67e22':'#0F6E56') ?>">
                    <?= round($persen) ?>%
                </span>
            </div>
            <?php if ($persen >= 100): ?>
                <div class="alert alert-danger" style="margin-top:6px;padding:6px 10px;font-size:12px">
                    ⚠️ Limit terlampaui! Kelebihan Rp <?= number_format(abs($sisa),0,',','.') ?>
                </div>
            <?php elseif ($persen >= 75): ?>
                <div class="alert alert-warning" style="margin-top:6px;padding:6px 10px;font-size:12px">
                    ⚡ Hampir mencapai limit! Sisa Rp <?= number_format($sisa,0,',','.') ?>
                </div>
            <?php endif; ?>
            <div style="margin-top:4px">
                <a href="../proses/proses_anggaran.php?aksi=hapus&id=<?= $row['id_anggaran'] ?>"
                   onclick="return confirm('Hapus limit ini?')" class="btn-danger" style="font-size:11px;padding:4px 8px">Hapus</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>