# Pertemuan 12: CRUD - CREATE dengan MySQLi Prepared Statement

## Identitas

- Nama: Enrico Sandra
- NIM: 2611500005
- Kelompok: TI1A
- Tahun ajaran: 2026/2027 Gasal

## Baseline dan implementasi

P12 melanjutkan salinan artefak P11 di direktori ini. Berkas P11 asli tidak diubah. Nama basis data dan tabel mengikuti proyek: db_pwd_2611500005 dan tbl_kontak_2611500005. Akhiran _nim pada modul adalah placeholder umum.

Formulir Kontak diproses pada POST. Nilai teks dinormalisasi dengan trim(), lalu divalidasi di sisi server. Pilihan minat dibatasi pada HTML dan CSS, diperiksa sebagai larik, dan digabungkan untuk kolom minat.

Penyimpanan memakai delapan placeholder melalui mysqli_prepare(), mysqli_stmt_bind_param() dengan tipe ssisssss, dan mysqli_stmt_execute(). Setelah proses, aplikasi mengalihkan POST ke GET. Session menyimpan flash message dan old input; nilai yang ditampilkan kembali di-escape lewat bersihkan()/htmlspecialchars().

Validasi sisi klien tetap aktif untuk penggunaan normal melalui atribut data-validation="contact". Data READ ditampilkan dari tabel yang sama, dengan ID terbaru di urutan pertama. Pilihan program studi SI, BD, dan TI dari baseline tetap tersedia.

## Basis data

Tabel memiliki sembilan kolom: id, nama, email, semester, tanggal, jenis_pesan, minat, prodi, dan pesan. Kolom id adalah primary key AUTO_INCREMENT.

Ekspor db_pwd_2611500005.sql memuat struktur tabel, data contoh Andi dengan ID 1, dan data uji P12 dengan ID 2 dan ID 3. Nilai AUTO_INCREMENT berikutnya adalah 4. Server MySQL lokal yang terlihat melalui phpMyAdmin adalah MySQL 8.4.3.

## Pengujian dan hasil

Pemeriksaan dilakukan pada 5 Desember 2026. Halaman dan hasil READ diperiksa di Chrome melalui Laragon; POST valid juga diverifikasi terhadap localhost.

- Halaman P12 terbuka melalui localhost dan GET menampilkan profil, formulir Kontak, serta hasil READ dari database.
- Hasil READ memperlihatkan record uji P12 ID 2 beserta nilai kolomnya dan record contoh Andi ID 1.
- POST valid atas nama Uji P12 Final menghasilkan redirect HTTP 302 ke GET. GET menampilkan pesan sukses dan record ID 3; memuat ulang menampilkan record itu tanpa mengulang pesan sukses.
- Untuk menguji validasi PHP, atribut formulir sementara diubah dari data-validation="contact" menjadi "nonaktif", lalu dikembalikan ke "contact" setelah pengujian.
- POST tidak valid dengan nama &lt;script&gt;alert(1)&lt;/script&gt;, email tidak valid, semester 15, tanggal kosong, dan program studi kosong menampilkan empat pesan validasi untuk email, semester, tanggal, dan program studi.
- Setelah redirect ke GET, old input tetap terisi. Pilihan Pertanyaan dan HTML juga pulih. Nilai &lt;script&gt;alert(1)&lt;/script&gt; terlihat sebagai teks biasa dan tidak dieksekusi sebagai markup.
- Memuat ulang halaman GET menghilangkan pesan dan old input. Pengujian POST tidak valid tidak menambah record. POST tidak dikirim ulang saat GET dimuat ulang.
- Cabang kegagalan persiapan atau eksekusi statement diperiksa pada kode. Kegagalan tidak dipaksakan dengan mengubah struktur tabel.

## Menjalankan aplikasi

Jalankan Apache dan MySQL melalui Laragon, lalu buka:

http://localhost/PWD/2627o/ti1a/2611500005%20-%20PWD-%20TI1A%20-%202627O/pertemuan-12/

phpMyAdmin lokal tersedia di http://localhost/phpmyadmin.
