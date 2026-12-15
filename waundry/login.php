<?php
require 'config.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Password di database disimpan sebagai SHA-256
    $u = q("SELECT * FROM pegawai WHERE Username=? AND Password_Hash=? AND Status_Pegawai='Aktif'",
           [trim($_POST['u'] ?? ''), hash('sha256', $_POST['p'] ?? '')])->fetch();
    if ($u) {session_regenerate_id(true); unset($u['Password_Hash']); $_SESSION['u'] = $u; header('Location: dashboard.php'); exit;}
    $err = 'Username atau password salah, atau akun sudah tidak aktif.';
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Masuk - Waundry</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="pub login"><form method="post" class="box">
<div class="mascot"><?= drop(70) ?></div><h2>Masuk ke Waundry</h2>
<?php if ($err): ?><div class="msg err"><?= e($err) ?></div><?php endif; ?>
<label>Username<input name="u" required autofocus></label>
<label>Password<input type="password" name="p" required></label>
<button class="btn">Masuk</button><a href="index.php" class="back">Kembali ke beranda</a></form></body></html>
