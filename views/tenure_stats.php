<?php include 'views/header.php'; ?>

<h2>Statistik Masa Kerja Karyawan</h2>

<p style="margin-bottom: 1rem; color: #666;">
    Data berikut menunjukkan jumlah dan rata-rata masa kerja karyawan berdasarkan level:
    <strong>Junior</strong>, <strong>Middle</strong>, dan <strong>Senior</strong>.
</p>

<?php if ($stats->rowCount() > 0): ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>Tingkat</th>
                <th>Jumlah Karyawan</th>
                <th>Masa Kerja Rata-rata (Tahun)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($stats as $row): ?>
            <tr>
                <td><strong><?= htmlspecialchars($row['level']); ?></strong></td>
                <td><?= $row['total_employees']; ?> orang</td>
                <td><?= number_format($row['avg_years'], 2, ',', '.'); ?> tahun</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Visualisasi -->
    <div style="margin-top: 3rem;">
        <h3>Visualisasi Jumlah Karyawan per Level</h3>
        <?php
        // untuk chart sederhana
        $stats->execute(); 
        $data = $stats->fetchAll(PDO::FETCH_ASSOC);
        $max = max(array_column($data, 'total_employees'));
        foreach ($data as $d):
        ?>
        <div style="margin: 0.5rem 0;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.25rem;">
                <span><?= htmlspecialchars($d['level']); ?></span>
                <span><?= $d['total_employees']; ?> orang</span>
            </div>
            <div style="background: #f0f0f0; border-radius: 4px; height: 20px;">
                <div style="background: #667eea; height: 100%; border-radius: 4px; width: <?= ($d['total_employees'] / $max * 100); ?>%;"></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div style="text-align: center; padding: 3rem; background: #f8f9fa; border-radius: 8px;">
        <p style="font-size: 1.2rem; color: #666;">Belum ada data karyawan.</p>
        <a href="index.php?action=create" class="btn btn-primary" style="margin-top: 1rem;">Tambah Data Karyawan</a>
    </div>
<?php endif; ?>

<div style="margin-top: 2rem; padding: 1rem; background: #e7f3ff; border-radius: 5px;">
    <strong>Informasi:</strong>
    Kategori ditentukan berdasarkan tahun masa kerja menggunakan fungsi
    <code>AGE()</code> dan <code>EXTRACT(YEAR ...)</code> di PostgreSQL.
</div>

<?php include 'views/footer.php'; ?>
