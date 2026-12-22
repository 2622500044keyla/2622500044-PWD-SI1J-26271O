# pertemuan 13 (P13) - CRUD - UPDATE I: Pemilih Data dan Formulir Edit

# B.1 pemeriksaan artefak baseline P12
- **Direktori sumber:** 'pertemuan-12/'
- **Status aplikasi:** Dapat dijalankan
- **Tampilan profil dan navigasi:** Berfungsi
- **Formulir kontak:** Dapat ditampilkan
- **Fitur READ:** Data kontak berhasil ditampilkan
- **Fitur CREATE:** Data kontak baru berhasil disimpan
- **Catatan hasil pemeriksaan:** Aplikasi P12 dapat dijalankan melalui localhost. Data kontak dari tabel 'tbl_kontak_2622500044' berhasil ditampilkan. Formulir tambah juga digunakan untuk menyimpan data kontak baru.
- **Status pemeriksaan:** Berhasil
- **Catatan kendala:**Tidak ada

---

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan
- **Lokasi direktori proyek:** `C:\laragon\www\pwd\2622500044-PWD-SI1J-26271O\pertemuan-13\` 
- **Hasil pemeriksaan struktur direktori:**
  - `index.php`: Sesuai
  - `fungsi.php`: Tersedia
  - `koneksi.php`: Tersedia
  - `script.js`: Tersedia
  - `style.css`: Tersedia
  - `README.md`: Tersedia
  - `db_pwd_NIM.sql`: Tersedia
  - Direktori `img/` dan berkas `foto-profil.jpg`: Tersedia
- **Hasil pemeriksaan layanan:**
  - Apache: Berjalan
  - MySQL: Berjalan
- **Alamat aplikasi P13:** `http://localhost/pwd/2622500044-PWD-SI1J-26271O/pertemuan-13/` 
- **Hasil pengujian aplikasi:**
  - Halaman utama: Dapat diakses
  - Tampilan profil dan navigasi: Sesuai
  - Formulir Kontak: Dapat ditampilkan
  - Penyajian data kontak: Data berhasil ditampilkan
- **Catatan hasil pemeriksaan:**
  Seluruh struktur berkas pada direktori `pertemuan-13/` sudah sesuai dengan salinan P12, layanan Apache dan MySQL berjalan normal di Laragon, serta aplikasi P13 dapat diakses melalui localhost dan menampilkan data kontak dengan baik.
- **Status pemeriksaan:** Berhasil
- **Catatan kendala:** Tidak ada

---

## B.3 Pemeriksaan Basis Data dan Tabel Kontak
- **Nama basis data:** `db_pwd_2622500044`
- **Nama tabel:** `tbl_kontak_2622500044`
- **Atribut primary key:** `id`
- **Tipe data id:** `INT`
- **AUTO_INCREMENT:** Ya
- **Jumlah record saat pemeriksaan:** **5** 
- **Record yang tersedia untuk pengujian:** **ID 1, 2, 3, 4, 5** 
- **Hasil pemeriksaan:**
  - Basis data tersedia: Ya
  - Tabel kontak tersedia: Ya
  - Primary key dan AUTO_INCREMENT sesuai: Ya
  - Record kontak tersedia: Ya
- **Catatan:** Tidak ada kendala, tabel dan data uji tersedia di phpMyAdmin.

---