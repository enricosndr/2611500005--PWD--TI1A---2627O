<?php
session_start();
require_once("fungsi.php");
require_once("koneksi.php");

// P11: Mengambil data kontak dari basis data menggunakan operasi READ.
$sql = "SELECT * FROM tbl_kontak_2611500005 ORDER BY id DESC";
$hasil = mysqli_query($koneksi, $sql);

// P11: Memeriksa keberhasilan kueri SELECT.
if (!$hasil) {
    die("Kueri SELECT gagal dijalankan.");
}

// P11: Mengambil hasil kueri sebagai larik asosiatif.
$dataKontak = [];
while ($baris = mysqli_fetch_assoc($hasil)) {
    $dataKontak[] = $baris;
}

// P13: Menerima dan memvalidasi primary key melalui parameter GET.
$modeEdit = array_key_exists('id', $_GET);
$idEdit = null;
$pesanEdit = '';
$tipePesanEdit = 'error';

if ($modeEdit) {
    $idInput = is_string($_GET['id']) ? trim($_GET['id']) : '';
    $idValid = filter_var(
        $idInput,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($idValid === false) {
        $pesanEdit = 'ID tidak valid. Gunakan bilangan bulat positif.';
    } else {
        $idEdit = $idValid;
        $pesanEdit = 'ID valid; record siap diambil.';
        $tipePesanEdit = 'success';
    }
}

// P13: Mengambil satu record berdasarkan primary key dengan prepared statement.
$dataEdit = null;
if ($modeEdit && $idEdit !== null) {
    $sqlEdit = 'SELECT id, nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan
        FROM tbl_kontak_2611500005 WHERE id = ?';
    $stmtEdit = mysqli_prepare($koneksi, $sqlEdit);

    if (!$stmtEdit) {
        $pesanEdit = 'Kueri pengambilan data gagal disiapkan.';
        $tipePesanEdit = 'error';
    } elseif (!mysqli_stmt_bind_param($stmtEdit, 'i', $idEdit)) {
        $pesanEdit = 'Parameter ID gagal disiapkan.';
        $tipePesanEdit = 'error';
        mysqli_stmt_close($stmtEdit);
    } elseif (!mysqli_stmt_execute($stmtEdit)) {
        $pesanEdit = 'Pengambilan data gagal dijalankan.';
        $tipePesanEdit = 'error';
        mysqli_stmt_close($stmtEdit);
    } else {
        $hasilEdit = mysqli_stmt_get_result($stmtEdit);

        if (!$hasilEdit) {
            $pesanEdit = 'Hasil pengambilan data gagal dibaca.';
            $tipePesanEdit = 'error';
        } else {
            $dataEdit = mysqli_fetch_assoc($hasilEdit) ?: null;
            mysqli_free_result($hasilEdit);

            if ($dataEdit === null) {
                $pesanEdit = 'Data dengan ID tersebut tidak ditemukan.';
                $tipePesanEdit = 'error';
            } else {
                $pesanEdit = 'Data berhasil ditemukan.';
                $tipePesanEdit = 'success';
            }
        }

        mysqli_stmt_close($stmtEdit);
    }
}

// H.1-H.3: Tampilkan formulir edit hanya untuk record yang ditemukan.
$recordEditDitemukan = is_array($dataEdit);
$tampilkanFormKontak = !$modeEdit || $recordEditDitemukan;

$daftarKategori = ["Akademik", "Lomba", "Workshop", "Organisasi", "Pengabdian"];

function normalizeFormText($value): string
{
    return is_scalar($value) ? trim((string) $value) : '';
}

// P7: menerima input POST dan menormalisasi teks
$nama = normalizeFormText($_POST['nama'] ?? '');
$email = normalizeFormText($_POST['email'] ?? '');
$semesterForm = normalizeFormText($_POST['semester'] ?? '');
$tanggal = normalizeFormText($_POST['tanggal'] ?? '');
$jenisPesan = normalizeFormText($_POST['jenis_pesan'] ?? '');
$prodi = normalizeFormText($_POST['prodi'] ?? '');
$pesan = normalizeFormText($_POST['pesan'] ?? '');
$minat = $_POST['minat'] ?? [];

$namaKegiatan = normalizeFormText($_POST['nama_kegiatan'] ?? '');
$kategoriKegiatan = normalizeFormText($_POST['kategori_kegiatan'] ?? '');
$statusKegiatan = normalizeFormText($_POST['status_kegiatan'] ?? '');
$tanggalKegiatan = normalizeFormText($_POST['tanggal_kegiatan'] ?? '');
$lokasiKegiatan = normalizeFormText($_POST['lokasi_kegiatan'] ?? '');
$deskripsiKegiatan = normalizeFormText($_POST['deskripsi_kegiatan'] ?? '');
$pesanKesalahanKegiatan = '';
$pesanKesalahan = '';
$formType = normalizeFormText($_POST['form_type'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($formType === 'rencana_kegiatan') {
        if ($namaKegiatan === '') {
            $pesanKesalahanKegiatan .= 'Nama kegiatan wajib diisi. ';
        } elseif (mb_strlen($namaKegiatan, 'UTF-8') > 100) {
            $pesanKesalahanKegiatan .= 'Nama kegiatan maksimal 100 karakter. ';
        }

        if (!in_array($kategoriKegiatan, $daftarKategori, true)) {
            $pesanKesalahanKegiatan .= 'Kategori kegiatan wajib dipilih. ';
        }

        if (!in_array($statusKegiatan, ['Belum Dimulai', 'Sedang Berjalan', 'Selesai'], true)) {
            $pesanKesalahanKegiatan .= 'Status kegiatan wajib dipilih. ';
        }

        if ($tanggalKegiatan === '') {
            $pesanKesalahanKegiatan .= 'Tanggal pelaksanaan wajib diisi. ';
        } elseif (
            !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $tanggalKegiatan, $tanggalParts)
            || !checkdate((int) $tanggalParts[2], (int) $tanggalParts[3], (int) $tanggalParts[1])
        ) {
            $pesanKesalahanKegiatan .= 'Tanggal pelaksanaan tidak valid. ';
        }

        if ($lokasiKegiatan === '') {
            $pesanKesalahanKegiatan .= 'Lokasi kegiatan wajib diisi. ';
        } elseif (mb_strlen($lokasiKegiatan, 'UTF-8') > 150) {
            $pesanKesalahanKegiatan .= 'Lokasi kegiatan maksimal 150 karakter. ';
        }

        if ($deskripsiKegiatan === '') {
            $pesanKesalahanKegiatan .= 'Deskripsi kegiatan wajib diisi. ';
        } elseif (mb_strlen($deskripsiKegiatan, 'UTF-8') > 500) {
            $pesanKesalahanKegiatan .= 'Deskripsi kegiatan maksimal 500 karakter. ';
        }

        if ($pesanKesalahanKegiatan === '') {
            $rencanaKegiatanData = $_SESSION["rencana"] ?? [];
            $rencanaKegiatanData[] = [
                'nama_kegiatan' => $namaKegiatan,
                'kategori_kegiatan' => $kategoriKegiatan,
                'status_kegiatan' => $statusKegiatan,
                'tanggal_kegiatan' => $tanggalKegiatan,
                'lokasi_kegiatan' => $lokasiKegiatan,
                'deskripsi_kegiatan' => $deskripsiKegiatan,
            ];
            $_SESSION["rencana"] = $rencanaKegiatanData;
            unset($_SESSION['rencana_kegiatan_error'], $_SESSION['rencana_kegiatan_input']);
            header('Location: index.php#rencana-kegiatan');
            exit;
        }

        $_SESSION['rencana_kegiatan_error'] = $pesanKesalahanKegiatan;
        $_SESSION['rencana_kegiatan_input'] = [
            'nama_kegiatan' => $namaKegiatan,
            'kategori_kegiatan' => $kategoriKegiatan,
            'status_kegiatan' => $statusKegiatan,
            'tanggal_kegiatan' => $tanggalKegiatan,
            'lokasi_kegiatan' => $lokasiKegiatan,
            'deskripsi_kegiatan' => $deskripsiKegiatan,
        ];
        header('Location: index.php#rencana-kegiatan');
        exit;
    }

    if ($formType !== 'kontak') {
        http_response_code(400);
        exit('Jenis formulir tidak valid.');
    }

    // P14: Memastikan aksi formulir sesuai dengan operasi yang diizinkan.
    $aksiForm = is_string($_POST['aksi'] ?? null) ? $_POST['aksi'] : '';
    $idUpdate = null;
    if (!in_array($aksiForm, ['tambah', 'update'], true)) {
        $_SESSION['form_errors'] = ['Aksi formulir tidak valid. Tidak ada perubahan data yang dilakukan.'];
        $_SESSION['blokir_form'] = true;
        header('Location: index.php#contact');
        exit;
    }

    // P14: Memvalidasi primary key sebelum proses UPDATE.
    if ($aksiForm === 'update') {
        $idInput = is_string($_POST['id'] ?? null) ? trim($_POST['id']) : '';
        $idUpdate = filter_var(
            $idInput,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($idUpdate === false) {
            $_SESSION['form_errors'] = ['ID data tidak valid. Perubahan tidak dapat disimpan.'];
            $_SESSION['old_input'] = [];
            $_SESSION['blokir_form'] = true;
            header('Location: index.php#contact');
            exit;
        }
    }

    // P14: Mengambil data teks dari formulir secara aman.
    $nama = is_string($_POST['nama'] ?? null) ? trim($_POST['nama']) : '';
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $semesterForm = is_string($_POST['semester'] ?? null) ? trim($_POST['semester']) : '';
    $tanggal = is_string($_POST['tanggal'] ?? null) ? trim($_POST['tanggal']) : '';
    $jenisPesan = is_string($_POST['jenis_pesan'] ?? null) ? trim($_POST['jenis_pesan']) : '';
    $prodi = is_string($_POST['prodi'] ?? null) ? trim($_POST['prodi']) : '';
    $pesan = is_string($_POST['pesan'] ?? null) ? trim($_POST['pesan']) : '';

    $errors = [];
    $minatInput = $_POST['minat'] ?? [];
    $minatValid = [];
    $minatTidakValid = false;
    $pilihanMinatDiizinkan = ['HTML', 'CSS'];

    if (is_array($minatInput)) {
        foreach ($minatInput as $pilihan) {
            if (is_string($pilihan) && in_array($pilihan, $pilihanMinatDiizinkan, true)) {
                $minatValid[] = $pilihan;
            } else {
                $minatTidakValid = true;
            }
        }
    } else {
        $minatTidakValid = true;
    }

    $minatValid = array_values(array_unique($minatValid));

    // P12: Validasi sisi server.
    if (mb_strlen($nama, 'UTF-8') < 3 || mb_strlen($nama, 'UTF-8') > 50) {
        $errors[] = 'Nama harus diisi 3 sampai 50 karakter.';
    }

    if (
        mb_strlen($email, 'UTF-8') > 255
        || filter_var($email, FILTER_VALIDATE_EMAIL) === false
    ) {
        $errors[] = 'Alamat email tidak valid.';
    }

    $semesterValid = filter_var($semesterForm, FILTER_VALIDATE_INT);
    if ($semesterValid === false || $semesterValid < 1 || $semesterValid > 14) {
        $errors[] = 'Semester harus berupa angka 1 sampai 14.';
    }

    $tanggalValid = false;
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
        $bagianTanggal = explode('-', $tanggal);
        $tanggalValid = checkdate(
            (int) $bagianTanggal[1],
            (int) $bagianTanggal[2],
            (int) $bagianTanggal[0]
        );
    }
    if (!$tanggalValid) {
        $errors[] = 'Tanggal kunjungan tidak valid.';
    }

    if (!in_array($jenisPesan, ['pertanyaan', 'saran'], true)) {
        $errors[] = 'Jenis pesan tidak valid.';
    }

    if ($minatTidakValid) {
        $errors[] = 'Pilihan topik tidak valid.';
    }
    if (count($minatValid) === 0) {
        $errors[] = 'Pilih minimal satu topik yang diminati.';
    }

    // Pertahankan semua pilihan program studi yang tersedia pada baseline P11.
    if (!in_array($prodi, ['SI', 'BD', 'TI'], true)) {
        $errors[] = 'Program studi tidak valid.';
    }

    if ($pesan === '' || mb_strlen($pesan, 'UTF-8') > 300) {
        $errors[] = 'Pesan harus diisi dan maksimal 300 karakter.';
    }

    // Nilai ini dipakai untuk mengisi kembali formulir jika proses gagal.
    $oldInput = [
        'nama' => $nama,
        'email' => $email,
        'semester' => $semesterForm,
        'tanggal' => $tanggal,
        'jenis_pesan' => $jenisPesan,
        'minat' => $minatValid,
        'prodi' => $prodi,
        'pesan' => $pesan,
    ];

    if (count($errors) > 0) {
        $_SESSION['form_errors'] = $errors;
        $_SESSION['old_input'] = $oldInput;
        unset($_SESSION['status_validasi']);
    } elseif ($aksiForm === 'update') {
        // G.1: Memastikan primary key valid menunjuk record yang tersedia.
        $sqlCek = 'SELECT id FROM tbl_kontak_2611500005 WHERE id = ?';
        $stmtCek = mysqli_prepare($koneksi, $sqlCek);
        $recordAda = false;

        if ($stmtCek) {
            if (mysqli_stmt_bind_param($stmtCek, 'i', $idUpdate)
                && mysqli_stmt_execute($stmtCek)) {
                $hasilCek = mysqli_stmt_get_result($stmtCek);
                $recordAda = $hasilCek && mysqli_num_rows($hasilCek) === 1;
                if ($hasilCek) {
                    mysqli_free_result($hasilCek);
                }
            }
            mysqli_stmt_close($stmtCek);
        }

        if (!$recordAda) {
            $_SESSION['form_errors'] = ['Data yang akan diubah tidak ditemukan atau tidak dapat diperiksa.'];
            $_SESSION['old_input'] = $oldInput;
            unset($_SESSION['status_validasi']);
        } else {
            $minat = implode(', ', $minatValid);
            $sqlUpdate = 'UPDATE tbl_kontak_2611500005
                SET nama = ?, email = ?, semester = ?, tanggal = ?, jenis_pesan = ?,
                    minat = ?, prodi = ?, pesan = ?
                WHERE id = ?';
            $stmtUpdate = mysqli_prepare($koneksi, $sqlUpdate);
            if ($stmtUpdate) {
                $parameterTerikat = mysqli_stmt_bind_param(
                    $stmtUpdate,
                    'ssisssssi',
                    $nama,
                    $email,
                    $semesterValid,
                    $tanggal,
                    $jenisPesan,
                    $minat,
                    $prodi,
                    $pesan,
                    $idUpdate
                );

                if ($parameterTerikat && mysqli_stmt_execute($stmtUpdate)) {
                    $_SESSION['status_validasi'] = 'Perubahan data berhasil disimpan.';
                    unset($_SESSION['form_errors'], $_SESSION['old_input']);
                } else {
                    $_SESSION['form_errors'] = ['Perubahan data gagal disimpan ke database.'];
                    $_SESSION['old_input'] = $oldInput;
                    unset($_SESSION['status_validasi']);
                }

                mysqli_stmt_close($stmtUpdate);
            } else {
                $_SESSION['form_errors'] = ['Kueri UPDATE gagal disiapkan.'];
                $_SESSION['old_input'] = $oldInput;
                unset($_SESSION['status_validasi']);
            }
        }
    } else {
        // Proses CREATE baseline tetap dipertahankan.
        $minat = implode(', ', $minatValid);
        $sqlInsert = 'INSERT INTO tbl_kontak_2611500005
            (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)';

        $stmt = mysqli_prepare($koneksi, $sqlInsert);

        if (!$stmt) {
            $_SESSION['form_errors'] = ['Kueri penyimpanan data gagal disiapkan.'];
            $_SESSION['old_input'] = $oldInput;
            unset($_SESSION['status_validasi']);
        } else {
            $parameterTerikat = mysqli_stmt_bind_param(
                $stmt,
                'ssisssss',
                $nama,
                $email,
                $semesterValid,
                $tanggal,
                $jenisPesan,
                $minat,
                $prodi,
                $pesan
            );

            if ($parameterTerikat && mysqli_stmt_execute($stmt)) {
                $_SESSION['status_validasi'] = 'Data berhasil disimpan ke database.';
                unset($_SESSION['form_errors'], $_SESSION['old_input']);
            } else {
                $_SESSION['form_errors'] = ['Data gagal disimpan ke database.'];
                $_SESSION['old_input'] = $oldInput;
                unset($_SESSION['status_validasi']);
            }

            mysqli_stmt_close($stmt);
        }
    }

    // P14: PRG mempertahankan konteks edit apabila UPDATE gagal.
    $pesanErrorSession = $_SESSION['form_errors'] ?? null;
    $updateGagal = $aksiForm === 'update'
        && is_array($pesanErrorSession)
        && count($pesanErrorSession) > 0;
    $tujuan = $updateGagal
        ? 'index.php?id=' . $idUpdate . '#contact'
        : 'index.php#contact';
    header('Location: ' . $tujuan);
    exit;
}

// P12: Ambil flash message dan old input satu kali setelah redirect.
$formErrors = $_SESSION['form_errors'] ?? [];
if (!is_array($formErrors)) {
    $formErrors = [];
}

$statusValidasi = normalizeFormText($_SESSION['status_validasi'] ?? '');

$oldInput = $_SESSION['old_input'] ?? [];
if (!is_array($oldInput)) {
    $oldInput = [];
}
$hasOldInput = isset($_SESSION['old_input']);
$blokirForm = ($_SESSION['blokir_form'] ?? false) === true;
if ($modeEdit && $idEdit === null) {
    $blokirForm = true;
}

unset(
    $_SESSION['form_errors'],
    $_SESSION['status_validasi'],
    $_SESSION['old_input'],
    $_SESSION['blokir_form']
);

// P6: PHP dasar dan pemrograman sisi peladen
// Bagian 1: Variabel dan konstanta
$nim = "2611500005";
$namaMahasiswa = "Enrico Sandra";
$programStudi = "TI";
$tahunAkademik = "2026/2027";
$semester = 1;
$ipk = null;
$statusAktif = true;
$catatanTambahan = null;
const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const PROFIL_GITHUB = "enricosndr";
// Bagian 2: Operator
$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;
$semesterValid = $semester >= 1 && $semester <= $batasSemester;
$statusSemester = ($semesterValid && $statusAktif)
    ? "Sesuai rentang"
    : "Perlu diperiksa";

// Bagian 3: Percabangan if-elseif-else
if ($semester < 3) {
$keteranganSemester = "Semester awal";
} elseif ($semester <= 6) {
$keteranganSemester = "Semester menengah";
} else {
$keteranganSemester = "Semester akhir";
}
$namaProdi = ($programStudi == "SI") ? "Sistem Informasi" : (($programStudi == "TI") ? "Teknik Informatika" : "Lainnya");

// Bagian 4: Percabangan switch-case-default
switch ($programStudi) {
    case "SI":
        $fokusProgramStudi = "Sistem informasi dan proses bisnis";
        break;
    case "TI":
        $fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
        break;
    default:
        $fokusProgramStudi = "Belum ditentukan";
}

$rencanaKegiatanError = $_SESSION['rencana_kegiatan_error'] ?? '';
unset($_SESSION['rencana_kegiatan_error']);
$rencanaKegiatanInput = $_SESSION['rencana_kegiatan_input'] ?? [];
unset($_SESSION['rencana_kegiatan_input']);
$rencanaKegiatanData = $_SESSION["rencana"] ?? [];
if (!is_array($rencanaKegiatanData)) {
    $rencanaKegiatanData = [];
}

$labelRencana = [
    "nama_kegiatan" => "Nama Kegiatan",
    "kategori_kegiatan" => "Kategori Kegiatan",
    "status_kegiatan" => "Status Kegiatan",
    "tanggal_kegiatan" => "Tanggal Pelaksanaan",
    "lokasi_kegiatan" => "Lokasi Kegiatan",
    "deskripsi_kegiatan" => "Deskripsi Kegiatan",
];

// I.3: Utamakan masukan terakhir jika POST sebelumnya gagal.
$nilaiForm = ($recordEditDitemukan && !$hasOldInput) ? $dataEdit : $oldInput;

// G.2: Ubah kolom minat menjadi larik topik untuk prefill checkbox.
$minatTersimpan = $nilaiForm['minat'] ?? [];
if (is_string($minatTersimpan)) {
    $minatTersimpan = explode(',', $minatTersimpan);
}

$minatForm = [];
if (is_array($minatTersimpan)) {
    foreach ($minatTersimpan as $topik) {
        if (is_string($topik)) {
            $topik = trim($topik);
            if (in_array($topik, ['HTML', 'CSS'], true)) {
                $minatForm[] = $topik;
            }
        }
    }
}
$minatForm = array_values(array_unique($minatForm));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="data:,">
    <title>Profil Mahasiswa - Pertemuan 13</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="header-top">
            <h1>Profil Mahasiswa</h1>

            <button
                class="nav-toggle"
                id="navToggle"
                type="button"
                aria-label="Buka navigasi"
                aria-controls="navMenu"
                aria-expanded="false"
            >
                &#9776;
            </button>
        </div>

        <nav>
            <ul id="navMenu">
                <li><a href="#home">Beranda</a></li>
                <li><a href="#about">Tentang</a></li>
                <li><a href="#rencana-kegiatan">Rencana Kegiatan</a></li>
                <li><a href="#contact">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section id="home">
            <h2>Selamat Datang</h2>
            <p>Halo, saya <strong><?php echo $namaMahasiswa; ?></strong>. Saya sedang mempelajari matakuliah
<strong><?php print NAMA_MATA_KULIAH; ?></strong> pada tahun akademik
<?php echo $tahunAkademik; ?>.</p>
            <img src="img/foto-profil.jpg" alt="Foto profil Enrico Sandra">
        </section>

        <section id="about">
            <h2>Tentang Saya</h2>
            <article>
                <h3>Profil Singkat</h3>
                <p>Sisa semester hingga batas: <?php echo $sisaSemester; ?></p>
                <p>Pemeriksaan rentang semester: <?php echo $statusSemester; ?></p>
                <p>Semester: <?php echo $semester . " (" . $keteranganSemester . ")"; ?></p>
                <p>IPK: <?php echo $ipk === null ? "Belum tersedia" : number_format($ipk, 2, ",", "."); ?></p>
                <p>Program Studi: <?php echo $namaProdi . " (" . $programStudi . ")"; ?></p>
                <p>Status mahasiswa: <?php echo $statusAktif ? "Aktif" : "Tidak aktif"; ?></p>
                <p>Fokus program studi: <?php echo $fokusProgramStudi; ?></p>
                <p>Catatan tambahan: <?php echo $catatanTambahan === null ? "Belum ada" : $catatanTambahan; ?></p>
                <h3>Target Belajar (Perulangan for)</h3>
                <ol>
                    <?php
                    // Perulangan for tanpa array; materi larik dibahas pada P9.
                    for ($i = 1; $i <= 5; $i++) {
                        echo "<li>Target belajar ke-" . $i . ": ";
                        switch ($i) {
                            case 1:
                                echo "Memahami sintaks dasar PHP.";
                                break;
                            case 2:
                                echo "Menggunakan variabel dan konstanta.";
                                break;
                            case 3:
                                echo "Menerapkan operator dan percabangan.";
                                break;
                            case 4:
                                echo "Menggunakan perulangan for dan while.";
                                break;
                            default:
                                echo "Belum dipetakan";
                                break;
                        }
                        echo "</li>";
                    }
                    ?>
                </ol>

                <h3>Semester (Perulangan while):</h3>
                <ol>
                    <?php
                    $nomorSemester = 1;
                    while ($nomorSemester <= 3) {
                        echo "<li>Semester " . $nomorSemester . "</li>";
                        $nomorSemester++; // operator penugasan
                    }
                    ?>
                </ol>
            </article>
        </section>

        <section id="rencana-kegiatan">
            <h2>Rencana Kegiatan Mahasiswa</h2>
            <p>
                Ada <?= count($daftarKategori) ?> kategori. Kategori pertama:
                <?= bersihkan($daftarKategori[0]) ?>; kategori terakhir:
                <?= bersihkan($daftarKategori[count($daftarKategori) - 1]) ?>.
            </p>

            <?php if ($rencanaKegiatanError !== ''): ?>
                <p class="form-feedback-error">
                    <?= bersihkan($rencanaKegiatanError) ?>
                </p>
            <?php endif; ?>

            <form id="activityForm"
                  data-validation="activity"
                  action="index.php#rencana-kegiatan"
                  method="post"
                  novalidate>
                <input type="hidden" name="form_type" value="rencana_kegiatan">
                <div class="form-group">
                    <label for="nama_kegiatan">Nama Kegiatan</label><br>
                    <input class="input-form" type="text"
                           id="nama_kegiatan" name="nama_kegiatan"
                           maxlength="100" required
                           value="<?= bersihkan((string) ($rencanaKegiatanInput['nama_kegiatan'] ?? '')) ?>">
                </div>

                <div class="form-group">
                    <label for="kategori_kegiatan">Kategori Kegiatan</label><br>
                    <select class="input-form" id="kategori_kegiatan"
                            name="kategori_kegiatan" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($daftarKategori as $kategori): ?>
                            <option value="<?= bersihkan($kategori) ?>"
                                <?= (($rencanaKegiatanInput['kategori_kegiatan'] ?? '') === $kategori) ? 'selected' : '' ?>>
                                <?= bersihkan($kategori) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="status_kegiatan">Status Kegiatan</label><br>
                    <select class="input-form" id="status_kegiatan"
                            name="status_kegiatan" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="Belum Dimulai" <?= (($rencanaKegiatanInput['status_kegiatan'] ?? '') === 'Belum Dimulai') ? 'selected' : '' ?>>Belum Dimulai</option>
                        <option value="Sedang Berjalan" <?= (($rencanaKegiatanInput['status_kegiatan'] ?? '') === 'Sedang Berjalan') ? 'selected' : '' ?>>Sedang Berjalan</option>
                        <option value="Selesai" <?= (($rencanaKegiatanInput['status_kegiatan'] ?? '') === 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="tanggal_kegiatan">Tanggal Pelaksanaan</label><br>
                    <input class="input-form" type="date"
                           id="tanggal_kegiatan" name="tanggal_kegiatan"
                           required value="<?= bersihkan((string) ($rencanaKegiatanInput['tanggal_kegiatan'] ?? '')) ?>">
                </div>

                <div class="form-group">
                    <label for="lokasi_kegiatan">Lokasi Kegiatan</label><br>
                    <input class="input-form" type="text"
                           id="lokasi_kegiatan" name="lokasi_kegiatan"
                           maxlength="150" required
                           value="<?= bersihkan((string) ($rencanaKegiatanInput['lokasi_kegiatan'] ?? '')) ?>">
                </div>

                <div class="form-group">
                    <label for="deskripsi_kegiatan">Deskripsi Kegiatan</label><br>
                    <textarea class="input-form" id="deskripsi_kegiatan"
                              name="deskripsi_kegiatan" maxlength="500"
                              required><?= bersihkan((string) ($rencanaKegiatanInput['deskripsi_kegiatan'] ?? '')) ?></textarea>
                </div>

                <button type="submit">Kirim</button>
                <button type="reset">Batal</button>
                <p class="form-feedback" data-form-feedback
                   aria-live="polite"></p>
            </form>

            <?php if (!empty($rencanaKegiatanData)): ?>
                <article id="hasilRencana" class="submission-result" aria-live="polite">
                    <h3>Daftar Rencana Kegiatan</h3>
                    <?php foreach ($rencanaKegiatanData as $kegiatan): ?>
                        <?php if (is_array($kegiatan)): ?>
                            <div class="activity-result-item">
                                <?php foreach ($labelRencana as $kunci => $label): ?>
                                    <?php
                                    $nilaiRencana = $kegiatan[$kunci] ?? "";
                                    $nilaiRencana = is_scalar($nilaiRencana)
                                        ? bersihkan((string) $nilaiRencana)
                                        : "";

                                    if ($kunci === "deskripsi_kegiatan") {
                                        $nilaiRencana = nl2br($nilaiRencana);
                                    }
                                    ?>
                                    <p><?= tebal($label) ?>: <?= $nilaiRencana ?></p>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </article>
            <?php endif; ?>
        </section>

        <section id="contact">
            <h2>Kontak</h2>
            <?php if ($pesanEdit !== ''): ?>
                <p class="form-feedback-<?= bersihkan($tipePesanEdit) ?>" role="status">
                    <?= bersihkan($pesanEdit) ?>
                </p>
            <?php endif; ?>
            <?php if (count($formErrors) > 0): ?>
                <ul class="form-feedback-error" role="alert">
                    <?php foreach ($formErrors as $formError): ?>
                        <li><?= bersihkan((string) $formError) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php elseif ($statusValidasi !== ''): ?>
                <p class="form-feedback-success" role="status">
                    <?= bersihkan($statusValidasi) ?>
                </p>
            <?php endif; ?>
            <p>
                Kunjungi
                <a target="_blank" href="https://github.com/<?= PROFIL_GITHUB ?>">profil GitHub saya</a>
            </p>

            <?php if (!$tampilkanFormKontak): ?>
                <p class="form-feedback-error" role="alert">
                    Formulir edit tidak ditampilkan karena ID tidak valid atau record tidak ditemukan.
                </p>
            <?php else: ?>
            <h3 class="contact-form-title"><?= $modeEdit ? 'Edit Data Kontak' : 'Tambah Data Kontak' ?></h3>
            <form id="contactForm" class="js-contact-form <?= $modeEdit ? 'form-edit' : 'form-tambah' ?>"
                <?= !$modeEdit ? 'data-validation="contact"' : '' ?>
                action="index.php" method="post" novalidate>
                <input type="hidden" name="form_type" value="kontak">
                <?php if ($modeEdit && $recordEditDitemukan): ?>
                    <input type="hidden" name="aksi" value="update">
                    <input type="hidden" name="id" value="<?= bersihkan((string) $dataEdit['id']) ?>">
                <?php elseif (!$modeEdit): ?>
                    <input type="hidden" name="aksi" value="tambah">
                <?php endif; ?>
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label><br>
                    <input
                        class="input-form"
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama lengkap"
                        minlength="3"
                        maxlength="50"
                        required
                        value="<?= bersihkan((string) ($nilaiForm['nama'] ?? '')) ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email</label><br>
                    <input
                        class="input-form"
                        type="email"
                        id="email"
                        name="email"
                        placeholder="nama@email.com"
                        required
                        value="<?= bersihkan((string) ($nilaiForm['email'] ?? '')) ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="semester">Semester</label><br>
                    <input
                        class="input-form"
                        type="number"
                        id="semester"
                        name="semester"
                        min="1"
                        max="14"
                        required
                        value="<?= bersihkan((string) ($nilaiForm['semester'] ?? '')) ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="tanggal">Tanggal Kunjungan</label><br>
                    <input
                        class="input-form"
                        type="date"
                        id="tanggal"
                        name="tanggal"
                        required
                        value="<?= bersihkan((string) ($nilaiForm['tanggal'] ?? '')) ?>"
                    >
                </div>

                <div class="form-group">
                    <p><strong>Jenis Pesan</strong></p>
                    <input
                        type="radio"
                        id="pertanyaan"
                        name="jenis_pesan"
                        value="pertanyaan"
                        required
                        <?= (($nilaiForm['jenis_pesan'] ?? '') === 'pertanyaan') ? 'checked' : '' ?>
                    >
                    <label for="pertanyaan">Pertanyaan</label>

                    <input
                        type="radio"
                        id="saran"
                        name="jenis_pesan"
                        value="saran"
                        <?= (($nilaiForm['jenis_pesan'] ?? '') === 'saran') ? 'checked' : '' ?>
                    >
                    <label for="saran">Saran</label>
                </div>

                <div class="form-group">
                    <p><strong>Topik yang Diminati</strong></p>
                    <input
                        type="checkbox"
                        id="minat-html"
                        name="minat[]"
                        value="HTML"
                        <?= in_array('HTML', $minatForm, true) ? 'checked' : '' ?>
                    >
                    <label for="minat-html">HTML</label>

                    <input
                        type="checkbox"
                        id="minat-css"
                        name="minat[]"
                        value="CSS"
                        <?= in_array('CSS', $minatForm, true) ? 'checked' : '' ?>
                    >
                    <label for="minat-css">CSS</label>
                </div>

                <div class="form-group">
                    <label for="prodi">Program Studi</label><br>
                    <select
                        class="input-form"
                        id="prodi"
                        name="prodi"
                        required
                    >
                        <option value="">-- Pilih Program Studi --</option>
                        <option value="SI" <?= (($nilaiForm['prodi'] ?? '') === 'SI') ? 'selected' : '' ?>>Sistem Informasi</option>
                        <option value="BD" <?= (($nilaiForm['prodi'] ?? '') === 'BD') ? 'selected' : '' ?>>Bisnis Digital</option>
                        <option value="TI" <?= (($nilaiForm['prodi'] ?? '') === 'TI') ? 'selected' : '' ?>>Teknik Informatika</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="pesan">Pesan</label><br>
                    <textarea
                        class="input-form"
                        id="pesan"
                        name="pesan"
                        maxlength="300"
                        placeholder="Tulis pesan Anda"
                        required
                    ><?= bersihkan((string) ($nilaiForm['pesan'] ?? '')) ?></textarea>
                </div>

                <?php if ($modeEdit && $recordEditDitemukan): ?>
                    <button type="submit">Simpan Perubahan</button>
                    <a href="index.php#contact">Batal</a>
                <?php elseif (!$modeEdit): ?>
                    <button type="submit">Kirim</button>
                    <button type="reset">Batal</button>
                <?php endif; ?>
                <p id="formFeedback"></p>
            </form>
            <?php endif; ?>

            <article id="hasilKontak" class="submission-result contact-results" aria-live="polite">
                <h3>Data Kontak dari Basis Data</h3>
                <?php if (count($dataKontak) > 0): ?>
                    <div class="contact-cards">
                        <?php foreach ($dataKontak as $data): ?>
                            <section class="contact-card">
                                <div class="contact-card-header">
                                    <h4><?= bersihkan($data["nama"]); ?></h4>
                                    <span class="contact-record-id">ID <?= (int) $data["id"] ?></span>
                                </div>
                                <dl class="contact-card-fields">
                                    <div><dt>Email</dt><dd><?= bersihkan($data["email"]); ?></dd></div>
                                    <div><dt>Semester</dt><dd><?= bersihkan($data["semester"]); ?></dd></div>
                                    <div><dt>Tanggal Kunjungan</dt><dd><?= bersihkan($data["tanggal"]); ?></dd></div>
                                    <div><dt>Jenis Pesan</dt><dd><?= bersihkan($data["jenis_pesan"]); ?></dd></div>
                                    <div><dt>Topik yang Diminati</dt><dd><?= bersihkan($data["minat"]); ?></dd></div>
                                    <div><dt>Program Studi</dt><dd><?= bersihkan($data["prodi"]); ?></dd></div>
                                    <div class="contact-card-message"><dt>Pesan</dt><dd><?= nl2br(bersihkan($data["pesan"])); ?></dd></div>
                                </dl>
                                <a
                                    class="edit-link"
                                    href="index.php?id=<?= (int) $data["id"] ?>#contact"
                                    aria-label="Edit data kontak <?= bersihkan($data["nama"]) ?>"
                                >Edit</a>
                            </section>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p>Belum ada data kontak yang tersimpan.</p>
                <?php endif; ?>
            </article>
        </section>
    </main>

    <footer>
        <p>&copy; <?= date("Y") ?> <?php echo $namaMahasiswa; ?> [<?= $nim ?>]</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>
