<div class="sidebar">
    <div class="menu-section">Menu Utama</div>
    <a href="dashboard.php">
        <div class="menu-item <?= $halaman=='dashboard'?'active':'' ?>">
            <div class="menu-icon">📊</div> Dashboard
        </div>
    </a>
    <a href="pemasukan.php">
        <div class="menu-item <?= $halaman=='pemasukan'?'active':'' ?>">
            <div class="menu-icon">💵</div> Pemasukan
        </div>
    </a>
    <a href="pengeluaran.php">
        <div class="menu-item <?= $halaman=='pengeluaran'?'active':'' ?>">
            <div class="menu-icon">🛒</div> Pengeluaran
        </div>
    </a>
    <a href="anggaran.php">
        <div class="menu-item <?= $halaman=='anggaran'?'active':'' ?>">
            <div class="menu-icon">🎯</div> Limit Pengeluaran
        </div>
    </a>
    <div class="menu-section" style="margin-top:12px">Analisis</div>
    <a href="laporan.php">
        <div class="menu-item <?= $halaman=='laporan'?'active':'' ?>">
            <div class="menu-icon">📈</div> Laporan
        </div>
    </a>
    <div class="menu-section" style="margin-top:12px">Akun</div>
    <a href="profil.php">
        <div class="menu-item <?= $halaman=='profil'?'active':'' ?>">
            <div class="menu-icon">👤</div> Profil
        </div>
    </a>
    <a href="../logout.php">
        <div class="menu-item logout">
            <div class="menu-icon">🚪</div> Keluar
        </div>
    </a>
</div>