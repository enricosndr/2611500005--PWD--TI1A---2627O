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

NIM, nama mahasiswa, dan data profil lain bukan bagian dari data formulir Kontak.

## Status

- [x] Menyalin baseline P9 ke P10 dan menyesuaikan identitas profil.
- [x] Mengidentifikasi delapan data formulir Kontak.
- [ ] Membuat dan memeriksa basis data serta tabel melalui MySQL/phpMyAdmin.
- [ ] Memasukkan dan memeriksa data awal melalui MySQL/phpMyAdmin.
- [ ] Mengekspor dan memeriksa berkas SQL dari phpMyAdmin.

