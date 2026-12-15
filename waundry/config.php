<?php
// Konfigurasi koneksi database (XAMPP default: user root, tanpa password)
session_start();
$pdo = new PDO('mysql:host=localhost;dbname=waundry;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
function e($s){return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');}
function rp($n){return 'Rp '.number_format((float)$n, 0, ',', '.');}
function q($sql, $a = []){global $pdo; $s = $pdo->prepare($sql); $s->execute($a); return $s;}
function auth(){if (empty($_SESSION['u'])) {header('Location: login.php'); exit;}}
function flash($m, $c = 'ok'){$_SESSION['f'] = [$m, $c];}
function tag($s){
    $m = ['Lunas'=>'g','Diambil'=>'g','Aktif'=>'g','Member'=>'bl','Diproses'=>'bl','Diterima'=>'bl','DP'=>'bl',
          'Siap Diambil'=>'yl','Dibatalkan'=>'rd','Gagal'=>'rd','Tidak Aktif'=>'rd'];
    return '<span class="tag '.($m[$s] ?? 'gr').'">'.e($s).'</span>';
}
function drop($w = 64){
    return '<svg width="'.$w.'" viewBox="0 0 100 130" aria-hidden="true"><path d="M50 4C50 4 8 55 8 85a42 42 0 0 0 84 0C92 55 50 4 50 4z" fill="#29A8FF"/>'
    .'<ellipse cx="34" cy="50" rx="6" ry="12" fill="#fff" opacity=".45" transform="rotate(20 34 50)"/>'
    .'<ellipse cx="36" cy="82" rx="10" ry="13" fill="#fff"/><ellipse cx="64" cy="82" rx="10" ry="13" fill="#fff"/>'
    .'<circle cx="38" cy="85" r="5" fill="#0B3D91"/><circle cx="62" cy="85" r="5" fill="#0B3D91"/>'
    .'<path d="M36 105q14 14 28 0z" fill="#0B3D91"/></svg>';
}
function top($title, $act = ''){
    $m = ['pelanggan'=>'Pelanggan','pegawai'=>'Pegawai','jenis_barang'=>'Jenis Barang','layanan'=>'Layanan','tarif'=>'Tarif'];
    $l = fn($h, $t, $k) => '<a href="'.$h.'" class="'.($act === $k ? 'on' : '').'">'.$t.'</a>';
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
        .'<title>'.e($title).' - Waundry</title><link rel="stylesheet" href="assets/style.css"></head><body>'
        .'<aside><div class="brand">'.drop(30).'<b>Waundry</b></div><nav>'
        .$l('dashboard.php','Dashboard','dashboard').$l('pesanan.php','Pesanan','pesanan').'<small>Data master</small>';
    foreach ($m as $k => $v) echo $l("master.php?t=$k", $v, $k);
    echo '<small>Hasil</small>'.$l('laporan.php','Laporan','laporan').'</nav>'
        .'<div class="me">'.e($_SESSION['u']['Nama_Pegawai']).'<br><span>'.e($_SESSION['u']['Jabatan']).'</span><a href="logout.php">Keluar</a></div></aside>'
        .'<main><h1>'.e($title).'</h1>';
    if (!empty($_SESSION['f'])) {[$t, $c] = $_SESSION['f']; unset($_SESSION['f']); echo '<div class="msg '.$c.'">'.e($t).'</div>';}
}
function bottom(){echo '</main></body></html>';}
