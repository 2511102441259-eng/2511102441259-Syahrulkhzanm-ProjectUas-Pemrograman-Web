from pathlib import Path

readme = """# Sistem Informasi Perpustakaan Berbasis Web

## 1. Judul Proyek
**Sistem Informasi Perpustakaan Berbasis Web**

## 2. Deskripsi Singkat
Sistem Informasi Perpustakaan Berbasis Web adalah aplikasi sederhana untuk membantu admin mengelola data buku dan kategori perpustakaan. Aplikasi ini dibuat menggunakan HTML5, CSS3, PHP Native, dan MySQL.

Fitur utama:
- Registrasi, login, dan logout admin.
- Dashboard untuk melihat jumlah buku dan kategori.
- Menambah, melihat, mengubah, dan menghapus data buku (CRUD).
- Mengelola kategori buku.
- Mencari buku berdasarkan judul atau penulis.
- Memfilter buku berdasarkan kategori.
- Mengunggah gambar sampul buku.

## 3. Teknologi yang Digunakan
- HTML5
- CSS3 Native
- PHP Native
- MySQL
- XAMPP atau Laragon

## 4. Cara Instalasi di Localhost

### A. Menggunakan XAMPP
1. Salin folder proyek bernama `perpustakaan` ke dalam folder `C:\\xampp\\htdocs\\`.
2. Buka XAMPP Control Panel.
3. Jalankan **Apache** dan **MySQL**.
4. Buka browser, lalu akses `http://localhost/phpmyadmin`.
5. Pilih menu **Import**, lalu pilih file `database.sql` dari folder proyek.
6. Jalankan proses import sampai database `db_perpustakaan` berhasil dibuat.
7. Pastikan pengaturan pada `config/koneksi.php` sesuai dengan konfigurasi MySQL lokal:
   - Host: `localhost`
   - Username: `root`
   - Password: kosong (konfigurasi bawaan XAMPP; sesuaikan jika berbeda)
   - Database: `db_perpustakaan`
8. Pastikan folder `assets/uploads/` tersedia dan dapat ditulisi oleh PHP.
9. Buka `http://localhost/perpustakaan` di browser.

### B. Menggunakan Laragon
1. Salin folder proyek bernama `perpustakaan` ke dalam folder `C:\\laragon\\www\\`.
2. Buka Laragon, lalu klik **Start All**.
3. Buka phpMyAdmin atau HeidiSQL dari Laragon.
4. Import file `database.sql`.
5. Sesuaikan host, username, password, dan nama database pada `config/koneksi.php` dengan konfigurasi MySQL Laragon.
6. Pastikan folder `assets/uploads/` tersedia dan dapat ditulisi oleh PHP.
7. Buka `http://localhost/perpustakaan` di browser. Jika virtual host Laragon aktif, alamat proyek juga dapat mengikuti nama folder, misalnya `http://perpustakaan.test`.

## 5. Akun Demo Admin
Buat akun demo melalui halaman **Daftar/Register** setelah database berhasil diimpor, menggunakan data berikut:

- **Username:** `admin`
- **Password:** `Admin123!`

Setelah registrasi berhasil, buka halaman login dan masuk menggunakan username serta password tersebut. Password akan disimpan dalam bentuk hash oleh aplikasi, bukan sebagai teks biasa.

> Catatan: Jika username `admin` sudah pernah terdaftar, langsung gunakan akun tersebut untuk login atau pilih username lain.

## 6. Catatan Penggunaan
- Format gambar sampul yang diterima: JPG, PNG, atau WEBP.
- Ukuran gambar maksimal: 2 MB.
- Gunakan akun admin untuk mengakses dashboard dan mengelola data.
- Untuk penggunaan di server publik, ganti kredensial demo dan lakukan pengamanan konfigurasi server.
"""
path = Path("/mnt/data/README.md")
path.write_text(readme, encoding="utf-8")
print("Berhasil membuat", path)
