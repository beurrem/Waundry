<?php
require 'config.php'; auth();
$G = ['Laki-laki', 'Perempuan']; $A = ['Aktif', 'Tidak Aktif'];
// Konfigurasi tiap tabel master: [judul, primary key, field form, kolom daftar, (sql daftar)]
// Field: [label, tipe | array pilihan | 'fk:tabel:kolom_id:kolom_nama', nullable?]
$T = [
 'pelanggan' => ['Pelanggan', 'Id_Pelanggan', [
   'Nama_Pelanggan'=>['Nama lengkap','text'], 'Jenis_Kelamin'=>['Jenis kelamin',$G], 'No_Hp'=>['No. HP','text'],
   'Email'=>['Email','email',1], 'Alamat'=>['Alamat','textarea',1], 'Jenis_Pelanggan'=>['Jenis pelanggan',['Reguler','Member']], 'Status_Pelanggan'=>['Status',$A]],
   ['Id_Pelanggan'=>'ID','Nama_Pelanggan'=>'Nama','No_Hp'=>'No. HP','Jenis_Pelanggan'=>'Jenis','Status_Pelanggan'=>'Status']],
 'pegawai' => ['Pegawai', 'Id_Pegawai', [
   'Nama_Pegawai'=>['Nama lengkap','text'], 'Jenis_Kelamin'=>['Jenis kelamin',$G], 'No_Hp'=>['No. HP','text'],
   'Email'=>['Email','email',1], 'Alamat'=>['Alamat','textarea',1], 'Tanggal_Masuk'=>['Tanggal masuk','date'],
   'Jabatan'=>['Jabatan',['Admin','Kasir','Operator Laundry','Kurir']], 'Username'=>['Username','text'],
   'Password_Hash'=>['Password','password'], 'Status_Pegawai'=>['Status',$A], 'Gaji_Pokok'=>['Gaji pokok','number']],
   ['Id_Pegawai'=>'ID','Nama_Pegawai'=>'Nama','Jabatan'=>'Jabatan','No_Hp'=>'No. HP','Status_Pegawai'=>'Status']],
 'jenis_barang' => ['Jenis Barang', 'Id_Barang', [
   'Nama_Barang'=>['Nama barang','text'], 'Satuan'=>['Satuan',['Kg','Pcs','Pasang']]],
   ['Id_Barang'=>'ID','Nama_Barang'=>'Nama barang','Satuan'=>'Satuan']],
 'layanan' => ['Layanan', 'Id_Layanan', [
   'Nama_Layanan'=>['Nama layanan','text'], 'Durasi_Hari'=>['Durasi (hari)','number']],
   ['Id_Layanan'=>'ID','Nama_Layanan'=>'Nama layanan','Durasi_Hari'=>'Durasi (hari)']],
 'tarif' => ['Tarif', 'Id_Tarif', [
   'Id_Barang'=>['Barang','fk:jenis_barang:Id_Barang:Nama_Barang'], 'Id_Layanan'=>['Layanan','fk:layanan:Id_Layanan:Nama_Layanan'], 'Harga'=>['Harga','number']],
   ['Id_Tarif'=>'ID','Nama_Barang'=>'Barang','Nama_Layanan'=>'Layanan','Harga'=>'Harga'],
   "SELECT t.*, b.Nama_Barang, l.Nama_Layanan FROM tarif t JOIN jenis_barang b USING(Id_Barang) JOIN layanan l USING(Id_Layanan) ORDER BY b.Nama_Barang, l.Id_Layanan"],
];
$t = $_GET['t'] ?? 'pelanggan'; if (!isset($T[$t])) $t = 'pelanggan';
[$name, $pk, $F, $cols] = $T[$t]; $sql = $T[$t][4] ?? "SELECT * FROM $t ORDER BY $pk";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['del'])) {
            q("DELETE FROM $t WHERE $pk=?", [$_POST['del']]); flash('Data berhasil dihapus.');
        } else {
            $id = $_POST['id'] ?? ''; $set = [];
            foreach ($F as $k => $f) {
                $v = trim($_POST[$k] ?? '');
                if ($f[1] === 'password') {if ($v === '') continue; $v = hash('sha256', $v);}
                elseif ($v === '' && !empty($f[2])) $v = null;
                $set[$k] = $v;
            }
            if ($id) {
                q("UPDATE $t SET ".implode(',', array_map(fn($k) => "$k=?", array_keys($set)))." WHERE $pk=?", [...array_values($set), $id]);
                flash('Data berhasil diperbarui.');
            } else {
                if ($t === 'pelanggan') { // pelanggan tidak punya akun login: kolom wajib diisi otomatis
                    $set['Username'] = 'pel_'.(preg_replace('/\D/', '', $set['No_Hp']) ?: uniqid());
                    $set['Password_Hash'] = hash('sha256', bin2hex(random_bytes(8)));
                }
                q("INSERT INTO $t (".implode(',', array_keys($set)).") VALUES (".implode(',', array_fill(0, count($set), '?')).")", array_values($set));
                flash('Data berhasil ditambahkan.');
            }
        }
    } catch (PDOException $x) {
        flash($x->getCode() == 23000 ? 'Gagal: data duplikat, atau masih dipakai oleh data lain.' : 'Gagal: '.$x->getMessage(), 'err');
        if (!isset($_POST['del'])) {header('Location: master.php?t='.$t.'&a='.(($_POST['id'] ?? '') ? 'edit&id='.$_POST['id'] : 'add')); exit;}
    }
    header("Location: master.php?t=$t"); exit;
}

top($name, $t);
if (isset($_GET['a'])) {
    $id = $_GET['id'] ?? ''; $r = $id ? q("SELECT * FROM $t WHERE $pk=?", [$id])->fetch() : [];
    echo '<form method="post" class="card form"><input type="hidden" name="id" value="'.e($id).'">';
    foreach ($F as $k => $f) {
        $v = $r[$k] ?? ''; $ty = $f[1];
        echo '<label'.($ty === 'textarea' ? ' class="w"' : '').'>'.e($f[0]);
        if (is_array($ty)) {
            echo '<select name="'.$k.'">'; foreach ($ty as $o) echo '<option'.($o == $v ? ' selected' : '').'>'.e($o).'</option>'; echo '</select>';
        } elseif (strpos($ty, 'fk:') === 0) {
            [, $ft, $fk, $fl] = explode(':', $ty); echo '<select name="'.$k.'">';
            foreach (q("SELECT $fk id, $fl n FROM $ft ORDER BY $fl") as $o) echo '<option value="'.$o['id'].'"'.($o['id'] == $v ? ' selected' : '').'>'.e($o['n']).'</option>'; echo '</select>';
        } elseif ($ty === 'textarea') {
            echo '<textarea name="'.$k.'" rows="2">'.e($v).'</textarea>';
        } elseif ($ty === 'password') {
            echo '<input type="password" name="'.$k.'"'.($id ? ' placeholder="Kosongkan jika tidak diganti"' : ' required').'>';
        } else {
            echo '<input type="'.$ty.'" name="'.$k.'" value="'.e($v).'"'.($ty === 'number' ? ' step="any" min="0"' : '').(empty($f[2]) ? ' required' : '').'>';
        }
        echo '</label>';
    }
    echo '<div class="w acts"><button class="btn">'.($id ? 'Simpan perubahan' : 'Tambah data').'</button><a class="btn alt" href="master.php?t='.$t.'">Batal</a></div></form>';
} else {
    echo '<div class="bar"><span></span><a class="btn" href="master.php?t='.$t.'&a=add">Tambah '.e(strtolower($name)).'</a></div><div class="card scroll"><table class="tbl"><tr>';
    foreach ($cols as $h) echo '<th>'.e($h).'</th>';
    echo '<th></th></tr>';
    foreach (q($sql) as $r) {
        echo '<tr>';
        foreach ($cols as $k => $h) {
            $v = $r[$k];
            echo '<td>'.(in_array($k, ['Harga', 'Gaji_Pokok']) ? rp($v) : (strpos($k, 'Status_') === 0 ? tag($v) : e($v))).'</td>';
        }
        echo '<td class="r"><a href="master.php?t='.$t.'&a=edit&id='.$r[$pk].'">Edit</a>'
            .'<form method="post" onsubmit="return confirm(\'Hapus data ini?\')"><input type="hidden" name="del" value="'.$r[$pk].'"><button class="lnk">Hapus</button></form></td></tr>';
    }
    echo '</table></div>';
}
bottom();
