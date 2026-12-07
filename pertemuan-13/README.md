# Pemrograman Web Dasar - Pertemuan 13

## Identitas

- Nama: Enrico Sandra
- NIM: 2611500005
- Kelompok: TI1A
- Tahun ajaran: 2026/2027 Gasal

## Tujuan P13

P13 melanjutkan aplikasi P12 untuk memilih satu record kontak berdasarkan primary key dan menampilkan nilainya sebagai data awal formulir edit. Pengiriman dan penyimpanan perubahan menggunakan UPDATE serta penghapusan menggunakan DELETE tetap menjadi materi P14 atau pertemuan berikutnya.

## Baseline dan struktur

Direktori ini merupakan salinan P12. Artefak P12 asli tetap berada di `pertemuan-12/` dan tidak diubah. Berkas yang disalin mencakup `index.php`, `fungsi.php`, `koneksi.php`, `script.js`, `style.css`, `README.md`, ekspor SQL, dan direktori gambar.

Aplikasi memakai database `db_pwd_2611500005` dan tabel `tbl_kontak_2611500005`; akhiran `_nim` pada modul merupakan placeholder. Kesiapan koneksi MySQL dan tabel telah diperiksa. Pemeriksaan tampilan dan fitur READ di peramban akan dicatat setelah pengujian P13.

## Tahapan implementasi

Hasil implementasi dan pengujian aktual setiap tahap dicatat di sini sesuai urutan praktik modul P13.

## Pemeriksaan baseline dan lingkungan

Pemeriksaan awal dilakukan pada 6 Desember 2026. Apache dan MySQL Laragon aktif; lingkungan lokal melaporkan PHP 8.3.33 dan MySQL 8.4.3. Aplikasi P12 berhasil dibuka di Chrome melalui localhost. Profil, navigasi, formulir kontak, dan fitur READ tampil, dengan record ID 3, 2, dan 1 terbaca dari database.

Koneksi ke `db_pwd_2611500005` berhasil dan tabel `tbl_kontak_2611500005` tersedia dengan tiga record. Ekspor `db_pwd_2611500005.sql` mencakup struktur tabel dan tiga record yang sedang menjadi baseline P13. Uji CREATE P12 sebelumnya tercatat di README P12; pemeriksaan ini tidak menambah atau mengubah data database.

Struktur P13 berisi berkas aplikasi P12 beserta `img/foto-profil.jpg`. Direktori `pertemuan-12/` tetap menjadi baseline sumber dan tidak dimodifikasi.

## D. Tautan Edit pada data READ

Setiap record kontak sekarang memiliki tautan `Edit` yang mengirim nilai primary key melalui parameter `id` dan mengarah kembali ke bagian `#contact`. Pemeriksaan halaman P13 di localhost menghasilkan tiga tautan dengan ID 3, 2, dan 1 sesuai urutan data; `php -l` juga melaporkan tidak ada kesalahan sintaks. Pada tahap ini tautan hanya membentuk URL; penerimaan parameter ditambahkan pada tahap E.

## E. Penerimaan dan validasi primary key

Parameter `id` diterima sebagai teks, dibersihkan dengan `trim()`, lalu diperiksa memakai `FILTER_VALIDATE_INT` dengan batas minimum 1. Masukan non-string, kosong, nol, negatif, atau bukan bilangan bulat menampilkan pesan ID tidak valid.

Pemeriksaan GET localhost: `id=3` menampilkan pesan valid; `id=abc`, `id[]=3`, `id=-1`, dan `id=0` menampilkan pesan tidak valid. `php -l pertemuan-13/index.php` melaporkan tidak ada kesalahan sintaks. Pengujian ini tidak mengubah data database.

## F. Pengambilan satu record

ID valid dipakai pada kueri `SELECT` dengan placeholder `?`, `mysqli_stmt_bind_param()` bertipe `i`, `mysqli_stmt_execute()`, dan `mysqli_stmt_get_result()`. Aplikasi membedakan record ditemukan, record tidak ditemukan, dan kegagalan penyiapan atau eksekusi statement.

Pemeriksaan localhost: ID 3 dan 1 menghasilkan “Data berhasil ditemukan”; ID 999999 menghasilkan pesan tidak ditemukan; ID `abc` tetap ditolak di tahap validasi. `php -l` melaporkan tidak ada kesalahan sintaks. Kegagalan statement tidak dipaksakan karena akan mengharuskan mengubah kondisi database.

## G.1. Sumber nilai formulir

Variabel `$nilaiForm` memilih `$dataEdit` hanya ketika mode edit mempunyai record yang ditemukan. Mode tambah tetap memakai `$oldInput` dari session. Pemeriksaan sintaks dan GET ID 3 berhasil; form tambah tetap menampilkan nilai kosong sebagaimana baseline. Pengikatan `$nilaiForm` ke elemen formulir dilakukan pada tahap G.3 dan G.4.

## G.2. Prefill checkbox minat

Nilai `minat` dari database yang berbentuk teks dipisah berdasarkan koma, dipangkas spasinya, lalu dibatasi ke pilihan `HTML` dan `CSS`. Larik `$minatForm` juga menerima larik `oldInput` pada mode tambah. Pemeriksaan GET tanpa ID menghasilkan checkbox kosong; GET `id=3` menandai HTML dan CSS. PHP tidak melaporkan kesalahan sintaks.

## G.3. Prefill input dan textarea

Input nama, email, semester, tanggal, dan textarea pesan memakai `$nilaiForm`; nilai yang ditampilkan tetap di-escape melalui `bersihkan()`. GET `id=3` menampilkan nama “Uji P12 Final”, email, semester 5, tanggal 2026-12-05, dan pesan record tersebut. Mode tambah tetap kosong. Pemeriksaan sintaks PHP berhasil.

## G.4. Radio dan select dari record

Pilihan radio jenis pesan dan select program studi kini juga membaca `$nilaiForm`; checkbox tetap membaca `$minatForm`. Pemeriksaan GET `id=1` memilih Pertanyaan dan TI, sedangkan `id=3` memilih Saran dan TI.

## G.5. Mode edit hanya untuk menampilkan data

Pada mode edit, tombol Kirim/Batal dan penanda form CREATE tidak ditampilkan. JavaScript validasi CREATE tidak dijalankan pada form edit, action mempertahankan ID, dan server menolak POST mode edit dengan HTTP 405. POST percobaan `id=3` tertolak dan tiga record tetap terlihat pada hasil READ. PHP tidak melaporkan kesalahan sintaks.
