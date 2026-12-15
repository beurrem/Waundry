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

function can($menu){
    $akses = [
        'Admin'            => ['dashboard','pesanan','pelanggan','pegawai','jenis_barang','layanan','tarif','laporan'],
        'Kasir'            => ['pesanan','pelanggan'],
        'Operator Laundry' => ['pesanan'],
        'Kurir'            => ['pesanan'],
    ];
    return in_array($menu, $akses[$_SESSION['u']['Jabatan'] ?? ''] ?? [], true);
}
function home(){return can('dashboard') ? 'dashboard.php' : 'pesanan.php';}
function guard($menu){
    auth();
    if (!can($menu)) {flash('Kamu tidak punya akses ke halaman itu.', 'err'); header('Location: '.home()); exit;}
}

function flash($m, $c = 'ok'){$_SESSION['f'] = [$m, $c];}
function tag($s){
    $m = ['Lunas'=>'g','Selesai'=>'g','Aktif'=>'g','Member'=>'bl','Diproses'=>'bl','DP'=>'bl','Dikirim'=>'bl',
          'Siap dikirim'=>'yl','Siap diambil'=>'yl','Dibatalkan'=>'rd','Gagal'=>'rd','Tidak Aktif'=>'rd'];
    return '<span class="tag '.($m[$s] ?? 'gr').'">'.e($s).'</span>';
}
function drop($w = 64){
    return '<svg width="'.$w.'" viewBox="0 0 64 64" aria-hidden="true"><circle cx="26" cy="38" r="20" fill="none" stroke="currentColor" stroke-width="5"/>'
    .'<path d="M14 38q6-7 12 0t12 0" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>'
    .'<circle cx="48" cy="17" r="10" fill="#FFD23F"/><circle cx="53" cy="46" r="6" fill="none" stroke="currentColor" stroke-width="4"/></svg>';
}
function top($title, $act = ''){
    $m = ['pelanggan'=>'Pelanggan','pegawai'=>'Pegawai','jenis_barang'=>'Jenis Barang','layanan'=>'Layanan','tarif'=>'Tarif'];
    $l = fn($h, $t, $k) => can($k) ? '<a href="'.$h.'" class="'.($act === $k ? 'on' : '').'">'.$t.'</a>' : '';
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
        .'<title>'.e($title).' - Waundry</title><link rel="stylesheet" href="assets/style.css?v=3"></head><body>'
        .'<aside><div class="brand">'.drop(30).'<b>Waundry</b></div><nav>'
        .$l('dashboard.php','Dashboard','dashboard').$l('pesanan.php','Pesanan','pesanan');
    if (array_filter(array_keys($m), 'can')) echo '<small>Data master</small>';
    foreach ($m as $k => $v) echo $l("master.php?t=$k", $v, $k);
    if (can('laporan')) echo '<small>Hasil</small>'.$l('laporan.php','Laporan','laporan');
    echo '</nav>'
        .'<div class="me">'.e($_SESSION['u']['Nama_Pegawai']).'<br><span>'.e($_SESSION['u']['Jabatan']).'</span><a href="logout.php">Keluar</a></div></aside>'
        .'<main><h1>'.e($title).'</h1>';
    if (!empty($_SESSION['f'])) {[$t, $c] = $_SESSION['f']; unset($_SESSION['f']); echo '<div class="msg '.$c.'">'.e($t).'</div>';}
}
function bottom(){echo '</main><script>document.querySelector("nav a.on")?.scrollIntoView({inline:"center",block:"nearest"})</script></body></html>';}
