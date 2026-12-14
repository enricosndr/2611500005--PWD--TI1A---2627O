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

### B.2. Salinan proyek dan lingkungan P14

- Lokasi proyek: `C:/laragon/www/www/PWD/2627o/ti1a/2611500005 - PWD- TI1A - 2627O/pertemuan-14/`.
- Berkas aplikasi, berkas CSS/JavaScript, dan `img/foto-profil.jpg` disalin dari P13; README dan ekspor P13 tidak disalin.
- Apache dan MySQL aktif. GET aplikasi P14 pada localhost merespons HTTP 200, menampilkan formulir tambah, dan membaca data kontak.
- `db_pwd_2611500005.sql` dibuat dari database aktual yang berisi 4 record; ekspor akan diperbarui kembali setelah uji UPDATE akhir.
- `php -l pertemuan-14/index.php`: tidak ada kesalahan sintaks pada salinan baseline.
- Status pemeriksaan: berhasil.

### B.3. Pemeriksaan basis data dan tabel kontak

- Basis data: `db_pwd_2611500005`; tabel: `tbl_kontak_2611500005`.
- Atribut `id` bertipe `INT`, merupakan primary key, dan menggunakan `AUTO_INCREMENT`.
- Delapan kolom kontak (`nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, `pesan`) tersedia dengan tipe yang sesuai ekspor P13.
- Database berisi 4 record dengan ID 1, 2, 3, dan 4. ID 3 (`Uji P12 Final`) dipilih sebagai record uji P14 agar data profil ID 1 dan record pengguna ID 4 tidak disentuh.
- Status pemeriksaan: berhasil.

### C. Alur validasi dan penyimpanan UPDATE

Alur yang diterapkan: formulir edit mengirim POST dengan aksi dan ID; peladen memeriksa metode, aksi, serta primary key; data delapan atribut dinormalisasi dan divalidasi; record diperiksa dengan SELECT berparameter; UPDATE satu tabel dijalankan dengan MySQLi Prepared Statement; hasil disimpan sebagai flash message; redirect mempertahankan ID dan masukan jika gagal; READ memastikan perubahan hanya mengenai record yang dipilih. Alur ini telah ditinjau sebagai dasar implementasi.

### D.1. Pemeriksaan struktur formulir edit

- Berkas: `index.php`; elemen: `#contactForm`; metode: POST.
- GET tanpa ID menampilkan formulir tambah dengan tombol Kirim/Batal.
- GET `?id=3` menampilkan nilai record `Uji P12 Final`; kontrol edit pada baseline P13 masih `readonly`/`disabled` dan belum memiliki tombol Simpan Perubahan.
- Baseline ini tidak memakai `onsubmit="return false;"`; pengiriman edit dibatasi oleh guard HTTP 405 di PHP. Tahap berikutnya menghapus guard tersebut dan mengaktifkan pengiriman POST untuk P14.
- Pemeriksaan: selesai.

### D.2. Mengaktifkan pengiriman formulir edit

- Elemen `#contactForm` kini menggunakan `method="post"`, `action="index.php"`, kelas `form-edit`/`form-tambah`, dan atribut validasi JavaScript hanya untuk mode tambah.
- Guard HTTP 405 P13 dihapus. Kontrol edit yang sebelumnya `readonly` atau `disabled` kini dapat dikirim melalui POST.
- GET `?id=3` masih memprefill record dan menampilkan form edit yang dapat diubah; tidak ada kontrol `readonly`/`disabled`.
- `php -l pertemuan-14/index.php`: lulus. Aksi dan ID tersembunyi serta pemrosesan UPDATE ditambahkan pada tahap berikutnya.
- Status: selesai.

### D.3. Aksi formulir dan primary key

- Formulir tambah mengirim `form_type=kontak` dan `aksi=tambah`; primary key tidak dikirim.
- Formulir edit untuk ID 3 mengirim `form_type=kontak`, `aksi=update`, dan `id=3` sebagai input tersembunyi.
- Semua nilai hidden diperiksa dari HTML respons localhost; `id` di-escape melalui `bersihkan()`.
- `php -l pertemuan-14/index.php`: lulus.
- Status: selesai.

### D.4. Pemisahan tombol formulir tambah dan edit

- Mode tambah menampilkan tombol Kirim dan Batal.
- Mode edit untuk record ID 3 menampilkan Simpan Perubahan dan tautan Batal ke `index.php#contact`.
- Pada baseline tahap ini, ID yang tidak ditemukan belum menampilkan formulir; tombol Simpan Perubahan juga tidak tersedia. Penanganan tampilan record yang tidak ditemukan diperiksa lagi pada J.2.
- Pemeriksaan dilakukan pada isi `#contactForm`; `php -l pertemuan-14/index.php` lulus.
- Status: selesai.

### E.1. Pemeriksaan metode permintaan

- `index.php` menjalankan blok pemrosesan formulir hanya saat `$_SERVER['REQUEST_METHOD'] === 'POST'`.
- Formulir tambah dan edit menggunakan POST; pemuatan halaman GET tetap hanya membaca dan menampilkan data.
- Pemeriksaan dilakukan pada struktur kode; pemrosesan POST kontak belum diselesaikan pada checkpoint ini.
- Status: selesai.

### E.2. Pemeriksaan aksi formulir

- Nilai aksi dibaca dari `$_POST['aksi']`; hanya `tambah` dan `update` yang diterima.
- Aksi lain menyimpan pesan kesalahan, mengaktifkan `blokir_form`, lalu mengarahkan ke `index.php#contact` dan menghentikan pemrosesan.
- Uji POST dengan aksi `hapus` menerima HTTP 302 ke `index.php#contact`; jumlah record tetap 4.
- `php -l pertemuan-14/index.php`: lulus. Status: selesai.

### E.3. Validasi primary key UPDATE

- Primary key hanya diperiksa pada aksi `update`; input harus berupa string yang setelah `trim()` lolos `FILTER_VALIDATE_INT` dengan minimum 1.
- ID tidak valid menyimpan pesan kesalahan, mengosongkan `old_input`, mengaktifkan `blokir_form`, redirect, lalu menjalankan `exit`.
- Uji POST dengan `id=abc` diarahkan ke `index.php#contact`; database tidak berubah.
- Status pemeriksaan struktur dan perilaku: selesai.

### E.4. Urutan penanganan permintaan tidak valid

- Di dalam POST kontak, pemeriksaan metode membungkus proses; aksi divalidasi lebih dahulu, lalu ID divalidasi khusus untuk UPDATE, baru data formulir dibaca.
- Jalur aksi dan ID tidak valid menyimpan flash error, redirect, dan `exit` sebelum proses data atau penyimpanan.
- `php -l pertemuan-14/index.php` lulus; uji aksi tidak valid dan ID tidak valid sama-sama tidak mengubah database.
- Status pemeriksaan: selesai.

### F.1. Pengambilan data masukan formulir

- Tujuh masukan teks (`nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `prodi`, `pesan`) diterima hanya jika berupa string, lalu di-`trim()`.
- `minat` diperiksa sebagai array; hanya pilihan `HTML` dan `CSS` yang diterima, nilai lainnya ditolak.
- Kode tetap menggunakan satu blok POST kontak untuk CREATE dan UPDATE.
- `php -l pertemuan-14/index.php`: lulus. Status pemeriksaan: selesai.

### F.2. Normalisasi data masukan

- Teks dibersihkan dengan `trim()`.
- Pilihan minat dibatasi menggunakan `in_array()` pada `HTML`/`CSS`; `array_unique()` menghapus duplikasi dan `array_values()` menyusun ulang indeks.
- Pemeriksaan kode: selesai; uji masukan formulir dijadwalkan setelah seluruh alur POST siap.

### F.3. Validasi sisi peladen

- Nama 3-50 karakter; email valid dan maksimal 255 karakter; semester bilangan bulat 1-14.
- Tanggal memakai format `YYYY-MM-DD` dan validasi kalender; jenis pesan `pertanyaan`/`saran`.
- Minat harus memuat setidaknya satu pilihan valid; program studi menerima `SI`, `BD`, atau `TI` agar pilihan P13 `BD` tetap berfungsi; pesan wajib diisi dan maksimal 300 karakter.
- Validasi yang sama melindungi proses CREATE dan UPDATE; pemeriksaan kode: selesai.

### F.4. Penyusunan nilai masukan

Larik `$oldInput` memuat delapan nilai formulir yang telah dinormalisasi: nama, email, semester, tanggal, jenis pesan, minat, prodi, dan pesan. `semester` memakai teks masukan agar pilihan terakhir dapat dipulihkan; pilihan minat memakai `$minatValid`. Pemeriksaan kode: lengkap.

### F.5. Penanganan kesalahan validasi

- Jika `$errors` berisi kesalahan, aplikasi menyimpan pesan ke `form_errors`, seluruh nilai ke `old_input`, dan menghapus status validasi lama.
- Pemrosesan penyimpanan hanya berlangsung saat tidak ada kesalahan. Cabang UPDATE disiapkan; INSERT CREATE tetap berada pada cabang terpisah.
- Uji POST dengan data invalid mengembalikan HTTP 302; GET berikutnya menampilkan pesan validasi dan memulihkan nilai nama. Jumlah record tetap 4.
- Status: struktur percabangan dan uji validasi gagal selesai; cabang UPDATE akan diisi pada bagian G.

### G.1. Pemeriksaan keberadaan record

- Sebelum UPDATE, `$sqlCek` menjalankan `SELECT id FROM tbl_kontak_2611500005 WHERE id = ?`.
- `$idUpdate` diikat sebagai integer; hasil diperiksa sebagai satu record, hasil query dibebaskan, dan statement ditutup.
- Pemeriksaan kode dan `php -l pertemuan-14/index.php`: lulus. Penanganan hasil tidak ditemukan ditambahkan pada G.2.

### G.2. Penyusunan kueri UPDATE

- Jika ID tidak menunjuk satu record, aplikasi menyimpan pesan kesalahan dan seluruh `$oldInput`.
- Jika record ditemukan, `$minat` dibentuk dengan `implode(', ', $minatValid)` sebelum kueri digunakan.
- `$sqlUpdate` hanya memperbarui delapan kolom kontak pada tabel NIM ini dan memakai `WHERE id = ?`.
- Uji POST valid untuk ID 999999 menghasilkan HTTP 302, pesan record tidak tersedia dan nilai masukan tampil setelah redirect; jumlah record tetap 4.
- Kueri telah diperiksa; persiapan statement ditambahkan pada G.3.

### G.3. Persiapan kueri UPDATE

Statement `$stmtUpdate` disiapkan dengan `mysqli_prepare($koneksi, $sqlUpdate)` setelah kueri UPDATE disusun. Pemeriksaan sintaks PHP lulus; parameter diikat pada G.4.

### G.4. Pengikatan parameter UPDATE

Sembilan placeholder diikat berurutan dengan tipe `ssisssssi`: delapan kolom data, lalu `$idUpdate`. Urutan nama variabel sesuai dengan `SET` dan `WHERE id = ?`. Pemeriksaan sintaks dan jumlah placeholder: lulus.

### G.5. Eksekusi kueri UPDATE

Kueri dijalankan hanya setelah binding berhasil. Keberhasilan menyimpan pesan status dan menghapus error/old input; kegagalan menyimpan error dan nilai masukan; statement ditutup setelah dipakai. Uji simpan ditunda sampai PRG dan pemulihan formulir selesai.

### G.6. Penanganan hasil dan kegagalan UPDATE

- Record tidak ditemukan atau tidak dapat diperiksa: pesan error dan `$oldInput` disimpan, status lama dihapus.
- Gagal menyiapkan UPDATE: pesan khusus dan `$oldInput` disimpan; kegagalan binding/eksekusi juga menyimpan error dan nilai masukan.
- Keberhasilan menyimpan flash status dan menghapus nilai lama; statement ditutup. INSERT CREATE tetap dipertahankan pada cabang `else`.
- `php -l pertemuan-14/index.php`: lulus. Uji integrasi dilakukan setelah PRG dan pemulihan formulir selesai.

### H.1. Pola Post-Redirect-Get

POST kontak berakhir dengan `header('Location: ...')` lalu `exit`; setelah redirect, peramban memuat halaman dengan GET sehingga refresh tidak mengirim ulang POST. CREATE dan form aktivitas P13 tetap memakai PRG. Pemeriksaan struktur: selesai.

### H.2. Tujuan redirect berdasarkan hasil UPDATE

`$updateGagal` memeriksa aksi UPDATE dan adanya daftar error. Kegagalan kembali ke `index.php?id={id}#contact`; sukses dan CREATE kembali ke `index.php#contact`. Uji ID 3 dengan semester tidak valid diarahkan kembali ke `index.php?id=3#contact`; database tidak berubah.

### H.3. Pemertahanan konteks edit

Semua error UPDATE setelah ID lolos validasi (validasi input, record hilang, gagal prepare, atau gagal execute) mempertahankan ID yang sama pada redirect. Redirect sukses tidak menyertakan ID. Pemeriksaan kode dan uji redirect gagal ID 3: sesuai.

### H.4. Penampilan flash message

Sebelum formulir Kontak, `form_errors` ditampilkan lebih dahulu; jika tidak ada error, `status_validasi` ditampilkan sebagai keberhasilan. Keduanya di-escape dengan `bersihkan()`. Uji validasi gagal menampilkan pesan error setelah redirect; posisi pesan sesuai.

### H.5. Pengelolaan session PRG

- Pesan error, status sukses, dan `old_input` diambil sebelum `unset()`; `$hasOldInput` dicatat sebelum nilai dihapus.
- `blokir_form` diambil sebagai boolean sebelum session dihapus; variabel tetap tersedia setelah penghapusan.
- Uji aksi invalid: flash error tampil pada GET pertama setelah redirect dan tidak berulang pada GET kedua; `php -l pertemuan-14/index.php` lulus.

### I.1. Penyimpanan nilai masukan saat gagal

`old_input` disimpan saat validasi gagal, record tidak ditemukan/tidak dapat diperiksa, statement UPDATE gagal disiapkan, atau eksekusi gagal. Uji validasi dan ID tidak ditemukan menampilkan kembali nama yang dikirim setelah redirect; pemeriksaan kode: selesai.

### I.2. Pengambilan nilai masukan dari session

`$oldInput` dan `$hasOldInput` dibaca sebelum `unset($_SESSION['old_input'])`; seluruh nilai sementara dihapus setelah dibaca. Pemeriksaan urutan kode: sesuai.

### I.3. Penentuan sumber nilai formulir

`$nilaiForm` memakai data database jika record ditemukan dan tidak ada old input; jika ada masukan sebelumnya, nilai session diprioritaskan. Pemilihan checkbox minat menggunakan nilai yang sama melalui `$minatForm`. Uji pemulihan semua elemen dilakukan pada I.4.

### I.4. Pemulihan semua elemen formulir

Uji edit ID 3 dengan semester `0` menghasilkan redirect kembali ke ID 3. GET berikutnya memulihkan nama, email, semester, tanggal, radio jenis pesan, checkbox minat, program studi, dan pesan sesuai POST terakhir. Semua 8 pemeriksaan lulus; validasi gagal sehingga record tidak berubah.

### I.5. Primary key tidak valid dan record tidak ditemukan

- POST UPDATE dengan ID tidak valid menyimpan error, `old_input=[]`, dan `blokir_form=true`, lalu redirect dan berhenti.
- GET `?id=abc` menampilkan pesan ID tidak valid; GET `?id=999999` menampilkan pesan data tidak ditemukan. Keduanya tidak menyediakan tombol Simpan Perubahan.
- Form record yang tidak ditemukan ditampilkan tanpa aksi/tombol UPDATE; ID tidak valid diblokir.

### J.1. Pemisahan aksi tambah dan edit

- Mode tambah mengirim `aksi=tambah` tanpa `id`.
- Edit ID 3 mengirim `aksi=update` dan `id=3`.
- Record ID 999999 tidak mengirim aksi atau primary key UPDATE. Pemeriksaan hidden input: sesuai.

### J.2. Form edit hanya dapat diproses untuk record ditemukan

- Edit ID 3 menampilkan data, Simpan Perubahan, dan tautan Batal ke `index.php#contact`.
- ID 999999 menampilkan pesan dan form tanpa hidden `aksi`/`id` maupun tombol submit.
- Mode tambah tetap menampilkan Kirim/Batal; ID `abc` tidak menampilkan form.
- GET keempat kondisi merespons HTTP 200; sintaks PHP lulus.

### J.3. Kondisi penampilan formulir

- Form kontak dibungkus dengan `if (!$blokirForm)`.
- Uji sementara `$blokirForm = true` menyembunyikan form pada GET; baris uji dihapus, dan form kembali tampil pada kondisi normal.
- Aksi invalid menyembunyikan form pada satu GET setelah redirect; GET berikutnya kembali menampilkan form setelah session dibersihkan.
- `php -l pertemuan-14/index.php`: lulus. Baris uji sementara tidak ada pada kode akhir.

### J.4. Verifikasi hasil UPDATE melalui READ

- Record uji: ID 3; sebelum: `Uji P12 Final`; sesudah: `Uji P14 UPDATE`.
- POST valid merespons HTTP 302 ke `index.php#contact`; GET berikutnya merespons HTTP 200, menampilkan flash keberhasilan, dan READ menampilkan nilai baru.
- Database tetap memiliki 4 record; record ID 1, 2, dan 4 tidak berubah.
- Hasil pengujian: berhasil. Atribut yang diverifikasi: nama, email, semester, tanggal, jenis pesan, minat, prodi, dan pesan.

## K. Hasil akhir P14

- Form edit memproses POST dengan validasi aksi, primary key, dan delapan nilai masukan.
- UPDATE satu tabel memakai MySQLi Prepared Statement; CREATE/READ tetap tersedia.
- PRG, flash message, pemulihan nilai, penanganan ID tidak valid/record hilang, dan pemblokiran form sudah diperiksa.
- README mencatat implementasi dan hasil pemeriksaan aktual tiap tahap.
- `db_pwd_2611500005.sql` diekspor dari basis data `db_pwd_2611500005` setelah uji UPDATE dan memuat struktur tabel serta data terbaru.
- Seluruh perubahan P14 direkam dalam 38 commit dan dipush ke `main`.
- Repo untuk pengumpulan: https://github.com/enricosndr/2611500005--PWD--TI1A---2627O
- Batas P14: DELETE dan pengelolaan lebih dari satu tabel tidak diterapkan.

