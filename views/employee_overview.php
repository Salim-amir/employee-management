<?php include 'views/header.php'; ?>
<h2>Ringkasan Karyawan</h2>

<div class="dashboard-cards">
    <div class="card"><h3>Total Karyawan</h3><div class="number"><?= $overview['total_employees'] ?></div></div>
    <div class="card"><h3>Total Gaji per Bulan</h3><div class="number">Rp <?= number_format($overview['total_salary'], 0, ',', '.') ?></div></div>
    <div class="card"><h3>Rata-rata Masa Kerja</h3><div class="number"><?= round($overview['avg_years'], 1) ?> tahun</div></div>
</div>
<?php include 'views/footer.php'; ?>
