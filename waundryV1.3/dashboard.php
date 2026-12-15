<?php
require 'config.php'; guard('dashboard');
$s = q("SELECT (SELECT COUNT(*) FROM pesanan WHERE Status_Pesanan IN ('Menunggu Konfirmasi','Diterima','Diproses','Siap Diambil')) aktif,
 (SELECT COUNT(*) FROM pesanan) total,
 (SELECT COUNT(*) FROM pelanggan WHERE Status_Pelanggan='Aktif') pel,
 (SELECT COALESCE(SUM(Jumlah_Dibayar),0) FROM pembayaran WHERE Status_Pembayaran IN ('Lunas','DP')) uang")->fetch();
$st = q("SELECT Status_Pesanan s, COUNT(*) n FROM pesanan GROUP BY Status_Pesanan ORDER BY n DESC")->fetchAll();
$max = max(array_column($st, 'n') ?: [1]);
$rec = q("SELECT p.*, c.Nama_Pelanggan FROM pesanan p JOIN pelanggan c USING(Id_Pelanggan) ORDER BY p.Id_Pesanan DESC LIMIT 6")->fetchAll();
top('Dashboard', 'dashboard'); ?>
<div class="stats">
 <div><span>Pesanan berjalan</span><b><?= $s['aktif'] ?></b></div>
 <div><span>Total pesanan</span><b><?= $s['total'] ?></b></div>
 <div><span>Pelanggan aktif</span><b><?= $s['pel'] ?></b></div>
 <div><span>Uang masuk</span><b><?= rp($s['uang']) ?></b></div>
</div>
<div class="two">
 <div class="card"><div class="bar"><h2>Pesanan terbaru</h2><a class="btn sm" href="pesanan.php?a=add">Pesanan baru</a></div>
  <table class="tbl"><tr><th>Kode</th><th>Pelanggan</th><th>Total</th><th>Status</th></tr>
  <?php foreach ($rec as $r): ?><tr><td><a href="pesanan.php?a=view&id=<?= $r['Id_Pesanan'] ?>"><?= e($r['Kode_Pesanan']) ?></a></td><td><?= e($r['Nama_Pelanggan']) ?></td><td><?= rp($r['Total_Harga']) ?></td><td><?= tag($r['Status_Pesanan']) ?></td></tr><?php endforeach; ?></table></div>
 <div class="card"><h2>Pesanan per status</h2>
  <?php foreach ($st as $r): ?><div class="hb"><span><?= e($r['s']) ?></span><i style="width:<?= round($r['n'] / $max * 100) ?>%"></i><b><?= $r['n'] ?></b></div><?php endforeach; ?></div>
</div>
<?php bottom();
