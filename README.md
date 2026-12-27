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
├── images/           bukti hasil pengujian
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

## Langkah Pengujian dan Bukti Hasil
Jalankan berurutan setelah instalasi dan impor database.

### 1. Class Mobil
**Langkah:** Buka `http://localhost/lab10_php_oop/mobil.php`.

**Hasil:** Info dua object tampil; warna object pertama berubah menjadi Merah. **Status: PASS**

![Keluaran class Mobil](images/mobil.png)

### 2. Class Mahasiswa (Latihan 1)
**Langkah:** Buka `http://localhost/lab10_php_oop/latihan/mahasiswa.php`.

**Hasil:** Hanya program studi object B yang berubah. **Status: PASS**

![Tiga object Mahasiswa](images/mhs.png)

### 3. Class Form
**Langkah:** Buka `http://localhost/lab10_php_oop/form_input.php`.

**Hasil:** Seluruh jenis input tampil. **Status: PASS**

![Form input mahasiswa](images/form.png)

### 4. Kirim data form
**Langkah:** Isi seluruh field wajib, pilih hobi, lalu klik **Simpan Data**.

**Hasil:** Data tampil kembali, tag HTML tampil sebagai teks, password tidak ditampilkan. **Status: PASS**

![Data POST diterima](images/terima.png)

### 5. Koneksi database
**Langkah:** Buka `http://localhost/lab10_php_oop/tes_koneksi.php`.

**Hasil:** Muncul pesan koneksi berhasil. **Status: PASS**

![Koneksi berhasil](images/koneksi.png)

### 6. Validasi user
**Langkah:** Buka `http://localhost/lab10_php_oop/user_input.php`, isi email `salah`, lalu simpan.

**Hasil:** Data ditolak. **Status: PASS**

![Email tidak valid](images/user_invalid.png)

### 7. Simpan user
**Langkah:** Ganti email menjadi `uji@example.com`, lalu simpan. Setelah itu klik **Hapus**.

**Hasil:** Data tersimpan, lalu dapat dihapus. **Status: PASS**

![User berhasil disimpan](images/user_ok.png)

### 8. Daftar artikel
**Langkah:** Buka `http://localhost/lab10_php_oop/artikel/index`.

**Hasil:** Halaman tampil dengan template dan daftar kosong. **Status: PASS**

![Daftar artikel awal](images/list_empty.png)

### 9. Tambah artikel (Create)
**Langkah:** Klik **Tambah Artikel**, isi judul `O'Reilly "PHP" <script>alert(1)</script>` dan isi, lalu simpan.

**Hasil:** Data tersimpan; tag script tampil sebagai teks. **Status: PASS**

![Form tambah](images/tambah.png)

![Artikel berhasil ditambahkan](images/list_add.png)

### 10. Ubah artikel (Update)
**Langkah:** Klik **Ubah**, ganti judul menjadi `Belajar PHP OOP`, lalu simpan.

**Hasil:** Judul baru tampil. **Status: PASS**

![Form ubah berisi data lama](images/ubah.png)

![Hasil perubahan](images/list_upd.png)

### 11. Hapus artikel (Delete)
**Langkah:** Klik **Hapus**, lalu konfirmasi.

**Hasil:** Data hilang dari daftar. **Status: PASS**

![Daftar setelah dihapus](images/list_del.png)

### 12. Validasi artikel
**Langkah:** Pada form tambah, isi judul dan isi dengan spasi saja, lalu simpan.

**Hasil:** Muncul pesan wajib diisi. **Status: PASS**

![Validasi sisi server](images/invalid.png)

### 13. Route tidak terdaftar
**Langkah:** Buka `http://localhost/lab10_php_oop/admin/rahasia`.

**Hasil:** Halaman 404 tampil. **Status: PASS**

![Halaman 404](images/404.png)

### Pemeriksaan tambahan
| Skenario | Hasil | Status |
|---|---|---|
| Kirim form artikel kosong | Ditahan validasi `required` browser | PASS |
| Buka `artikel/ubah?id=9999` | HTTP 404 | PASS |
| Buka `artikel/hapus` dengan GET | HTTP 403 | PASS |

## Kendala dan Solusi
| Kendala | Solusi |
|---|---|
| Koneksi database gagal karena root MariaDB di Ubuntu memakai `unix_socket` | Mengubah autentikasi root lokal ke password kosong (hanya untuk latihan) |
| `artikel/index` menghasilkan 404 | Mengaktifkan `mod_rewrite` dan `AllowOverride All`, lalu restart Apache |
