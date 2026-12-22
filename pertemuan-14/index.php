<?php
session_start();

require_once "koneksi.php";
require_once "fungsi.php";

$dataKontak = [];
$sqlRead = "SELECT * FROM tbl_kontak_2622500044 ORDER BY id DESC";
$hasilRead = mysqli_query($koneksi, $sqlRead);

if ($hasilRead) {
    while ($row = mysqli_fetch_assoc($hasilRead)) {
        $dataKontak[] = $row;
    }
    mysqli_free_result($hasilRead);
}

$pesanEdit = "";
$dataEdit = null;

if (isset($_GET["id"])) {
    // E.1: Memastikan parameter ID berupa teks.
    $idInput = is_string($_GET["id"]) ? trim($_GET["id"]) : "";

    // E.2: Memvalidasi ID sebagai bilangan bulat positif.
    $idValid = filter_var(
        $idInput,
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1]]
    );

    // E.3: Menangani ID tidak valid.
    if ($idValid === false) {
        $pesanEdit = "ID data tidak valid.";
    } else {
        // F.1: Menentukan kueri SELECT berdasarkan primary key.
        $sqlEdit = "SELECT * FROM tbl_kontak_2622500044 WHERE id = ?";

        // F.2: Menyiapkan statement menggunakan mysqli_prepare().
        $stmtEdit = mysqli_prepare($koneksi, $sqlEdit);

        if (!$stmtEdit) {
            $pesanEdit = "Kueri pengambilan data gagal disiapkan.";
        } else {
            // F.3: Mengikat parameter ID sebagai integer ("i").
            mysqli_stmt_bind_param($stmtEdit, "i", $idValid);

            // F.4: Menjalankan kueri dan mengambil hasil record.
            if (!mysqli_stmt_execute($stmtEdit)) {
                $pesanEdit = "Kueri pengambilan data gagal dijalankan.";
            } else {
                $hasilEdit = mysqli_stmt_get_result($stmtEdit);

                // F.5: Menangani kondisi data tidak ditemukan dan kegagalan SELECT.
                if ($hasilEdit === false) {
                    $pesanEdit = "Hasil pengambilan data gagal dibaca.";
                } else {
                    // F.6: Menyimpan data record ke dalam variabel $dataEdit.
                    $dataEdit = mysqli_fetch_assoc($hasilEdit);

                    if ($dataEdit === null) {
                        $pesanEdit = "Data dengan ID tersebut tidak ditemukan.";
                    } else {
                        $pesanEdit = "Data berhasil ditemukan.";
                    }

                    mysqli_free_result($hasilEdit);
                }
            }

            mysqli_stmt_close($stmtEdit);
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama        = trim($_POST["nama"] ?? "");
    $email       = trim($_POST["email"] ?? "");
    $semester    = trim($_POST["semester"] ?? "");
    $tanggal     = trim($_POST["tanggal"] ?? "");
    $jenisPesan  = trim($_POST["jenis_pesan"] ?? "");
    $minatArray  = $_POST["minat"] ?? [];
    $prodi       = trim($_POST["prodi"] ?? "");
    $pesan       = trim($_POST["pesan"] ?? "");

    $errors = [];

    if ($nama === "") {
        $errors[] = "Nama lengkap wajib diisi.";
    }
    if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email tidak valid.";
    }
    if ($semester === "" || !filter_var($semester, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 14]])) {
        $errors[] = "Semester harus berupa angka 1 sampai 14.";
    }
    if ($tanggal === "") {
        $errors[] = "Tanggal kunjungan wajib diisi.";
    }
    if (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) {
        $errors[] = "Jenis pesan wajib dipilih.";
    }
    if (!is_array($minatArray) || empty($minatArray)) {
        $errors[] = "Minimal satu topik minat harus dipilih.";
    }
    if (!in_array($prodi, ["SI", "TI"], true)) {
        $errors[] = "Program studi wajib dipilih.";
    }
    if ($pesan === "") {
        $errors[] = "Pesan wajib diisi.";
    }

    if (!empty($errors)) {
        $_SESSION["errors"] = $errors;
        $_SESSION["old_input"] = [
            "nama"        => $nama,
            "email"       => $email,
            "semester"    => $semester,
            "tanggal"     => $tanggal,
            "jenis_pesan" => $jenisPesan,
            "minat"       => is_array($minatArray) ? $minatArray : [],
            "prodi"       => $prodi,
            "pesan"       => $pesan,
        ];
        header("Location: index.php#contact");
        exit;
    }

    $minatText = implode(", ", array_map("trim", $minatArray));
    $semesterInt = (int) $semester;

    $sqlInsert = "INSERT INTO tbl_kontak_2622500044 (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmtInsert = mysqli_prepare($koneksi, $sqlInsert);

    if ($stmtInsert) {
        mysqli_stmt_bind_param(
            $stmtInsert,
            "ssisssss",
            $nama,
            $email,
            $semesterInt,
            $tanggal,
            $jenisPesan,
            $minatText,
            $prodi,
            $pesan
        );

        if (mysqli_stmt_execute($stmtInsert)) {
            $_SESSION["pesan_sukses"] = "Data kontak berhasil disimpan.";
        } else {
            $_SESSION["errors"] = ["Gagal menyimpan data ke basis data."];
        }
        mysqli_stmt_close($stmtInsert);
    } else {
        $_SESSION["errors"] = ["Kueri penyimpanan data gagal disiapkan."];
    }

    header("Location: index.php#contact");
    exit;
}

$pesanSukses = $_SESSION["pesan_sukses"] ?? "";
$errors      = $_SESSION["errors"] ?? [];
$oldInput    = $_SESSION["old_input"] ?? [];

unset($_SESSION["pesan_sukses"]);
unset($_SESSION["errors"]);
unset($_SESSION["old_input"]);

$modeEdit = isset($_GET["id"]);
$recordDitemukan = ($dataEdit !== null);

// Menentukan sumber nilai awal formulir.
$nilaiForm = $recordDitemukan ? $dataEdit : $oldInput;

// Mengubah data minat dari database menjadi larik untuk prefill checkbox.
$minatForm = $recordDitemukan
    ? array_map("trim", explode(",", $dataEdit["minat"] ?? ""))
    : ($oldInput["minat"] ?? []);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Profil Mahasiswa - Keyla Melvia</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <header>
        <h1>Profil Mahasiswa</h1>
        <nav>
            <a href="#about">Tentang Saya</a>
            <a href="#contact">Kontak</a>
        </nav>
    </header>

    <main>
        <section id="about">
            <h2>Tentang Saya</h2>
            <img src="img/foto-profil.jpg" alt="Foto Profil Keyla Melvia" width="150" />
            <p><strong>Nama:</strong> Keyla Melvia</p>
            <p><strong>NIM:</strong> 2622500044</p>
            <p><strong>Program Studi:</strong> Sistem Informasi</p>
            <p><strong>Mata Kuliah:</strong> Pemrograman Web Dasar</p>
        </section>

        <section id="contact">
            <h2>Kontak</h2>
            <p>Kunjungi <a href="https://github.com/2622500044keyla/2622500044-PWD-SI1J-26271O" target="_blank" rel="noopener noreferrer">profil GitHub saya</a>.</p>

            <?php if ($pesanSukses !== ""): ?>
                <p class="pesan-sukses"><?= bersihkan($pesanSukses); ?></p>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <ul class="pesan-error">
                    <?php foreach ($errors as $error): ?>
                        <li><?= bersihkan($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <h3><?= $modeEdit ? "Formulir Edit Data Kontak" : "Formulir Kontak"; ?></h3>

            <!-- P13 (Bagian G.5): Nonaktifkan submit dan validasi JS saat mode edit -->
            <form id="contactForm"
                  class="js-contact-form <?= $modeEdit ? 'form-edit' : 'form-tambah'; ?>"
                  <?= !$modeEdit ? 'data-validation="contact"' : ''; ?>
                  action="index.php"
                  method="post"
                  novalidate
                  <?= $modeEdit ? 'onsubmit="return false;"' : ''; ?>>

                <label for="nama">Nama Lengkap</label>
                <input class="input-form" type="text" id="nama" name="nama"
                       placeholder="Masukkan nama lengkap" required
                       value="<?= bersihkan($nilaiForm["nama"] ?? ""); ?>" />

                <label for="email">Email</label>
                <input class="input-form" type="email" id="email" name="email"
                       placeholder="nama@email.com" required
                       value="<?= bersihkan($nilaiForm["email"] ?? ""); ?>" />

                <label for="semester">Semester</label>
                <input class="input-form" type="number" id="semester" name="semester"
                       min="1" max="14" required
                       value="<?= bersihkan($nilaiForm["semester"] ?? ""); ?>" />

                <label for="tanggal">Tanggal Kunjungan</label>
                <input class="input-form" type="date" id="tanggal" name="tanggal" required
                       value="<?= bersihkan($nilaiForm["tanggal"] ?? ""); ?>" />

                <p>Jenis Pesan</p>
                <label>
                    <input type="radio" name="jenis_pesan" value="pertanyaan"
                           <?= ($nilaiForm["jenis_pesan"] ?? "") === "pertanyaan" ? "checked" : ""; ?> />
                    Pertanyaan
                </label>
                <label>
                    <input type="radio" name="jenis_pesan" value="saran"
                           <?= ($nilaiForm["jenis_pesan"] ?? "") === "saran" ? "checked" : ""; ?> />
                    Saran
                </label>

                <p>Topik yang Diminati</p>
                <label>
                    <input type="checkbox" name="minat[]" value="HTML"
                           <?= in_array("HTML", $minatForm, true) ? "checked" : ""; ?> />
                    HTML
                </label>
                <label>
                    <input type="checkbox" name="minat[]" value="CSS"
                           <?= in_array("CSS", $minatForm, true) ? "checked" : ""; ?> />
                    CSS
                </label>

                <label for="prodi">Program Studi</label>
                <select class="input-form" id="prodi" name="prodi" required>
                    <option value="">-- Pilih Program Studi --</option>
                    <option value="SI" <?= ($nilaiForm["prodi"] ?? "") === "SI" ? "selected" : ""; ?>>Sistem Informasi</option>
                    <option value="TI" <?= ($nilaiForm["prodi"] ?? "") === "TI" ? "selected" : ""; ?>>Teknik Informatika</option>
                </select>

                <label for="pesan">Pesan</label>
                <textarea class="input-form" id="pesan" name="pesan" maxlength="300"
                          placeholder="Tulis pesan Anda" required><?= bersihkan($nilaiForm["pesan"] ?? ""); ?></textarea>

                <!-- P13 (Bagian G.5): Tombol Kirim & Batal hanya tampil pada mode tambah -->
                <?php if ($modeEdit): ?>
                    <p>
                        Formulir edit sedang dalam tahap penyajian data.
                        Penyimpanan perubahan akan diterapkan pada P14.
                    </p>
                <?php else: ?>
                    <button type="submit">Kirim</button>
                    <button type="reset">Batal</button>
                <?php endif; ?>
            </form>

            <!-- P13 (Bagian E.3): Menampilkan pesan validasi ID / hasil SELECT -->
            <?php if (isset($_GET["id"])): ?>
                <p><?= bersihkan($pesanEdit); ?></p>
            <?php endif; ?>

            <h3>Data Kontak dari Basis Data</h3>
            <?php if (empty($dataKontak)): ?>
                <p>Belum ada data kontak yang tersimpan.</p>
            <?php else: ?>
                <div class="daftar-kontak">
                    <?php foreach ($dataKontak as $data): ?>
                        <section class="kartu-kontak">
                            <p><strong>ID:</strong> <?= bersihkan($data["id"]); ?></p>
                            <!-- P13 (Bagian D.2): Tautan Edit berdasarkan primary key -->
                            <p><a href="index.php?id=<?= bersihkan($data["id"]); ?>#contact">Edit</a></p>
                            <p><strong>Nama:</strong> <?= bersihkan($data["nama"]); ?></p>
                            <p><strong>Email:</strong> <?= bersihkan($data["email"]); ?></p>
                            <p><strong>Semester:</strong> <?= bersihkan($data["semester"]); ?></p>
                            <p><strong>Tanggal Kunjungan:</strong> <?= bersihkan($data["tanggal"]); ?></p>
                            <p><strong>Jenis Pesan:</strong> <?= bersihkan($data["jenis_pesan"]); ?></p>
                            <p><strong>Topik yang Diminati:</strong> <?= bersihkan($data["minat"]); ?></p>
                            <p><strong>Program Studi:</strong> <?= bersihkan($data["prodi"]); ?></p>
                            <p><strong>Pesan:</strong> <?= bersihkan($data["pesan"]); ?></p>
                        </section>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Keyla Melvia (2622500044) - Pemrograman Web Dasar</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>
             
