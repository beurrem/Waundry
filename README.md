[README.md](https://github.com/user-attachments/files/36369611/README.md)
# Waundry

Aplikasi web manajemen laundry berbasis PHP dan MySQL. Dibuat untuk Tugas Besar Basis Data (Progress Report 4: UI/UX dan Integrasi Database).

## Fitur

- **Landing page** dengan daftar harga yang diambil dari database
- **Login pegawai** dengan password ter-hash (SHA-256)
- **Dashboard** berisi statistik, pesanan terbaru, dan grafik pesanan per status
- **Data master** (pelanggan, pegawai, jenis barang, layanan, tarif): lihat, tambah, edit, hapus
- **Pesanan**: buat pesanan baru (total dihitung otomatis), detail pesanan, ubah status, catat pembayaran, hapus
- **Laporan**: rekap per bulan, pendapatan per layanan, pelanggan teratas, dan cetak

## Teknologi

PHP (PDO), MySQL, HTML, CSS, dan sedikit JavaScript. Dijalankan dengan XAMPP.

## Cara instalasi

1. Install [XAMPP](https://www.apachefriends.org/) lalu jalankan **Apache** dan **MySQL**.
2. Buka `http://localhost/phpmyadmin` dan import file `Dump20261214.sql`. Database `waundry` akan terbuat otomatis.
3. Salin seluruh file proyek ke folder `C:\xampp\htdocs\waundry\`.
4. Jika MySQL memakai password, ubah di `config.php`:
   ```php
   new PDO('mysql:host=localhost;dbname=waundry;charset=utf8mb4', 'root', 'PASSWORD_ANDA', ...)
   ```
5. Buka `http://localhost/waundry/` di browser.

## Akun login

| Peran | Username | Password |
|---|---|---|
| Admin | `Jamal_admin` | `password123` |
| Kasir | `siti_kasir` | `password123` |
| Operator Laundry | `agus_op` | `password123` |
| Kurir | `joko_kurir` | `password123` |

Semua akun pegawai berstatus Aktif memakai password yang sama. Akun dengan status Tidak Aktif (misalnya `maya_kasir`) tidak bisa masuk.

## Struktur file

| File | Fungsi |
|---|---|
| `index.php` | Landing page |
| `login.php`, `logout.php` | Masuk dan keluar |
| `dashboard.php` | Halaman utama setelah login |
| `master.php` | CRUD data master |
| `pesanan.php` | Daftar, tambah, detail, dan hapus pesanan |
| `laporan.php` | Laporan dan rekapitulasi |
| `config.php` | Koneksi database dan fungsi bantu |
| `assets/style.css` | Tampilan |
| `Dump20261214.sql` | Struktur dan data database |

## Anggota kelompok

- Nama 1
- Nama 2
- Nama 3
