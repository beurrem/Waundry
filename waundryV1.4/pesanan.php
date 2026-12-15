<?php
require 'config.php'; guard('pesanan');
$jab = $_SESSION['u']['Jabatan']; $full = in_array($jab, ['Admin', 'Kasir']); $admin = $jab === 'Admin';
$ONGKIR = 3000; // biaya kalau pesanan dikirim
$S = ['Diproses', 'Siap dikirim', 'Dikirim', 'Siap diambil', 'Selesai', 'Dibatalkan'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $boleh = $admin ? ['new', 'status', 'bayar', 'del'] : ($full ? ['new', 'status', 'bayar'] : ['status']);
    if (!in_array($_POST['do'] ?? '', $boleh)) {flash('Kamu tidak punya akses untuk aksi itu.', 'err'); header('Location: pesanan.php'); exit;}
    try {
        switch ($_POST['do'] ?? '') {
        case 'new':
            $items = []; $tot = 0; $dur = 1;
            foreach ($_POST['tarif'] ?? [] as $i => $tid) {
                $qty = (float)($_POST['qty'][$i] ?? 0); if (!$tid || $qty <= 0) continue;
                $t = q("SELECT t.Harga, l.Durasi_Hari FROM tarif t JOIN layanan l USING(Id_Layanan) WHERE t.Id_Tarif=?", [$tid])->fetch(); if (!$t) continue;
                $items[] = [$tid, $qty, $t['Harga'], $qty * $t['Harga'], trim($_POST['cat'][$i] ?? '') ?: null];
                $tot += $qty * $t['Harga']; $dur = max($dur, $t['Durasi_Hari']);
            }
            if (!$items) {flash('Tambahkan minimal satu item dengan jumlah lebih dari 0.', 'err'); header('Location: pesanan.php?a=add'); exit;}
            $metode = ($_POST['metode'] ?? '') === 'Dikirim' ? 'Dikirim' : 'Diambil Sendiri';
            $kirim = $metode === 'Dikirim' ? $ONGKIR : 0;
            $tot += $kirim;
            $pdo->beginTransaction();
            $next = (int)q("SELECT COALESCE(MAX(Id_Pesanan),0)+1 n FROM pesanan")->fetch()['n'];
            q("INSERT INTO pesanan (Kode_Pesanan,Id_Pelanggan,Id_Pegawai,Tanggal_Masuk,Estimasi_Selesai,Total_Harga,Status_Pesanan,Metode_Pengambilan,Biaya_Kirim)
            VALUES (?,?,?,CURDATE(),DATE_ADD(CURDATE(),INTERVAL ? DAY),?,'Diproses',?,?)",
            [sprintf('WD-%s-%04d', date('Y'), $next), $_POST['pel'], $_SESSION['u']['Id_Pegawai'], $dur, $tot,
                $metode, $kirim]);
            $id = $pdo->lastInsertId();
            foreach ($items as $it) q("INSERT INTO detail_pesanan (Id_Pesanan,Id_Tarif,Kuantitas,Harga_Satuan,Subtotal,Catatan) VALUES (?,?,?,?,?,?)", [$id, ...$it]);
            $pdo->commit(); flash('Pesanan berhasil dibuat.'); header("Location: pesanan.php?a=view&id=$id"); exit;
        case 'status':
            q("UPDATE pesanan SET Status_Pesanan=?, Tanggal_Selesai=IF(?='Selesai', CURDATE(), Tanggal_Selesai) WHERE Id_Pesanan=?", [$_POST['s'], $_POST['s'], $id]);
            flash('Status pesanan diperbarui.'); header("Location: pesanan.php?a=view&id=$id"); exit;
        case 'bayar':
            q("INSERT INTO pembayaran (Id_Pesanan,Jumlah_Dibayar,Metode_Pembayaran,Status_Pembayaran) VALUES (?,?,?,?)", [$id, $_POST['jml'], $_POST['met'], $_POST['sp']]);
            flash('Pembayaran dicatat.'); header("Location: pesanan.php?a=view&id=$id"); exit;
        case 'del':
            $pdo->beginTransaction();
            foreach (['detail_pesanan', 'pembayaran', 'logistik'] as $tb) q("DELETE FROM $tb WHERE Id_Pesanan=?", [$id]);
            q("DELETE FROM pesanan WHERE Id_Pesanan=?", [$id]);
            $pdo->commit(); flash('Pesanan berhasil dihapus.'); header('Location: pesanan.php'); exit;
        }
    } catch (Throwable $x) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        flash('Gagal: '.$x->getMessage(), 'err'); header('Location: pesanan.php'.($id ? "?a=view&id=$id" : '')); exit;
    }
}

$a = $_GET['a'] ?? 'list';
if ($a === 'add' && !$full) {flash('Kamu tidak punya akses membuat pesanan.', 'err'); header('Location: pesanan.php'); exit;}
if ($a === 'view') {
    $id = (int)($_GET['id'] ?? 0);
    $p = q("SELECT p.*, c.Nama_Pelanggan, c.No_Hp, c.Alamat, g.Nama_Pegawai FROM pesanan p JOIN pelanggan c ON c.Id_Pelanggan=p.Id_Pelanggan LEFT JOIN pegawai g ON g.Id_Pegawai=p.Id_Pegawai WHERE p.Id_Pesanan=?", [$id])->fetch();
    if (!$p) {flash('Pesanan tidak ditemukan.', 'err'); header('Location: pesanan.php'); exit;}
    $it = q("SELECT d.*, b.Nama_Barang, b.Satuan, l.Nama_Layanan FROM detail_pesanan d JOIN tarif t ON t.Id_Tarif=d.Id_Tarif JOIN jenis_barang b ON b.Id_Barang=t.Id_Barang JOIN layanan l ON l.Id_Layanan=t.Id_Layanan WHERE d.Id_Pesanan=?", [$id])->fetchAll();
    $by = q("SELECT * FROM pembayaran WHERE Id_Pesanan=? ORDER BY Id_Pembayaran", [$id])->fetchAll();
    $paid = array_sum(array_map(fn($y) => in_array($y['Status_Pembayaran'], ['Lunas', 'DP']) ? $y['Jumlah_Dibayar'] : 0, $by));
    top('Pesanan '.$p['Kode_Pesanan'], 'pesanan'); ?>
    <div class="two">
     <div class="card"><h2>Informasi</h2><dl>
      <dt>Pelanggan</dt><dd><?= e($p['Nama_Pelanggan']) ?>, <?= e($p['No_Hp']) ?></dd>
      <dt>Alamat</dt><dd><?= e($p['Alamat'] ?: '-') ?></dd>
      <dt>Tanggal masuk</dt><dd><?= e($p['Tanggal_Masuk']) ?></dd>
      <dt>Estimasi selesai</dt><dd><?= e($p['Estimasi_Selesai'] ?: '-') ?></dd>
      <dt>Dilayani oleh</dt><dd><?= e($p['Nama_Pegawai'] ?: '-') ?></dd>
      <dt>Pengambilan</dt><dd><?= e($p['Metode_Pengambilan']) ?></dd>
      <dt>Status</dt><dd><?= tag($p['Status_Pesanan']) ?></dd></dl>
      <?php if ($full): ?>
      <form method="post" class="inline"><input type="hidden" name="do" value="status"><input type="hidden" name="id" value="<?= $id ?>">
       <select name="s"><?php foreach ($S as $s) echo '<option'.($s === $p['Status_Pesanan'] ? ' selected' : '').'>'.$s.'</option>'; ?></select><button class="btn sm">Ubah status</button></form></div>
      <?php endif; ?></div>
     <div class="card"><h2>Pembayaran</h2>
      <table class="tbl"><tr><th>Tanggal</th><th>Metode</th><th>Jumlah</th><th>Status</th></tr>
      <?php foreach ($by as $y): ?><tr><td><?= e(substr($y['Tanggal_Pembayaran'], 0, 10)) ?></td><td><?= e($y['Metode_Pembayaran']) ?></td><td><?= rp($y['Jumlah_Dibayar']) ?></td><td><?= tag($y['Status_Pembayaran']) ?></td></tr><?php endforeach; ?>
      <?php if (!$by) echo '<tr><td colspan="4">Belum ada pembayaran.</td></tr>'; ?></table>
      <p>Terbayar <b><?= rp($paid) ?></b> dari <b><?= rp($p['Total_Harga']) ?></b>. Sisa <b><?= rp(max(0, $p['Total_Harga'] - $paid)) ?></b></p>
      <form method="post" class="inline"><input type="hidden" name="do" value="bayar"><input type="hidden" name="id" value="<?= $id ?>">
       <input type="number" name="jml" min="0" step="any" placeholder="Jumlah" required>
       <select name="met"><?php foreach (['Cash', 'Transfer', 'QRIS', 'E-Wallet'] as $m) echo "<option>$m</option>"; ?></select>
       <select name="sp"><?php foreach (['Lunas', 'DP', 'Belum Dibayar', 'Gagal'] as $m) echo "<option>$m</option>"; ?></select><button class="btn sm">Catat</button></form></div>
    </div>
    <div class="card scroll"><h2>Rincian cucian</h2><table class="tbl"><tr><th>Barang</th><th>Layanan</th><th>Jumlah</th><th>Harga satuan</th><th>Subtotal</th><th>Catatan</th></tr>
     <?php foreach ($it as $d): ?><tr><td><?= e($d['Nama_Barang']) ?></td><td><?= e($d['Nama_Layanan']) ?></td><td><?= e(rtrim(rtrim($d['Kuantitas'], '0'), '.')) ?> <?= e($d['Satuan']) ?></td><td><?= rp($d['Harga_Satuan']) ?></td><td><?= rp($d['Subtotal']) ?></td><td><?= e($d['Catatan']) ?></td></tr><?php endforeach; ?>
     <?php if ($p['Biaya_Kirim'] > 0): ?><tr><td colspan="4">Biaya kirim</td><td colspan="2"><?= rp($p['Biaya_Kirim']) ?></td></tr><?php endif; ?>
     <tr class="sum"><td colspan="4">Total</td><td colspan="2"><?= rp($p['Total_Harga']) ?></td></tr></table></div>
    <div class="acts"><a class="btn alt" href="pesanan.php">Kembali</a>
    <?php if ($admin): ?>
     <form method="post" onsubmit="return confirm('Hapus pesanan beserta rincian dan pembayarannya?')"><input type="hidden" name="do" value="del"><input type="hidden" name="id" value="<?= $id ?>"><button class="btn red">Hapus pesanan</button></form></div>
    <?php endif; ?>
    <?php bottom(); exit;
}

if ($a === 'add') {
    $tar = q("SELECT t.Id_Tarif, t.Harga, b.Nama_Barang, b.Satuan, l.Nama_Layanan FROM tarif t JOIN jenis_barang b ON b.Id_Barang=t.Id_Barang JOIN layanan l ON l.Id_Layanan=t.Id_Layanan ORDER BY b.Nama_Barang, l.Id_Layanan")->fetchAll();
    top('Pesanan baru', 'pesanan'); ?>
    <form method="post" class="card"><input type="hidden" name="do" value="new">
     <div class="form"><label>Pelanggan<select name="pel" required><?php foreach (q("SELECT Id_Pelanggan,Nama_Pelanggan FROM pelanggan WHERE Status_Pelanggan='Aktif' ORDER BY Nama_Pelanggan") as $c) echo '<option value="'.$c['Id_Pelanggan'].'">'.e($c['Nama_Pelanggan']).'</option>'; ?></select></label>
      <label>Pengambilan<select name="metode" id="metode" onchange="hit()"><option>Diambil Sendiri</option><option value="Dikirim">Dikirim (+<?= rp($ONGKIR) ?>)</option></select></label></div>
     <h2>Item cucian</h2><div id="lines"></div>
     <button type="button" class="btn alt sm" onclick="add()">Tambah item</button>
     <p class="total">Total: <b id="tot">Rp 0</b></p>
     <div class="acts"><button class="btn">Simpan pesanan</button><a class="btn alt" href="pesanan.php">Batal</a></div></form>
    <template id="row"><div class="line"><select name="tarif[]"><option value="">Pilih barang dan layanan</option>
     <?php foreach ($tar as $t) echo '<option value="'.$t['Id_Tarif'].'" data-h="'.$t['Harga'].'">'.e($t['Nama_Barang'].' - '.$t['Nama_Layanan'].' ('.rp($t['Harga']).' / '.$t['Satuan'].')').'</option>'; ?></select>
     <input type="number" name="qty[]" min="0" step="0.01" placeholder="Jumlah"><input name="cat[]" placeholder="Catatan item">
     <button type="button" class="x" aria-label="Hapus item" onclick="this.parentNode.remove();hit()">x</button></div></template>
    <script>
    const L=document.getElementById('lines'),T=document.getElementById('row');
    function add(){L.append(T.content.cloneNode(true));}
    function hit(){let s=0;L.querySelectorAll('.line').forEach(r=>{s+=(+r.querySelector('select').selectedOptions[0].dataset.h||0)*(+r.querySelector('[name="qty[]"]').value||0)});if(document.getElementById('metode').value==='Dikirim')s+=<?= $ONGKIR ?>;document.getElementById('tot').textContent='Rp '+s.toLocaleString('id-ID')}
    L.addEventListener('input',hit);add();
    </script>
    <?php bottom(); exit;
}

$f = $_GET['s'] ?? '';
$rows = q("SELECT p.*, c.Nama_Pelanggan FROM pesanan p JOIN pelanggan c ON c.Id_Pelanggan=p.Id_Pelanggan ".($f ? "WHERE p.Status_Pesanan=? " : '')."ORDER BY p.Id_Pesanan DESC", $f ? [$f] : [])->fetchAll();
top('Pesanan', 'pesanan'); ?>
<div class="bar"><div class="chips"><a href="pesanan.php" class="<?= $f ? '' : 'on' ?>">Semua</a><?php foreach ($S as $s) echo '<a href="pesanan.php?s='.urlencode($s).'" class="'.($f === $s ? 'on' : '').'">'.$s.'</a>'; ?></div>
  <?php if ($full): ?><a class="btn" href="pesanan.php?a=add">Pesanan baru</a><?php endif; ?></div>
<div class="card scroll"><table class="tbl"><tr><th>Kode</th><th>Pelanggan</th><th>Masuk</th><th>Estimasi</th><th>Total</th><th>Status</th><th></th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['Kode_Pesanan']) ?></td><td><?= e($r['Nama_Pelanggan']) ?></td><td><?= e($r['Tanggal_Masuk']) ?></td><td><?= e($r['Estimasi_Selesai']) ?></td><td><?= rp($r['Total_Harga']) ?></td><td><?= tag($r['Status_Pesanan']) ?></td><td class="r"><a href="pesanan.php?a=view&id=<?= $r['Id_Pesanan'] ?>">Detail</a></td></tr><?php endforeach; ?>
<?php if (!$rows) echo '<tr><td colspan="7">Belum ada pesanan dengan status ini.</td></tr>'; ?></table></div>
<?php bottom();
