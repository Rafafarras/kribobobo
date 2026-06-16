<?php
require_once __DIR__ . '/../includes/header.php';

$bulan = date('m');
$tahun = date('Y');
$bulan_nama = ['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April',
               '05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus',
               '09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];

// Stat bulan ini
$total_masuk  = mysqli_fetch_assoc(mysqli_query($koneksi,
    "SELECT COALESCE(SUM(nominal),0) as t FROM tb_pemasukan
     WHERE id_user='$id_user' AND MONTH(tanggal)='$bulan' AND YEAR(tanggal)='$tahun'"))['t'];

$total_keluar = mysqli_fetch_assoc(mysqli_query($koneksi,
    "SELECT COALESCE(SUM(nominal),0) as t FROM tb_pengeluaran
     WHERE id_user='$id_user' AND MONTH(tanggal)='$bulan' AND YEAR(tanggal)='$tahun'"))['t'];

$saldo = $total_masuk - $total_keluar;

// Transaksi terbaru
$q_tx = mysqli_query($koneksi,
    "SELECT 'pemasukan' as jenis, nominal, tanggal, keterangan, k.nama_kategori, k.warna
     FROM tb_pemasukan p JOIN tb_kategori k ON p.id_kategori=k.id_kategori WHERE p.id_user='$id_user'
     UNION ALL
     SELECT 'pengeluaran', nominal, tanggal, keterangan, k.nama_kategori, k.warna
     FROM tb_pengeluaran p JOIN tb_kategori k ON p.id_kategori=k.id_kategori WHERE p.id_user='$id_user'
     ORDER BY tanggal DESC LIMIT 6");

// Data chart 6 bulan terakhir
$labels_chart = [];
$data_masuk   = [];
$data_keluar  = [];
for ($i = 5; $i >= 0; $i--) {
    $bln = date('m', strtotime("-$i months"));
    $thn = date('Y', strtotime("-$i months"));
    $labels_chart[] = $bulan_nama[$bln] . ' ' . $thn;
    $m = mysqli_fetch_assoc(mysqli_query($koneksi,
        "SELECT COALESCE(SUM(nominal),0) as t FROM tb_pemasukan
         WHERE id_user='$id_user' AND MONTH(tanggal)='$bln' AND YEAR(tanggal)='$thn'"))['t'];
    $k = mysqli_fetch_assoc(mysqli_query($koneksi,
        "SELECT COALESCE(SUM(nominal),0) as t FROM tb_pengeluaran
         WHERE id_user='$id_user' AND MONTH(tanggal)='$bln' AND YEAR(tanggal)='$thn'"))['t'];
    $data_masuk[]  = (float)$m;
    $data_keluar[] = (float)$k;
}

// Pengeluaran per kategori untuk doughnut chart
$q_donut = mysqli_query($koneksi,
    "SELECT k.nama_kategori, k.warna, COALESCE(SUM(p.nominal),0) as total
     FROM tb_kategori k LEFT JOIN tb_pengeluaran p ON k.id_kategori=p.id_kategori
        AND MONTH(p.tanggal)='$bulan' AND YEAR(p.tanggal)='$tahun' AND p.id_user='$id_user'
     WHERE k.id_user='$id_user' AND k.jenis='pengeluaran'
     GROUP BY k.id_kategori HAVING total > 0 ORDER BY total DESC");
$donut_labels = [];
$donut_data   = [];
$donut_colors = [];
while ($d = mysqli_fetch_assoc($q_donut)) {
    $donut_labels[] = $d['nama_kategori'];
    $donut_data[]   = (float)$d['total'];
    $donut_colors[] = $d['warna'];
}

// Cek notifikasi limit
$q_notif = mysqli_query($koneksi,
    "SELECT a.*, k.nama_kategori,
            COALESCE((SELECT SUM(p.nominal) FROM tb_pengeluaran p
                      WHERE p.id_kategori=a.id_kategori AND p.id_user=a.id_user
                        AND MONTH(p.tanggal)='$bulan' AND YEAR(p.tanggal)='$tahun'),0) AS terpakai
     FROM tb_anggaran a JOIN tb_kategori k ON a.id_kategori=k.id_kategori
     WHERE a.id_user='$id_user' AND a.bulan='$bulan' AND a.tahun='$tahun'");
$notifikasi = [];
while ($n = mysqli_fetch_assoc($q_notif)) {
    $persen = $n['nominal_batas'] > 0 ? ($n['terpakai'] / $n['nominal_batas'] * 100) : 0;
    if ($persen >= 75) {
        $notifikasi[] = [
            'kategori' => $n['nama_kategori'],
            'persen'   => round($persen),
            'terpakai' => $n['terpakai'],
            'batas'    => $n['nominal_batas'],
            'type'     => $persen >= 100 ? 'danger' : 'warning'
        ];
    }
}
?>

<?php include __DIR__ . '/../includes/navbar.php'; ?>
<?php include __DIR__ . '/../includes/sidebar.php'; ?>

<!-- Notifikasi Limit -->
<?php if (!empty($notifikasi)): ?>
<div class="notif-container" id="notifContainer">
    <?php foreach ($notifikasi as $i => $n): ?>
    <div class="notif-item <?= $n['type'] ?>" id="notif-<?= $i ?>">
        <div class="notif-icon"><?= $n['type']=='danger' ? '🚨' : '⚠️' ?></div>
        <div class="notif-body">
            <div class="notif-title">
                <?= $n['type']=='danger' ? 'Limit Terlampaui!' : 'Hampir Mencapai Limit!' ?>
            </div>
            <div class="notif-msg">
                <strong><?= htmlspecialchars($n['kategori']) ?></strong>
                sudah <?= $n['persen'] ?>% dari limit
                (Rp <?= number_format($n['terpakai'],0,',','.') ?> /
                 Rp <?= number_format($n['batas'],0,',','.') ?>)
            </div>
        </div>
        <button class="notif-close" onclick="tutupNotif(<?= $i ?>)">×</button>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="main-content">
    <div class="page-header">
        <div class="page-header-left">
            <h4>Dashboard 📊</h4>
            <p><?= $bulan_nama[$bulan] ?> <?= $tahun ?> — Selamat datang, <?= htmlspecialchars($nama) ?>!</p>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="stat-grid">
        <div class="stat-card saldo">
            <div class="stat-icon">💰</div>
            <div class="label">Saldo Saat Ini</div>
            <div class="value <?= $saldo>=0?'green':'red' ?>">
                Rp <?= number_format($saldo,0,',','.') ?>
            </div>
            <div class="trend"><?= $bulan_nama[$bulan] ?> <?= $tahun ?></div>
        </div>
        <div class="stat-card masuk">
            <div class="stat-icon">📥</div>
            <div class="label">Total Pemasukan</div>
            <div class="value green">Rp <?= number_format($total_masuk,0,',','.') ?></div>
            <div class="trend">Bulan ini</div>
        </div>
        <div class="stat-card keluar">
            <div class="stat-icon">📤</div>
            <div class="label">Total Pengeluaran</div>
            <div class="value red">Rp <?= number_format($total_keluar,0,',','.') ?></div>
            <div class="trend">Bulan ini</div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-bottom:20px">
        <!-- Bar Chart -->
        <div class="card">
            <div class="card-title">Tren Keuangan 6 Bulan Terakhir</div>
            <div class="chart-container">
                <canvas id="chartTren"></canvas>
            </div>
        </div>
        <!-- Doughnut Chart -->
        <div class="card">
            <div class="card-title">Pengeluaran per Kategori</div>
            <?php if (!empty($donut_data)): ?>
            <div class="chart-container" style="height:200px">
                <canvas id="chartDonut"></canvas>
            </div>
            <?php else: ?>
            <p style="color:#a0aec0;font-size:13px;text-align:center;padding:40px 0">
                Belum ada pengeluaran bulan ini
            </p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Transaksi Terbaru -->
    <div class="card">
        <div class="card-title">Transaksi Terbaru</div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Keterangan</th>
                        <th>Jenis</th>
                        <th>Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($tx = mysqli_fetch_assoc($q_tx)): ?>
                    <tr>
                        <td><?= date('d M Y', strtotime($tx['tanggal'])) ?></td>
                        <td>
                            <span style="display:inline-flex;align-items:center;gap:6px">
                                <span style="width:8px;height:8px;border-radius:50%;background:<?= $tx['warna'] ?>;display:inline-block"></span>
                                <?= htmlspecialchars($tx['nama_kategori']) ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($tx['keterangan'] ?: '-') ?></td>
                        <td>
                            <span class="badge <?= $tx['jenis']=='pemasukan'?'badge-green':'badge-red' ?>">
                                <?= ucfirst($tx['jenis']) ?>
                            </span>
                        </td>
                        <td style="font-weight:700;color:<?= $tx['jenis']=='pemasukan'?'#0F6E56':'#e53e3e' ?>">
                            <?= $tx['jenis']=='pemasukan'?'+':'-' ?>Rp <?= number_format($tx['nominal'],0,',','.') ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Bar Chart Tren
const ctxTren = document.getElementById('chartTren').getContext('2d');
new Chart(ctxTren, {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels_chart) ?>,
        datasets: [
            {
                label: 'Pemasukan',
                data: <?= json_encode($data_masuk) ?>,
                backgroundColor: 'rgba(15,110,86,0.75)',
                borderColor: '#0F6E56',
                borderWidth: 1.5,
                borderRadius: 6,
            },
            {
                label: 'Pengeluaran',
                data: <?= json_encode($data_keluar) ?>,
                backgroundColor: 'rgba(229,62,62,0.75)',
                borderColor: '#e53e3e',
                borderWidth: 1.5,
                borderRadius: 6,
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'top', labels: { font: { size: 12 } } },
            tooltip: {
                callbacks: {
                    label: ctx => ' Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                }
            }
        },
        scales: {
            y: {
                ticks: {
                    callback: val => 'Rp ' + (val/1000).toLocaleString('id-ID') + 'k',
                    font: { size: 11 }
                },
                grid: { color: '#f0f4f8' }
            },
            x: { ticks: { font: { size: 11 } }, grid: { display: false } }
        }
    }
});

<?php if (!empty($donut_data)): ?>
// Doughnut Chart
const ctxDonut = document.getElementById('chartDonut').getContext('2d');
new Chart(ctxDonut, {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($donut_labels) ?>,
        datasets: [{
            data: <?= json_encode($donut_data) ?>,
            backgroundColor: <?= json_encode($donut_colors) ?>,
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 10 } },
            tooltip: {
                callbacks: {
                    label: ctx => ' Rp ' + ctx.parsed.toLocaleString('id-ID')
                }
            }
        },
        cutout: '65%'
    }
});
<?php endif; ?>

// Notifikasi auto-close setelah 6 detik
setTimeout(() => {
    document.querySelectorAll('.notif-item').forEach(el => {
        el.style.animation = 'slideIn 0.3s ease reverse';
        setTimeout(() => el.remove(), 300);
    });
}, 6000);

function tutupNotif(i) {
    const el = document.getElementById('notif-' + i);
    if (el) el.remove();
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>