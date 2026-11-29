<?php require_once __DIR__ . '/header.php'; ?>
<?php require_once __DIR__ . '/helpers/function.php'; ?>
<section class="content">
    <h2>Tentang Aplikasi</h2>
    <p>Halaman ini menjelaskan tujuan aplikasi.</p>
    <h2> Uji Function pada halaman ke 2</h2>

    <p>Suhu 30&deg;C sama dengan: <strong><?php echo konversiCelciusKeFahrenheit(30); ?>&deg;F</strong></p>
    <p>Nilai 88 mendapatkan predikat: <strong><?php echo tentukanStatusNilai(88); ?></strong></p>

    <?php $totalBelanja = hitungTotal(45000, 3); ?>
    <p>Total Belanja (3 item @ Rp 45.000): <strong><?php echo formatRupiah($totalBelanja); ?></strong></p>


</section>
<?php require_once __DIR__ . '/footer.php'; ?>