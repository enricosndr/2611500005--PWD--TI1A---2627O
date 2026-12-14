# Pemrograman Web Dasar - Pertemuan 14

## Identitas

- Nama: Enrico Sandra
- NIM: 2611500005
- Kelompok: TI1A
- Tahun ajaran: 2026/2027 Gasal

## Tujuan dan batasan

P14 melanjutkan aplikasi P13 dengan memproses perubahan data kontak melalui formulir edit. Data diperiksa dan dinormalisasi di sisi peladen sebelum disimpan menggunakan operasi UPDATE dan MySQLi Prepared Statement. Setelah pemrosesan, aplikasi menggunakan pola Post-Redirect-Get (PRG) dan flash message. Jika validasi atau UPDATE gagal, nilai masukan dipertahankan agar dapat diperbaiki.

CREATE dan READ dari P13 tetap tersedia. P14 membahas satu tabel dan tidak mencakup operasi DELETE.

## Baseline dan lingkungan

Direktori `pertemuan-14/` merupakan salinan akhir P13; sumber `pertemuan-13/` tetap tersedia dan tidak diubah. Aplikasi menggunakan database `db_pwd_2611500005` dan tabel `tbl_kontak_2611500005`. Apache dan MySQL dijalankan melalui Laragon.

Basis data berisi empat record dengan ID 1 sampai 4. ID 3 (`Uji P12 Final`) digunakan sebagai record uji agar data profil ID 1 dan record pengguna ID 4 tidak disentuh. Berkas `db_pwd_2611500005.sql` diperbarui setelah pengujian akhir dan berisi keadaan basis data terbaru.

## Implementasi

- **D - Formulir edit:** formulir tambah dan edit dibedakan melalui aksi `tambah`/`update`. Form edit mengirim primary key tersembunyi; tombol dan nilai awalnya mengikuti record yang ditemukan.
- **E - Pemeriksaan permintaan:** pemrosesan formulir hanya berjalan untuk POST. Aksi dibatasi pada `tambah` dan `update`; primary key UPDATE divalidasi sebagai integer dengan nilai minimum 1.
- **F - Normalisasi dan validasi:** teks di-trim, pilihan minat dibatasi pada HTML/CSS, lalu seluruh nilai divalidasi di sisi peladen. Pemeriksaan mencakup nama, email, semester, tanggal, jenis pesan, minat, program studi, dan pesan.
- **G - Penyimpanan UPDATE:** aplikasi memastikan record tersedia, lalu memperbarui delapan kolom pada `tbl_kontak_2611500005` melalui MySQLi Prepared Statement. Sembilan parameter diikat dengan tipe `ssisssssi`; primary key digunakan pada klausa `WHERE`.
- **H dan I - PRG dan pemulihan masukan:** hasil proses disimpan sebagai flash message. Jika validasi atau UPDATE gagal, redirect mempertahankan konteks ID edit dan mengembalikan nilai formulir; pesan hanya ditampilkan sekali.
- **J - Pemisahan form dan verifikasi READ:** form edit hanya dapat dikirim saat record ditemukan. Form tambah tetap terpisah. Setelah UPDATE berhasil, perubahan dibaca kembali melalui daftar READ.

## Pemeriksaan dan hasil

- Pemeriksaan dilakukan pada 12 Desember 2026 menggunakan aplikasi lokal Laragon.
- `php -l pertemuan-14/index.php` tidak menemukan kesalahan sintaks dan `git diff --check` tidak menemukan masalah whitespace.
- GET tanpa ID menampilkan formulir tambah dan empat kartu READ. GET `id=3` menampilkan formulir edit dengan nilai record uji. ID tidak valid seperti `abc` ditolak; ID `999999` menampilkan pesan record tidak ditemukan dan tidak menyediakan tombol simpan.
- Uji POST dengan aksi selain `tambah`/`update`, primary key tidak valid, dan data formulir yang tidak valid tidak mengubah basis data. Nilai yang dikirim dipulihkan pada form edit jika proses gagal.
- Uji UPDATE berhasil mengubah record ID 3 dari `Uji P12 Final` menjadi `Uji P14 UPDATE`. POST mengarahkan kembali ke halaman kontak; GET berikutnya menampilkan flash keberhasilan dan nilai terbaru melalui READ. Delapan atribut yang dikirim diperiksa, jumlah record tetap empat, dan record ID 1, 2, serta 4 tidak berubah.
- Histori menunjukkan 38 commit P14 yang dipush ke `main` secara bertahap.

## Menjalankan aplikasi

Jalankan Apache dan MySQL melalui Laragon, lalu buka:

http://localhost/PWD/2627o/ti1a/2611500005%20-%20PWD-%20TI1A%20-%202627O/pertemuan-14/

Repositori: https://github.com/enricosndr/2611500005--PWD--TI1A---2627O
