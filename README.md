# Lab10Web — PHP OOP dan Framework Modular

## Deskripsi
Praktikum 10 Pemrograman Web: class/object, class library `Form` dan `Database`, serta aplikasi CRUD artikel modular dengan front controller dan routing whitelist.

## Kebutuhan Perangkat
PHP 8.x (ekstensi mysqli), Apache dengan `mod_rewrite`, MySQL/MariaDB, browser. Dapat memakai XAMPP atau Laragon.

## Instalasi
1. Salin folder proyek ke `htdocs/lab10_php_oop` (XAMPP) atau `www/lab10_php_oop` (Laragon).
2. Jalankan Apache dan MySQL.
3. Aktifkan `mod_rewrite` dan `AllowOverride All`.
4. Buka `http://localhost/lab10_php_oop/`.

## Konfigurasi Database
Impor `database.sql` (phpMyAdmin atau `mysql -u root < database.sql`), lalu sesuaikan `config.php`.
Jangan mengunggah kredensial produksi.

## Struktur Folder
```
lab10_php_oop/
├── .htaccess, config.php, index.php, database.sql, README.md
├── mobil.php, form_input.php, terima.php, tes_koneksi.php, user_input.php
├── latihan/mahasiswa.php
├── class/            Database.php, Form.php
├── module/artikel/   index.php, tambah.php, ubah.php, hapus.php, _form.php
└── template/         header.php, sidebar.php, footer.php
```

## Daftar Route
| Route | Method | Fungsi |
|---|---|---|
| artikel/index | GET | Daftar artikel |
| artikel/tambah | GET, POST | Tambah artikel |
| artikel/ubah?id=N | GET, POST | Ubah artikel |
| artikel/hapus | POST (token) | Hapus artikel |
| lainnya | - | Halaman 404 |

## Langkah Pengujian
1. Buka `mobil.php`, `latihan/mahasiswa.php`, `form_input.php`, `tes_koneksi.php`, `user_input.php`.
2. Buka `artikel/index`, tambah, ubah, lalu hapus satu data.
3. Kirim form dengan isian kosong dan pastikan data ditolak.
4. Buka `admin/rahasia` dan pastikan muncul 404.
