# Pemrograman Web Dasar - Pertemuan 13

## Identitas

- Nama: Enrico Sandra
- NIM: 2611500005
- Kelompok: TI1A
- Tahun ajaran: 2026/2027 Gasal

## Tujuan dan batasan

P13 melanjutkan aplikasi P12 untuk memilih satu record kontak berdasarkan primary key dan menampilkan nilainya sebagai data awal formulir edit. Formulir edit hanya untuk penyajian data. Validasi perubahan, penyimpanan dengan UPDATE, dan penghapusan dengan DELETE berada di luar ruang lingkup P13.

## Baseline dan lingkungan

Direktori `pertemuan-13/` merupakan salinan P12; sumber `pertemuan-12/` tetap tersedia dan tidak diubah. Aplikasi memakai database `db_pwd_2611500005` dan tabel `tbl_kontak_2611500005`; akhiran `_nim` dalam modul adalah placeholder. Apache dan MySQL Laragon aktif saat pemeriksaan. Lingkungan melaporkan PHP 8.3.33 dan MySQL 8.4.3.

Database berisi tiga record baseline, ID 1, 2, dan 3. Berkas `db_pwd_2611500005.sql` memuat struktur tabel dan ketiga record tersebut. P13 diuji tanpa membuat atau mengubah record, sehingga ekspor tetap sesuai dengan keadaan database setelah pengujian.

## Implementasi

- **D - Tautan Edit:** setiap kartu record menyediakan tautan dengan primary key di parameter `id` dan tujuan `#contact`.
- **E - Validasi GET:** parameter dibaca sebagai teks dan divalidasi dengan `FILTER_VALIDATE_INT` serta batas minimum 1. ID yang tidak valid mendapat pesan kesalahan.
- **F - Pengambilan record:** satu record diambil melalui `SELECT` ber-placeholder dan MySQLi Prepared Statement. Aplikasi membedakan record ditemukan, tidak ditemukan, dan kegagalan statement.
- **G - Prefill formulir:** mode edit menggunakan `$dataEdit`; mode tambah menggunakan `$oldInput`. Minat disiapkan sebagai larik HTML/CSS. Nilai teks, tanggal, textarea, radio, checkbox, dan select ditampilkan dengan escaping sesuai konteks.
- **G.5 dan H - Mode baca-saja:** formulir edit tidak menyediakan tombol Kirim/Batal, kontrolnya baca-saja, JavaScript validasi CREATE hanya aktif pada form tambah, dan POST pada mode edit ditolak dengan HTTP 405. Form edit tidak ditampilkan untuk ID tidak valid atau record yang tidak ditemukan.
- **I - Tampilan:** form tambah dan edit memiliki judul berbeda. Data READ ditampilkan sebagai kartu responsif dengan tautan Edit yang kembali ke bagian kontak.

## Pemeriksaan dan hasil

Pemeriksaan dilakukan pada 6 Desember 2026.

- `php -l pertemuan-13/index.php` tidak menemukan kesalahan sintaks.
- GET tanpa ID menampilkan form tambah dengan validasi CREATE dan tiga kartu data READ.
- GET `id=1` dan `id=3` memprefill nilai record yang sesuai; radio, checkbox, dan program studi ikut terpilih.
- `id=abc`, `id[]=3`, `id=-1`, dan `id=0` ditolak. ID `999999` menampilkan pesan record tidak ditemukan. Form edit tidak ditampilkan untuk kondisi tersebut.
- POST percobaan ke `?id=3` mendapat HTTP 405. Database tetap berisi tiga record.
- Halaman diperiksa di Chrome pada desktop. Pada viewport 390 x 844, form dan kartu tersusun satu kolom tanpa overflow horizontal; Playwright melaporkan nol pesan console setelah pemeriksaan.
- Fitur CREATE baseline P12 dan hasil pengujiannya tercatat pada README P12. Uji CREATE P13 tidak mengirim record baru agar data baseline tetap utuh.

## Menjalankan aplikasi

Jalankan Apache dan MySQL melalui Laragon, lalu buka:

http://localhost/PWD/2627o/ti1a/2611500005%20-%20PWD-%20TI1A%20-%202627O/pertemuan-13/