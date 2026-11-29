# Pertemuan 11: Integrasi PHP-MySQL dengan MySQLi dan Operasi READ

## Identitas

- Nama: Enrico Sandra
- NIM: 2611500005
- Kelompok: TI1A
- Tahun ajaran: 2026/2027 Gasal

## Tujuan dan perubahan

P11 melanjutkan proyek P10 dengan menghubungkan PHP ke MySQL menggunakan MySQLi, menjalankan kueri SELECT, mengambil hasil sebagai larik asosiatif, dan menampilkan data kontak dari basis data.

P10 disalin ke direktori ini sebagai baseline. Berkas P10 tetap dipertahankan; catatan P10 hanya diperbarui untuk mencerminkan cara menjalankan aplikasi melalui Laragon.

- koneksi.php menghubungkan aplikasi ke database db_pwd_2611500005 memakai MySQLi. Pada Laragon lokal, host localhost, pengguna root, dan password kosong.
- index.php menjalankan SELECT * FROM tbl_kontak_2611500005, memeriksa hasil kueri, lalu mengambil setiap baris dengan mysqli_fetch_assoc() ke dalam $dataKontak.
- Data basis data ditampilkan dengan foreach. Setiap nilai dilewatkan ke fungsi bersihkan() yang memakai htmlspecialchars(); isi pesan juga memakai nl2br().
- Jika kueri berhasil tetapi tidak menghasilkan baris, halaman menampilkan “Belum ada data kontak yang tersimpan.”
- Session masih dipakai oleh rencana kegiatan dan validasi/kiriman formulir Kontak dari baseline P10. Daftar kontak P11 membaca MySQL; belum ada operasi INSERT ke basis data.

## Berkas proyek

- index.php: halaman profil, formulir, kueri SELECT, dan penyajian data kontak.
- koneksi.php: konfigurasi dan pemeriksaan koneksi MySQLi.
- fungsi.php: fungsi bersihkan() dan tebal().
- script.js dan style.css: validasi formulir dan tampilan dari baseline P10.
- db_pwd_2611500005.sql: hasil ekspor Quick/SQL database Laragon melalui phpMyAdmin, berisi struktur dan data contoh.
- img/foto-profil.jpg: foto profil dari baseline P10.

## Pengujian

- `php -l` menyatakan index.php dan fungsi.php P10 serta index.php, fungsi.php, dan koneksi.php P11 tidak memiliki kesalahan sintaks.
- Laragon/Chrome: P10 dan P11 berhasil dibuka. phpMyAdmin menunjukkan database db_pwd_2611500005, tabel tbl_kontak_2611500005, dan satu baris data contoh.
- Koneksi dan SELECT berhasil pada P11; halaman menampilkan baris Andi dengan sembilan atribut sesuai isi tabel.
- Database diekspor melalui phpMyAdmin dengan metode Quick dan format SQL. Berkas hasil unduhan ditempatkan di direktori ini; pemeriksaan isi menemukan CREATE TABLE, INSERT, dan data contoh.
- Kondisi hasil kosong diuji sementara dengan menambahkan `WHERE 1 = 0` pada SELECT. Halaman menampilkan “Belum ada data kontak yang tersimpan.” Query normal dipulihkan setelah pengujian.
- Kegagalan SELECT diuji dengan nama tabel sementara yang tidak tersedia. Halaman menampilkan “Kueri SELECT gagal dijalankan.” Query normal dipulihkan setelah pengujian.
- Kegagalan koneksi diuji dengan nama database sementara yang tidak tersedia. Setelah warning MySQLi disenyapkan, halaman hanya menampilkan “Koneksi ke basis data gagal.” Konfigurasi database dipulihkan setelah pengujian.
- Pengujian kondisi kosong tidak menghapus data dari database. Setelah seluruh pemeriksaan, database tetap berisi satu data contoh.

## Menjalankan aplikasi

Jalankan Apache dan MySQL dari Laragon, lalu buka:

http://localhost/PWD/2627o/ti1a/2611500005%20-%20PWD-%20TI1A%20-%202627O/pertemuan-11/

phpMyAdmin lokal tersedia di http://localhost/phpmyadmin.
