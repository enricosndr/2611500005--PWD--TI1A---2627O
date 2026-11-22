# Pertemuan 10: Analisis Data dan Dasar MySQL

## Identitas

- Nama: Enrico Sandra
- NIM: 2611500005
- Kelompok: TI1A
- Tahun ajaran: 2026/2027 Gasal

## Tujuan

P10 melanjutkan aplikasi formulir Kontak dari P9. Pekerjaan ini menganalisis delapan data formulir, merancang satu tabel MySQL dengan sembilan kolom, menyiapkan data awal, dan menyertakan berkas SQL yang dapat digunakan untuk membuat ulang basis data.

Integrasi PHP dengan MySQL belum termasuk ruang lingkup P10.

## Kondisi awal dan pemeriksaan

- `index.php`, `fungsi.php`, `script.js`, `style.css`, dan direktori `img/` disalin dari `pertemuan-09/`.
- `img/foto-profil.jpg` memakai foto yang sama dengan proyek P9.
- Profil disesuaikan menjadi Enrico Sandra, NIM 2611500005, dan program studi TI. IPK ditampilkan sebagai belum tersedia karena nilainya tidak ada di data proyek.
- PHP CLI 8.3.33 tersedia. `php -l` menyatakan `index.php` dan `fungsi.php` tidak memiliki kesalahan sintaks.
- Aplikasi merespons HTTP 200 melalui PHP development server pada `127.0.0.1:8010`; foto profil juga merespons HTTP 200.
- Apache, MySQL, dan phpMyAdmin tidak berjalan/tersedia pada lingkungan lokal saat pemeriksaan. Karena itu, pemeriksaan struktur dan data melalui phpMyAdmin belum dapat dilakukan.

## Data formulir Kontak

| Data | Atribut formulir | Jenis input | Rencana penyimpanan |
| --- | --- | --- | --- |
| Nama lengkap | `nama` | Text | `nama` |
| Email | `email` | Email | `email` |
| Semester | `semester` | Number | `semester` |
| Tanggal kunjungan | `tanggal` | Date | `tanggal` |
| Jenis pesan | `jenis_pesan` | Radio | `jenis_pesan` |
| Topik yang diminati | `minat[]` | Checkbox, dapat lebih dari satu | `minat`, teks dipisah koma seperti `HTML, CSS` |
| Program studi | `prodi` | Select | `prodi` |
| Pesan | `pesan` | Textarea | `pesan` |

NIM, nama mahasiswa, dan data profil lain bukan bagian dari data formulir Kontak. Ada perbedaan antara keterangan modul dan baseline P9: modul menyebut pilihan prodi SI/TI, sedangkan formulir P9 juga menyediakan BD. Semua kode prodi itu terdiri dari dua karakter, jadi tetap tertampung pada `VARCHAR(2)`.

## Rancangan basis data

- Basis data: `db_pwd_2611500005`
- Tabel: `tbl_kontak_2611500005`
- Kunci utama: `id INT PRIMARY KEY AUTO_INCREMENT`

| Kolom | Tipe data | Keterangan |
| --- | --- | --- |
| `id` | `INT` | Primary key dan auto increment |
| `nama` | `VARCHAR(50)` | Nama lengkap |
| `email` | `VARCHAR(255)` | Alamat email |
| `semester` | `TINYINT` | Nomor semester |
| `tanggal` | `DATE` | Tanggal kunjungan |
| `jenis_pesan` | `VARCHAR(20)` | Pertanyaan atau saran |
| `minat` | `VARCHAR(50)` | Satu/dua pilihan, misalnya `HTML, CSS` |
| `prodi` | `VARCHAR(2)` | Kode SI, BD, atau TI dari formulir P9 |
| `pesan` | `VARCHAR(300)` | Isi pesan |

`db_pwd_2611500005.sql` berisi perintah `CREATE DATABASE`, `CREATE TABLE`, dan satu `INSERT` contoh dari modul (Andi). Record tersebut adalah data kontak contoh, bukan data profil Enrico. Berkas dibuat sebagai SQL yang bisa diimpor ulang; berkas ini belum dihasilkan melalui fasilitas Export phpMyAdmin.

## Menjalankan dan mengimpor

Untuk membuka halaman dari folder proyek, jalankan `php -S 127.0.0.1:8010 -t pertemuan-10` pada root repository, lalu buka `http://127.0.0.1:8010/`. Akhiri server dengan Ctrl+C.

Setelah MySQL/phpMyAdmin tersedia, impor `db_pwd_2611500005.sql` melalui menu Import. Periksa tabel dengan `DESCRIBE tbl_kontak_2611500005;` dan record melalui tab Browse. Untuk memenuhi langkah ekspor modul, pilih database `db_pwd_2611500005`, gunakan Export method Quick dan format SQL, lalu simpan hasilnya di folder ini.

## Status

- [x] Menyalin baseline P9 ke P10 dan menyesuaikan identitas profil.
- [x] Mengidentifikasi delapan data formulir Kontak.
- [x] Merancang sembilan kolom dan menyiapkan berkas SQL berisi skema serta satu record contoh.
- [ ] Mengimpor SQL ke MySQL dan memeriksa tabel melalui phpMyAdmin (`DESCRIBE`/Structure).
- [ ] Memeriksa record di phpMyAdmin (Browse).
- [ ] Mengekspor dari phpMyAdmin (Quick, SQL) dan membandingkan hasil ekspor.

Pemeriksaan terakhir belum dilakukan karena Laragon tidak menampilkan jendela setelah dicoba dijalankan, dan tidak ada layanan Apache/MySQL yang aktif pada port lokal saat diperiksa. SQL yang disertakan sudah diperiksa isinya, tetapi keberhasilan impor/ekspor pada server MySQL belum terverifikasi.

