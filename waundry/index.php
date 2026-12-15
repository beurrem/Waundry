<?php
require 'config.php';
$L = q("SELECT * FROM layanan ORDER BY Id_Layanan")->fetchAll();
$B = q("SELECT * FROM jenis_barang ORDER BY Id_Barang")->fetchAll();
$P = [];
foreach (q("SELECT Id_Barang,Id_Layanan,Harga FROM tarif") as $r) $P[$r['Id_Barang']][$r['Id_Layanan']] = $r['Harga'];
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Waundry - Laundry bersih, tanpa ribet</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="pub">
<section class="hero">
  <div class="pn"><span class="brand"><?= drop(34) ?><b>Waundry</b></span>
    <span><a href="#harga">Harga</a><a href="#kenapa">Keunggulan</a><a href="login.php" class="btn sm">Masuk</a></span></div>
  <div class="hero-in">
    <div><h2>Cuci bersih, antar jemput tanpa keluar rumah</h2>
      <p>Cuci kiloan dan satuan untuk pakaian, sepatu, selimut sampai bed cover. Selesai dalam 1 sampai 3 hari.</p>
      <a href="login.php" class="btn">Kelola pesanan</a></div>
    <div class="art"><i class="bub b1"></i><i class="bub b2"></i><i class="bub b3"></i><?= drop(230) ?></div>
  </div>
</section>
<section class="sec" id="kenapa"><h3>Kenapa pilih Waundry?</h3><div class="feat">
  <div><b>Antar jemput</b><span>Kurir mengambil dan mengantar cucian ke rumah.</span></div>
  <div><b>Harga jelas</b><span>Tarif per kg atau per item, tanpa biaya tersembunyi.</span></div>
  <div><b>Cepat selesai</b><span>Estimasi 1 sampai 3 hari, tergantung layanan.</span></div>
  <div><b>Cuci Express</b><span>Butuh cepat? Selesai dalam 1 hari.</span></div></div></section>
<section class="sec white" id="harga"><h3>Daftar harga</h3>
  <div class="scroll"><table class="tbl price"><tr><th>Barang</th><?php foreach ($L as $l): ?><th><?= e($l['Nama_Layanan']) ?><small><?= $l['Durasi_Hari'] ?> hari</small></th><?php endforeach; ?></tr>
  <?php foreach ($B as $b): ?><tr><td><?= e($b['Nama_Barang']) ?> <small>per <?= e($b['Satuan']) ?></small></td>
    <?php foreach ($L as $l): ?><td><?= isset($P[$b['Id_Barang']][$l['Id_Layanan']]) ? rp($P[$b['Id_Barang']][$l['Id_Layanan']]) : '-' ?></td><?php endforeach; ?></tr><?php endforeach; ?></table></div></section>
<footer class="foot"><?= drop(46) ?><p>Waundry. Layanan laundry Indralaya dan Palembang.</p><a href="login.php" class="btn">Masuk sebagai pegawai</a></footer>
</body></html>
