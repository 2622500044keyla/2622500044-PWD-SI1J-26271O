# Pertemuan 12 - CRUD CREATE dengan MySQLi Prepared Statement

## Identitas Mahasiswa
- **Nama:** Keyla Melvia
- **NIM:** 2622500044
- **Kelas:** SI1J
- **Mata Kuliah:** Pemrograman Web Dasar (IS205)

---

## 1. Persiapan Baseline & Lingkungan Pengembangan
- Menyalin seluruh berkas dari direktori `pertemuan-11/` ke `pertemuan-12/` (`index.php`, `fungsi.php`, `koneksi.php`, `script.js`, `style.css`, `db-pwd-2622500044.sql`, dan folder `img/`) tanpa mengubah artefak P11.
- Memastikan layanan Apache dan MySQL aktif melalui Laragon serta basis data `db-pwd-2622500044` dan tabel `tbl_kontak_2622500044` (9 atribut dengan `Id` sebagai `PRIMARY KEY` dan `AUTO_INCREMENT`) tersedia.

## 2. Pemrosesan Formulir, Normalisasi, dan Validasi Sisi Peladen
- Mengaktifkan sesi dengan `session_start()` pada bagian awal `pertemuan-12/index.php` sebelum keluaran HTML.
- Memeriksa pengiriman formulir menggunakan `$_SERVER["REQUEST_METHOD"] === "POST"` dan menormalisasi masukan menggunakan `is_string()` serta `trim()`.
- Menerapkan validasi sisi peladen untuk seluruh bidang masukan:
  - **Nama:** panjang 3 hingga 50 karakter.
  - **Email:** format email valid melalui `filter_var(..., FILTER_VALIDATE_EMAIL)`.
  - **Semester:** bilangan bulat dalam rentang 1 hingga 14 melalui `filter_var(..., FILTER_VALIDATE_INT)`.
  - **Tanggal:** format `YYYY-MM-DD` dan tanggal kalender valid menggunakan `checkdate()`.
  - **Jenis Pesan:** hanya menerima `pertanyaan` atau `saran`.
  - **Minat (Checkbox):** memastikan minimal satu pilihan (`HTML` atau `CSS`) dipilih, lalu digabungkan menjadi string dengan `implode(", ", $minatValid)`.
  - **Program Studi:** hanya menerima `SI` atau `TI`.
  - **Pesan:** wajib diisi dan maksimal 300 karakter.

## 3. Penyimpanan Data dengan MySQLi Prepared Statement
- Menyusun kueri `INSERT INTO tbl_kontak_2622500044 (Nama, Email, Semester, tanggal, jenis_pesan, minat, prodi, pesan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)` dengan 8 placeholder (`?`).
- Menggunakan `mysqli_prepare()`, mengikat parameter sesuai tipe data (`"ssisssss"`) dengan `mysqli_stmt_bind_param()`, mengeksekusi dengan `mysqli_stmt_execute()`, dan menutup statement dengan `mysqli_stmt_close()`.

## 4. Pola PRG, Flash Message, dan Old Input
- Menerapkan pola **Post-Redirect-Get (PRG)** menggunakan `header("Location: index.php#contact"); exit;` agar pemuatan ulang halaman tidak mengirim ulang data `POST`.
- Menampilkan pesan umpan balik sementara (*flash message*) keberhasilan (`.form-feedback-success`) maupun daftar kesalahan (`.form-feedback-error`) dari `$_SESSION`, lalu menghapusnya menggunakan `unset()`.
- Mempertahankan isian formulir sebelumnya (*old input*) apabila terjadi kesalahan validasi atau penyimpanan, serta mengamankan keluaran HTML menggunakan `htmlspecialchars(..., ENT_QUOTES, "UTF-8")`.

## 5. Pengujian Aplikasi & Hasil Aktual
- **Pengujian Akses Halaman Awal (GET):** Halaman `http://localhost/pwd/2622500044-PWD-SI1J-26271O/pertemuan-12/` terbuka normal tanpa menjalankan pemrosesan `POST` dan menampilkan data kontak dari basis data.
- **Pengujian Penyimpanan Data Valid (CREATE):** Mengisi seluruh kolom formulir dengan data valid dan menekan tombol **Kirim**. Halaman dialihkan ke `#contact`, menampilkan pesan hijau *"Data berhasil disimpan ke database."*, dan record baru langsung tampil di bagian **Data Kontak dari Basis Data** serta tersimpan di tabel `tbl_kontak_2622500044`.
- **Pengujian Reload Halaman (PRG):** Setelah memuat ulang halaman (`F5`), browser tidak menampilkan dialog pengiriman ulang formulir dan data tidak tersimpan ganda.
- **Pengujian Validasi Sisi Peladen & Old Input:** Mengubah sementara atribut `data-validation="contact"` menjadi `data-validation="nonaktif"` untuk menguji masukan tidak valid di PHP; sistem menampilkan daftar pesan kesalahan merah dan mempertahankan isian lama (*old input*) di formulir. Atribut dikembalikan ke `data-validation="contact"` setelah pengujian selesai.