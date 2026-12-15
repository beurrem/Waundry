<?php
require 'config.php';
$L = q("SELECT * FROM layanan ORDER BY Id_Layanan")->fetchAll();
$B = q("SELECT * FROM jenis_barang ORDER BY Id_Barang")->fetchAll();
$P = [];
foreach (q("SELECT Id_Barang,Id_Layanan,Harga FROM tarif") as $r) $P[$r['Id_Barang']][$r['Id_Layanan']] = $r['Harga'];
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Waundry - Cucian beres, hari jadi lebih ringan</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="pub">
<header class="hero">
  <nav class="pn"><span class="brand"><?= drop(40) ?><b>Waundry</b></span>
    <span><a href="#kenapa">Keunggulan</a><a href="#harga">Harga</a><a href="login.php" class="btn sm">Masuk</a></span></nav>
  <div class="hero-in">
    <div class="copy"><p class="kick">Laundry kiloan dan satuan</p>
      <h2>Cucian beres, hari jadi lebih ringan.</h2>
      <p>Antar jemput ke rumah, harga jelas per kilo atau per item, selesai dalam 1 sampai 3 hari.</p>
      <a class="btn" href="login.php">Masuk sistem</a> <a class="btn ghost" href="#harga">Lihat harga</a></div>
    <div class="art">
      <i class="bub" style="width:70px;height:70px;top:2%;left:4%"></i><i class="bub" style="width:34px;height:34px;top:30%;right:0"></i><i class="bub" style="width:48px;height:48px;bottom:6%;left:0"></i>
      <svg viewBox="0 0 360 360" role="img" aria-label="Mesin cuci berisi kaus kuning dan gelembung">
        <defs><radialGradient id="w" cx=".35" cy=".3" r=".9"><stop offset="0" stop-color="#8CEBD2"/><stop offset=".55" stop-color="#1FA8A0"/><stop offset="1" stop-color="#0D4F94"/></radialGradient><clipPath id="c"><circle cx="180" cy="180" r="130"/></clipPath></defs>
        <circle cx="180" cy="180" r="172" fill="#fff"/><circle cx="180" cy="180" r="150" fill="#CFE6EE"/><circle cx="180" cy="180" r="130" fill="url(#w)"/>
        <g clip-path="url(#c)"><path d="M40 205q35-22 70 0t70 0 70 0 70 0V320H40z" fill="#fff" opacity=".22"/><path d="M40 240q35-20 70 0t70 0 70 0 70 0V320H40z" fill="#fff" opacity=".16"/>
          <g transform="translate(140 118) rotate(-16) scale(1.1)"><path d="M0 20L25 0Q45 14 65 0L90 20 74 44 64 36V100H26V36L16 44z" fill="#FFD23F"/><path d="M26 62H64" stroke="#fff" stroke-width="5" opacity=".7"/></g>
          <circle cx="110" cy="130" r="14" fill="none" stroke="#fff" stroke-width="3"/><circle cx="256" cy="150" r="10" fill="none" stroke="#fff" stroke-width="3"/><circle cx="230" cy="96" r="6" fill="#fff" opacity=".8"/><circle cx="130" cy="230" r="9" fill="none" stroke="#fff" stroke-width="3"/><circle cx="240" cy="230" r="16" fill="none" stroke="#fff" stroke-width="3"/></g>
        <path d="M95 120A100 100 0 0 1 160 70" fill="none" stroke="#fff" stroke-width="8" stroke-linecap="round" opacity=".5"/>
      </svg></div>
  </div>
  <div class="foam"></div>
</header>
<section class="sec intro"><h3>Selamat datang di <em>Waundry</em></h3>
  <p>Kami usaha laundry yang ngurus cucian dari jemput sampai antar balik. Tarifnya terbuka, statusnya bisa dipantau, dan tiap pesanan tercatat rapi.</p></section>
<section class="teal" id="kenapa"><div class="foam top"></div><a class="badge" href="#harga">Lihat<br>harga</a>
  <div class="med">
    <div><i class="ring"><svg viewBox="0 0 48 48" width="58"><path d="M4 14h24v18H4zM28 20h9l7 7v5H28z" fill="none" stroke="#fff" stroke-width="3" stroke-linejoin="round"/><circle cx="14" cy="35" r="4" fill="#0E7C89" stroke="#fff" stroke-width="3"/><circle cx="36" cy="35" r="4" fill="#0E7C89" stroke="#fff" stroke-width="3"/></svg></i><b>Antar jemput</b><span>Kurir ambil dan antar cucian ke rumah.</span></div>
    <div><i class="ring"><strong>Rp</strong></i><b>Harga jelas</b><span>Per kilo atau per item, tanpa biaya tambahan.</span></div>
    <div><i class="ring"><strong>1-3<small>hari</small></strong></i><b>Cepat selesai</b><span>Estimasi tergantung layanan yang dipilih.</span></div>
    <div><i class="ring"><strong>1<small>hari</small></strong></i><b>Cuci Express</b><span>Buru-buru? Ada jalur kilat.</span></div>
  </div></section>
<section class="sec" id="harga"><h3>Daftar harga</h3>
  <div class="scroll"><table class="price"><tr><th>Barang</th><?php foreach ($L as $l): ?><th><?= e($l['Nama_Layanan']) ?><small><?= $l['Durasi_Hari'] ?> hari</small></th><?php endforeach; ?></tr>
  <?php foreach ($B as $b): ?><tr><td><?= e($b['Nama_Barang']) ?><small>per <?= e($b['Satuan']) ?></small></td>
    <?php foreach ($L as $l): ?><td><?= isset($P[$b['Id_Barang']][$l['Id_Layanan']]) ? rp($P[$b['Id_Barang']][$l['Id_Layanan']]) : '-' ?></td><?php endforeach; ?></tr><?php endforeach; ?></table></div></section>
<footer class="foot"><span class="brand"><?= drop(36) ?><b>Waundry</b></span>
  <p><a href="#kenapa">Keunggulan</a><a href="#harga">Harga</a><a href="login.php">Masuk pegawai</a></p>
  <small>Layanan laundry Indralaya dan Palembang. Tugas Besar Basis Data.</small></footer>
</body></html>
