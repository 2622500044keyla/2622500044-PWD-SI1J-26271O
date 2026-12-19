<?php
session_start();
require_once "fungsi.php";
require_once "koneksi.php";

// READ: mengambil data kontak yang sudah tersimpan.
$sql = "SELECT * FROM tbl_kontak_nim ORDER BY id DESC";
$hasil = mysqli_query($koneksi, $sql);

if (!$hasil) {
    die("Kueri SELECT gagal dijalankan.");
}

$dataKontak = [];
while ($baris = mysqli_fetch_assoc($hasil)) {
    $dataKontak[] = $baris;
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Mengambil dan menormalisasi data teks.
    $nama = is_string($_POST["nama"] ?? null) ? trim($_POST["nama"]) : "";
    $email = is_string($_POST["email"] ?? null) ? trim($_POST["email"]) : "";
    $semesterForm = is_string($_POST["semester"] ?? null) ? trim($_POST["semester"]) : "";
    $tanggal = is_string($_POST["tanggal"] ?? null) ? trim($_POST["tanggal"]) : "";
    $jenisPesan = is_string($_POST["jenis_pesan"] ?? null) ? trim($_POST["jenis_pesan"]) : "";
    $prodi = is_string($_POST["prodi"] ?? null) ? trim($_POST["prodi"]) : "";
    $pesan = is_string($_POST["pesan"] ?? null) ? trim($_POST["pesan"]) : "";

    // Mengambil dan memeriksa checkbox.
    $minatInput = $_POST["minat"] ?? [];
    $minatValid = [];

    if (is_array($minatInput)) {
        foreach ($minatInput as $pilihan) {
            if (is_string($pilihan) && in_array($pilihan, ["HTML", "CSS"], true)) {
                $minatValid[] = $pilihan;
            }
        }
    }

    // Validasi sisi peladen.
    if (strlen($nama) < 3 || strlen($nama) > 50) {
        $errors[] = "Nama harus diisi 3 sampai 50 karakter.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Alamat email tidak valid.";
    }

    $semesterValid = filter_var($semesterForm, FILTER_VALIDATE_INT);

    if ($semesterValid === false || $semesterValid < 1 || $semesterValid > 14) {
        $errors[] = "Semester harus berupa angka 1 sampai 14.";
    }

    $tanggalValid = false;

    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
        $bagianTanggal = explode("-", $tanggal);

        $tanggalValid = checkdate(
            (int)$bagianTanggal[1],
            (int)$bagianTanggal[2],
            (int)$bagianTanggal[0]
        );
    }

    if (!$tanggalValid) {
        $errors[] = "Tanggal kunjungan tidak valid.";
    }

    if (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) {
        $errors[] = "Jenis pesan tidak valid.";
    }

    if (count($minatValid) === 0) {
        $errors[] = "Pilih minimal satu topik yang diminati.";
    }

    if (!in_array($prodi, ["SI", "TI"], true)) {
        $errors[] = "Program studi tidak valid.";
    }

    if ($pesan === "" || strlen($pesan) > 300) {
        $errors[] = "Pesan harus diisi dan maksimal 300 karakter.";
    }

    // Menyimpan nilai lama agar formulir tidak kosong saat gagal.
    $oldInput = [
        "nama" => $nama,
        "email" => $email,
        "semester" => $semesterForm,
        "tanggal" => $tanggal,
        "jenis_pesan" => $jenisPesan,
        "minat" => $minatValid,
        "prodi" => $prodi,
        "pesan" => $pesan
    ];

    if (count($errors) > 0) {
        $_SESSION["form_errors"] = $errors;
        $_SESSION["old_input"] = $oldInput;
        unset($_SESSION["status_validasi"]);

    } else {
        $minat = implode(", ", $minatValid);

        // CREATE: prepared statement untuk menyimpan data.
        $sqlInsert = "INSERT INTO tbl_kontak_nim
            (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($koneksi, $sqlInsert);

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "ssisssss",
                $nama,
                $email,
                $semesterValid,
                $tanggal,
                $jenisPesan,
                $minat,
                $prodi,
                $pesan
            );

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION["status_validasi"] = "Data berhasil disimpan ke database.";
                unset($_SESSION["form_errors"], $_SESSION["old_input"]);

            } else {
                $_SESSION["form_errors"] = ["Data gagal disimpan ke database."];
                $_SESSION["old_input"] = $oldInput;
                unset($_SESSION["status_validasi"]);
            }

            mysqli_stmt_close($stmt);

        } else {
            $_SESSION["form_errors"] = ["Kueri penyimpanan data gagal disiapkan."];
            $_SESSION["old_input"] = $oldInput;
            unset($_SESSION["status_validasi"]);
        }
    }

    // PRG: alihkan POST ke GET agar formulir tidak terkirim ulang saat refresh.
    header("Location: index.php#contact");
    exit;
}

// Mengambil flash message dan old input setelah redirect.
$errors = $_SESSION["form_errors"] ?? [];
$statusValidasi = $_SESSION["status_validasi"] ?? "";
$oldInput = $_SESSION["old_input"] ?? [];

unset(
    $_SESSION["form_errors"],
    $_SESSION["status_validasi"],
    $_SESSION["old_input"]
);

// Identitas mahasiswa.
$namaMahasiswa = "Keyla Melvia";
$nim = "2622500044";
$programStudi = "Sistem Informasi";
$github = "https://github.com/2622500044keyla/2622500044-PWD-SI1J-26271O";
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="header-top">
        <h1>Profil Mahasiswa</h1>

        <button class="nav-toggle" id="navToggle" type="button"
            aria-label="Buka navigasi"
            aria-controls="navMenu"
            aria-expanded="false">&#9776;</button>
    </div>

    <nav>
        <ul id="navMenu">
            <li><a href="#home">Beranda</a></li>
            <li><a href="#about">Tentang</a></li>
            <li><a href="#contact">Kontak</a></li>
        </ul>
    </nav>
</header>

<main>

    <!-- BAGIAN BERANDA -->
    <section id="home">
        <h2>Selamat Datang</h2>

        <p>
            Halo, saya <?= tebal($namaMahasiswa); ?>.
            Selamat datang di halaman profil saya.
        </p>

        <img src="img/foto-profil.jpg" alt="Foto profil mahasiswa">
    </section>

    <!-- BAGIAN TENTANG -->
    <section id="about">
        <h2>Tentang Saya</h2>

        <p>Nama: <?= bersihkan($namaMahasiswa); ?></p>
        <p>NIM: <?= bersihkan($nim); ?></p>
        <p>Program Studi: <?= bersihkan($programStudi); ?></p>

        <p>
            GitHub:
            <a href="<?= bersihkan($github); ?>"
                target="_blank"
                rel="noopener noreferrer">
                Repository PWD Keyla Melvia
            </a>
        </p>

        <h3>Teknologi Web yang Dipelajari</h3>

        <ul>
            <?php foreach (["HTML", "CSS", "JavaScript", "PHP", "MySQL"] as $teknologi): ?>
                <li><?= bersihkan($teknologi); ?></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <!-- BAGIAN KONTAK -->
    <section id="contact">
        <h2>Kontak</h2>

        <?php if (count($errors) > 0): ?>

            <ul class="form-feedback-error">
                <?php foreach ($errors as $error): ?>
                    <li><?= bersihkan($error); ?></li>
                <?php endforeach; ?>
            </ul>

        <?php elseif ($statusValidasi !== ""): ?>

            <p class="form-feedback-success">
                <?= bersihkan($statusValidasi); ?>
            </p>

        <?php endif; ?>

        <form id="contactForm"
            data-validation="contact"
            action="index.php"
            method="post"
            novalidate>

            <p class="form-feedback" data-form-feedback aria-live="polite"></p>

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>

                <input class="input-form"
                    type="text"
                    id="nama"
                    name="nama"
                    minlength="3"
                    maxlength="50"
                    required
                    value="<?= htmlspecialchars($oldInput["nama"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
            </div>

            <div class="form-group">
                <label for="email">Email</label>

                <input class="input-form"
                    type="email"
                    id="email"
                    name="email"
                    required
                    value="<?= htmlspecialchars($oldInput["email"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
            </div>

            <div class="form-group">
                <label for="semester">Semester</label>

                <input class="input-form"
                    type="number"
                    id="semester"
                    name="semester"
                    min="1"
                    max="14"
                    required
                    value="<?= htmlspecialchars($oldInput["semester"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
            </div>

            <div class="form-group">
                <label for="tanggal">Tanggal Kunjungan</label>

                <input class="input-form"
                    type="date"
                    id="tanggal"
                    name="tanggal"
                    required
                    value="<?= htmlspecialchars($oldInput["tanggal"] ?? "", ENT_QUOTES, "UTF-8"); ?>">
            </div>

            <div class="form-group">
                <p>Jenis Pesan</p>

                <input type="radio"
                    id="pertanyaan"
                    name="jenis_pesan"
                    value="pertanyaan"
                    <?= ($oldInput["jenis_pesan"] ?? "") === "pertanyaan" ? "checked" : ""; ?>>

                <label for="pertanyaan">Pertanyaan</label>

                <input type="radio"
                    id="saran"
                    name="jenis_pesan"
                    value="saran"
                    <?= ($oldInput["jenis_pesan"] ?? "") === "saran" ? "checked" : ""; ?>>

                <label for="saran">Saran</label>
            </div>

            <div class="form-group">
                <p>Topik yang Diminati</p>

                <input type="checkbox"
                    id="minat-html"
                    name="minat[]"
                    value="HTML"
                    <?= in_array("HTML", $oldInput["minat"] ?? [], true) ? "checked" : ""; ?>>

                <label for="minat-html">HTML</label>

                <input type="checkbox"
                    id="minat-css"
                    name="minat[]"
                    value="CSS"
                    <?= in_array("CSS", $oldInput["minat"] ?? [], true) ? "checked" : ""; ?>>

                <label for="minat-css">CSS</label>
            </div>

            <div class="form-group">
                <label for="prodi">Program Studi</label>

                <select class="input-form" id="prodi" name="prodi" required>
                    <option value="">-- Pilih Program Studi --</option>

                    <option value="SI"
                        <?= ($oldInput["prodi"] ?? "") === "SI" ? "selected" : ""; ?>>
                        Sistem Informasi
                    </option>

                    <option value="TI"
                        <?= ($oldInput["prodi"] ?? "") === "TI" ? "selected" : ""; ?>>
                        Teknik Informatika
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="pesan">Pesan</label>

                <textarea class="input-form"
                    id="pesan"
                    name="pesan"
                    maxlength="300"
                    required><?= htmlspecialchars($oldInput["pesan"] ?? "", ENT_QUOTES, "UTF-8"); ?></textarea>
            </div>

            <button type="submit">Kirim</button>
            <button type="reset">Batal</button>

        </form>

        <!-- MENAMPILKAN DATA DARI DATABASE -->
        <article id="hasilKontak" class="submission-result" aria-live="polite">

            <h3>Data Kontak dari Basis Data</h3>

            <?php if (count($dataKontak) > 0): ?>

                <?php foreach ($dataKontak as $data): ?>

                    <section class="contact-record">

                        <p>
                            <strong>ID:</strong>
                            <?= bersihkan($data["id"]); ?>
                        </p>

                        <p>
                            <strong>Nama:</strong>
                            <?= bersihkan($data["nama"]); ?>
                        </p>

                        <p>
                            <strong>Email:</strong>
                            <?= bersihkan($data["email"]); ?>
                        </p>

                        <p>
                            <strong>Semester:</strong>
                            <?= bersihkan($data["semester"]); ?>
                        </p>

                        <p>
                            <strong>Tanggal Kunjungan:</strong>
                            <?= bersihkan($data["tanggal"]); ?>
                        </p>

                        <p>
                            <strong>Jenis Pesan:</strong>
                            <?= bersihkan($data["jenis_pesan"]); ?>
                        </p>

                        <p>
                            <strong>Topik:</strong>
                            <?= bersihkan($data["minat"]); ?>
                        </p>

                        <p>
                            <strong>Program Studi:</strong>
                            <?= bersihkan($data["prodi"]); ?>
                        </p>

                        <p>
                            <strong>Pesan:</strong>
                            <?= nl2br(bersihkan($data["pesan"])); ?>
                        </p>

                    </section>

                <?php endforeach; ?>

            <?php else: ?>

                <p>Belum ada data kontak yang tersimpan.</p>

            <?php endif; ?>

        </article>

    </section>

</main>

<footer>
    <p>
        &copy; <?= date("Y"); ?>
        <?= bersihkan($namaMahasiswa); ?>
        [<?= bersihkan($nim); ?>]
    </p>
</footer>

<script src="script.js"></script>

</body>
</html>