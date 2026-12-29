# BLK Mandiri: Informasi dan Pengelolaan Pelatihan

Proyek UAS FKKK5406 Pemrograman Berbasis Web, Kelompok 4 (Kasus 5: Balai Pelatihan Kerja Mandiri).
Dibuat dengan PHP OOP, MySQL, CSS dan JavaScript sendiri, tanpa framework atau library. Semua data fiktif.

> Status: rancangan. Perbarui README ini setelah aplikasi selesai.

**Alamat website:** https://[NAMA-DOMAIN].my.id

## Anggota dan fitur

| Nama | NIM | Menu / fitur |
|---|---|---|
| Muhammad Duta Pratama | 24111062 | Dashboard, ringkasan, login dan logout, repository |
| Radika Sandi | 24111045 | Jadwal: daftar, saringan bidang, pencarian |
| Rian Parlindungan Rumapea | 24111041 | Admin: tambah, ubah, hapus, aturan klien |
| Ayuni Parihat | 24111063 | Tentang: profil balai dan data tim |

## Aturan klien (diperiksa di server)

1. Jumlah terdaftar tidak boleh lebih dari kuota.
2. Pelatihan baru tidak boleh memakai tanggal mulai yang sudah lewat.
3. Pelatihan yang sudah punya pendaftar tidak boleh dihapus.

## Cara memasang di laptop (XAMPP atau Laragon)

1. Salin folder proyek ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Jalankan Apache dan MySQL.
3. Buat database `blk_mandiri` di phpMyAdmin, lalu impor `database.sql`.
4. Salin `config.contoh.php` menjadi `config.php`, isi data database dan pilih mode lokal.
5. Buka `buat_admin.php` di browser, buat akun admin dengan password kuat, lalu hapus file itu.
6. Buka `http://localhost/[nama-folder]/`.

## Cara memasang di hosting

1. Buat database di panel hosting, lalu impor `database.sql` (jangan buat database lewat perintah SQL).
2. Unggah file aplikasi ke `htdocs` milik domain, termasuk `.htaccess`.
3. Buat `config.php` dengan mode hosting (pesan error dimatikan).
4. Aktifkan SSL dan pastikan situs terbuka dengan https.
5. Jalankan `buat_admin.php` sekali, lalu hapus dari hosting.
6. Pastikan `config.php` dan `database.sql` tidak bisa dibuka lewat browser.

Akun admin tidak ditulis di sini. Akun dikirim ke dosen lewat chat pribadi.
