<?php
require_once __DIR__ . '/../includes/header.php';

$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

$bulan_nama = ['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April',
               '05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus',
               '09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];

// Total pemasukan
$q_masuk = mysqli_query($koneksi,
    "SELECT COALESCE(SUM(nominal),0) as total FROM tb_pemasukan
     WHERE id_user='$id_user' AND MONTH(tanggal)='$bulan' AND YEAR(tanggal)='$tahun'");
$total_masuk = mysqli_fetch_assoc($q_masuk)['total'];

// Total pengeluaran
$q_keluar = mysqli_query($koneksi,
    "SELECT COALESCE(SUM(nominal),0) as total FROM tb_pengeluaran
     WHERE id_user='$id_user' AND MONTH(tanggal)='$bulan' AND YEAR(tanggal)='$tahun'");
$total_keluar = mysqli_fetch_assoc($q_keluar)['total'];
$saldo = $total_masuk - $total_keluar;

// Pengeluaran per kategori
$q_kat = mysqli_query($koneksi,
    "SELECT k.nama_kategori, k.warna, COALESCE(SUM(p.nominal),0) as total
     FROM tb_kategori k LEFT JOIN tb_pengeluaran p ON k.id_kategori = p.id_kategori
        AND MONTH(p.tanggal)='$bulan' AND YEAR(p.tanggal)='$tahun' AND p.id_user='$id_user'
     WHERE k.id_user='$id_user' AND k.jenis='pengeluaran'
     GROUP BY k.id_kategori HAVING total > 0 ORDER BY total DESC");
?>

<?php include __DIR__ . '/../includes/navbar.php'; ?>
<?php include __DIR__ . '/../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="page-header">
        <h4>📈 Laporan Keuangan</h4>
        <p>Rekap pemasukan dan pengeluaran berdasarkan periode</p>
    </div>

    <!-- Filter -->
    <div class="card">
        <form method="GET" style="display:flex;gap:14px;align-items:flex-end">
            <div class="form-group" style="margin:0">
                <label>Bulan</label>
                <select name="bulan">
                    <?php foreach ($bulan_nama as $k => $v): ?>
                        <option value="<?= $k ?>" <?= $k == $bulan ? 'selected' : '' ?>><?= $v ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="margin:0">
                <label>Tahun</label>
                <input type="number" name="tahun" value="<?= $tahun ?>" style="width:100px" min="2020" max="2030">
            </div>
            <button type="submit" class="btn-primary">Tampilkan</button>
        </form>
    </div>

    <!-- Stat -->
    <div class="stat-grid">
        <div class="stat-card">
            <div class="label">Total Pemasukan</div>
            <div class="value green">Rp <?= number_format($total_masuk,0,',','.') ?></div>
        </div>
        <div class="stat-card">
            <div class="label">Total Pengeluaran</div>
            <div class="value red">Rp <?= number_format($total_keluar,0,',','.') ?></div>
        </div>
        <div class="stat-card">
            <div class="label">Saldo Akhir</div>
            <div class="value <?= $saldo >= 0 ? 'green' : 'red' ?>">Rp <?= number_format($saldo,0,',','.') ?></div>
        </div>
    </div>

    <!-- Pengeluaran per Kategori -->
    <div class="card">
        <div class="card-title">Pengeluaran per Kategori — <?= $bulan_nama[$bulan] ?> <?= $tahun ?></div>
        <?php if (mysqli_num_rows($q_kat) == 0): ?>
            <p style="color:#aaa;font-size:13px">Belum ada data pengeluaran pada periode ini.</p>
        <?php endif; ?>
        <?php while ($row = mysqli_fetch_assoc($q_kat)):
            $persen = $total_keluar > 0 ? ($row['total'] / $total_keluar * 100) : 0;
        ?>
        <div style="margin-bottom:12px">
            <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px">
                <span style="display:flex;align-items:center;gap:6px">
                    <span style="width:10px;height:10px;border-radius:50%;background:<?= $row['warna'] ?>;display:inline-block"></span>
                    <?= htmlspecialchars($row['nama_kategori']) ?>
                </span>
                <span>Rp <?= number_format($row['total'],0,',','.') ?> (<?= round($persen) ?>%)</span>
            </div>
            <div class="progress-wrap">
                <div class="progress-bar safe" style="width:<?= $persen ?>%;background:<?= $row['warna'] ?>"></div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>