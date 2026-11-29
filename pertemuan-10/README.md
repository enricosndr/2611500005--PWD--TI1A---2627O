# Pertemuan 10: Analisis Data dan Dasar MySQL

## Identitas

- Nama: Enrico Sandra
- NIM: 2611500005
- Kelompok: TI1A
- Tahun ajaran: 2026/2027 Gasal

## Tujuan

P10 melanjutkan aplikasi formulir Kontak dari P9. Pekerjaan ini menganalisis delapan data formulir, merancang satu tabel MySQL dengan sembilan kolom, menyiapkan data awal, dan menyertakan hasil ekspor SQL untuk membuat ulang struktur serta data tabel.

Integrasi PHP dengan MySQL belum termasuk ruang lingkup P10.

## Kondisi awal dan pemeriksaan

- `index.php`, `fungsi.php`, `script.js`, `style.css`, dan direktori `img/` disalin dari `pertemuan-09/`.
- `img/foto-profil.jpg` memakai foto yang sama dengan proyek P9.
- Profil disesuaikan menjadi Enrico Sandra, NIM 2611500005, dan program studi TI sesuai kelompok TI1A. Semester 1 mengikuti tahun ajaran 2026/2027 Gasal; IPK ditampilkan sebagai belum tersedia karena nilainya tidak ada di data proyek.
- PHP CLI 8.3.33 tersedia. `php -l` menyatakan `index.php` dan `fungsi.php` tidak memiliki kesalahan sintaks.
- Aplikasi P10 sudah diperiksa melalui Laragon dan Google Chrome pada 2026-11-29. Apache 2.4.68, PHP 8.3.33, dan MySQL 8.4.3 berjalan; halaman profil dan foto tampil.
- phpMyAdmin 5.2.3 dibuka melalui Laragon di `http://localhost/phpmyadmin`. Database `db_pwd_2611500005` memiliki tabel `tbl_kontak_2611500005` dan satu data contoh; hasilnya cocok dengan berkas ekspor SQL.
- `DESCRIBE tbl_kontak_2611500005` menunjukkan sembilan kolom, termasuk `id` sebagai primary key auto increment. Tab Browse menampilkan satu record contoh dengan `id` otomatis bernilai 1.
- Database diekspor dari phpMyAdmin dengan metode Quick dan format SQL. Berkas hasil unduhannya disalin sebagai `db_pwd_2611500005.sql`.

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

`db_pwd_2611500005.sql` adalah hasil Export Quick/SQL dari phpMyAdmin. Isinya mencakup `CREATE TABLE`, primary key, pengaturan `AUTO_INCREMENT`, dan satu `INSERT` contoh dari modul (Andi). Record tersebut adalah data kontak contoh, bukan data profil Enrico. Untuk impor ulang, buat/pilih database `db_pwd_2611500005` terlebih dahulu, lalu gunakan menu Import pada database itu.

## Menjalankan dan mengimpor

Untuk menjalankan P10 dengan Laragon, pastikan Apache dan MySQL aktif, lalu buka `http://localhost/PWD/2627o/ti1a/2611500005%20-%20PWD-%20TI1A%20-%202627O/pertemuan-10/`. phpMyAdmin tersedia di `http://localhost/phpmyadmin`. Alternatif pemeriksaan tanpa Laragon adalah menjalankan `php -S 127.0.0.1:8010 -t pertemuan-10` pada root repository, lalu membuka `http://127.0.0.1:8010/` dan menghentikan server dengan Ctrl+C.

Untuk mengulang pemeriksaan database, jalankan MySQL dan phpMyAdmin melalui Laragon, buat/pilih `db_pwd_2611500005`, lalu impor berkas SQL. Periksa tabel dengan `DESCRIBE tbl_kontak_2611500005;` dan record melalui tab Browse. Untuk ekspor ulang, pilih database `db_pwd_2611500005`, gunakan Export method Quick dan format SQL, lalu simpan hasilnya di folder ini.

## Status

- [x] Menyalin baseline P9 ke P10 dan menyesuaikan identitas profil.
- [x] Mengidentifikasi delapan data formulir Kontak.
- [x] Merancang sembilan kolom dan menyiapkan berkas SQL berisi skema serta satu record contoh.
- [x] Membuat database dan tabel MySQL, lalu memeriksa sembilan kolom melalui `DESCRIBE` dan Structure.
- [x] Memasukkan satu data awal, lalu memeriksa nilai dan `id` melalui SELECT dan Browse.
- [x] Mengekspor database dari phpMyAdmin dengan Quick/SQL dan memeriksa isi berkas `CREATE TABLE` serta `INSERT`.

