<?php
require 'config.php'; guard('dashboard');
$b = $_GET['b'] ?? '';
$w = "WHERE p.Status_Pesanan<>'Dibatalkan'".($b ? " AND DATE_FORMAT(p.Tanggal_Masuk,'%Y-%m')=?" : ''); $a = $b ? [$b] : [];
$w2 = $b ? "WHERE DATE_FORMAT(p.Tanggal_Masuk,'%Y-%m')=?" : '';
$sum = q("SELECT COUNT(*) n, COALESCE(SUM(Total_Harga),0) omzet FROM pesanan p $w", $a)->fetch();
$paid = q("SELECT COALESCE(SUM(y.Jumlah_Dibayar),0) v FROM pembayaran y JOIN pesanan p ON p.Id_Pesanan=y.Id_Pesanan $w AND y.Status_Pembayaran IN ('Lunas','DP')", $a)->fetch()['v'];
$byS = q("SELECT p.Status_Pesanan s, COUNT(*) n FROM pesanan p $w2 GROUP BY p.Status_Pesanan", $a)->fetchAll();
$byL = q("SELECT l.Nama_Layanan, COUNT(DISTINCT p.Id_Pesanan) n, SUM(d.Subtotal) rp FROM detail_pesanan d JOIN pesanan p ON p.Id_Pesanan=d.Id_Pesanan JOIN tarif t ON t.Id_Tarif=d.Id_Tarif JOIN layanan l ON l.Id_Layanan=t.Id_Layanan $w GROUP BY l.Id_Layanan ORDER BY rp DESC", $a)->fetchAll();
$top = q("SELECT c.Nama_Pelanggan, COUNT(*) n, SUM(p.Total_Harga) rp FROM pesanan p JOIN pelanggan c ON c.Id_Pelanggan=p.Id_Pelanggan $w GROUP BY c.Id_Pelanggan ORDER BY rp DESC LIMIT 5", $a)->fetchAll();
$rows = q("SELECT p.*, c.Nama_Pelanggan FROM pesanan p JOIN pelanggan c ON c.Id_Pelanggan=p.Id_Pelanggan $w2 ORDER BY p.Tanggal_Masuk, p.Id_Pesanan", $a)->fetchAll();
top('Laporan', 'laporan'); ?>
<form class="bar noprint"><label class="inl">Bulan <input type="month" name="b" value="<?= e($b) ?>"></label><span><button class="btn alt sm<?= $b ? ' on' : '' ?>">Tampilkan</button> <a class="btn alt sm<?= $b ? '' : ' on' ?>" href="laporan.php">Semua waktu</a> <button type="button" class="btn sm" onclick="print()">Cetak</button></span></form>
<div class="stats"><div><span>Pesanan (tanpa batal)</span><b><?= $sum['n'] ?></b></div><div><span>Nilai pesanan</span><b><?= rp($sum['omzet']) ?></b></div><div><span>Uang masuk</span><b><?= rp($paid) ?></b></div><div><span>Belum terbayar</span><b><?= rp(max(0, $sum['omzet'] - $paid)) ?></b></div></div>
<div class="two">
 <div class="card"><h2>Pendapatan per layanan</h2><table class="tbl"><tr><th>Layanan</th><th>Pesanan</th><th>Pendapatan</th></tr><?php foreach ($byL as $r) echo '<tr><td>'.e($r['Nama_Layanan']).'</td><td>'.$r['n'].'</td><td>'.rp($r['rp']).'</td></tr>'; ?></table></div>
 <div class="card"><h2>Pelanggan teratas</h2><table class="tbl"><tr><th>Pelanggan</th><th>Pesanan</th><th>Nilai</th></tr><?php foreach ($top as $r) echo '<tr><td>'.e($r['Nama_Pelanggan']).'</td><td>'.$r['n'].'</td><td>'.rp($r['rp']).'</td></tr>'; ?></table>
  <h2>Jumlah per status</h2><?php foreach ($byS as $r) echo '<p class="srow">'.tag($r['s']).' <b>'.$r['n'].'</b></p>'; ?></div>
</div>
<div class="card scroll"><h2>Rekap pesanan</h2><table class="tbl"><tr><th>Kode</th><th>Tanggal</th><th>Pelanggan</th><th>Total</th><th>Status</th></tr>
<?php foreach ($rows as $r) echo '<tr><td>'.e($r['Kode_Pesanan']).'</td><td>'.e($r['Tanggal_Masuk']).'</td><td>'.e($r['Nama_Pelanggan']).'</td><td>'.rp($r['Total_Harga']).'</td><td>'.tag($r['Status_Pesanan']).'</td></tr>'; ?></table></div>
<?php bottom();
