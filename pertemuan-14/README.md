# Pemrograman Web Dasar - Pertemuan 14

## Identitas

- Nama: Enrico Sandra
- NIM: 2611500005
- Kelompok: TI1A
- Tahun ajaran: 2026/2027 Gasal
- Topik: CRUD - UPDATE II: Validasi dan Penyimpanan Perubahan Data
- Baseline: salinan akhir `pertemuan-13/`

## Ruang lingkup

P14 melanjutkan aplikasi P13 dengan memproses formulir edit menggunakan POST, memvalidasi primary key dan data masukan di sisi peladen, menormalisasi data, lalu memperbarui satu record kontak menggunakan MySQLi Prepared Statement. Alur akhir menggunakan Post-Redirect-Get (PRG) dan flash message berbasis session. Jika validasi atau UPDATE gagal, aplikasi mempertahankan masukan agar dapat diperbaiki. Hasil perubahan diperiksa melalui READ.

Fitur CREATE dan READ yang sudah ada tetap dipertahankan. P14 tidak mencakup DELETE atau pengelolaan lebih dari satu tabel.

## Baseline dan batas perubahan

Pekerjaan dilakukan pada salinan di `pertemuan-14/`. Direktori sumber `pertemuan-13/` tetap menjadi acuan dan tidak diubah. Nama database dan tabel menggunakan akhiran NIM: `db_pwd_2611500005` dan `tbl_kontak_2611500005`.

## Catatan tahapan

### A. Pendahuluan

- Ruang lingkup, capaian, dan batas P14 telah ditinjau.
- Perubahan kode: belum dilakukan pada tahap ini.
- Status: selesai.

### B.1. Pemeriksaan artefak P13

- Direktori sumber: `pertemuan-13/`; berkas sumber tidak diubah.
- Apache dan MySQL Laragon berjalan; aplikasi merespons melalui localhost.
- GET halaman P13 tanpa ID: HTTP 200; formulir tambah dan data READ tampil.
- GET `?id=1`: HTTP 200; formulir edit menampilkan record ID 1 (Andi).
- GET `?id=999999` dan `?id=abc`: HTTP 200 dengan pesan kondisi tidak valid/tidak ditemukan; formulir edit tidak ditampilkan.
- Pemeriksaan dilakukan hanya melalui GET; tidak membuat record atau mengirim perubahan dari P13.
- Status pemeriksaan: berhasil.

