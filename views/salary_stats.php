<?php include 'views/header.php'; ?>
<h2>Statistik Gaji per Departemen</h2>

<table class="data-table">
    <thead>
        <tr>
            <th>Departemen</th>
            <th>Gaji Rata-rata</th>
            <th>Gaji Tertinggi</th>
            <th>Gaji Terendah</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($stats as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['department']) ?></td>
            <td>Rp <?= number_format($row['avg_salary'], 0, ',', '.') ?></td>
            <td>Rp <?= number_format($row['max_salary'], 0, ',', '.') ?></td>
            <td>Rp <?= number_format($row['min_salary'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php include 'views/footer.php'; ?>
