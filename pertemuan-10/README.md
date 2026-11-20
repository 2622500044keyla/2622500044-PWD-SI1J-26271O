# Pertemuan 10 - Analisis Kebutuhan Data dan Dasar MySQL Satu Tabel

- **Nama:** Keyla Melvia
- **NIM:** 2622500044
- **Program Studi:** Sistem Informasi
- **Mata Kuliah:** Pemrograman Web Dasar (IS205)
- **Repositori GitHub:** https://github.com/2622500044keyla/2622500044-PWD-SI1J-26271O

## 1. Persiapan Pengembangan dan Lingkungan MySQL (Bagian B)
- Menyalin seluruh artefak dari `pertemuan-09\` (`index.php`, `fungsi.php`, `script.js`, `style.css`, dan `img\foto-profil.jpg`) ke dalam direktori `pertemuan-10\` sebagai baseline.
- Menjalankan layanan Apache dan MySQL melalui Laragon.
- Memastikan aplikasi `pertemuan-10` dapat dijalankan melalui `localhost` dan `phpMyAdmin` dapat dibuka melalui `http://localhost/phpmyadmin/`.

## 2. Analisis Kebutuhan Data Formulir Kontak (Bagian C)
Berdasarkan formulir Kontak pada `pertemuan-10\index.php`, terdapat 8 data input yang dianalisis untuk disimpan ke dalam basis data (informasi profil statis tidak dimasukkan):
1. `nama` (Input: Text) — Nama lengkap
2. `email` (Input: Email) — Alamat email
3. `semester` (Input: Number) — Nomor semester
4. `tanggal` (Input: Date) — Tanggal kunjungan
5. `jenis_pesan` (Input: Radio) — Jenis pesan (`pertanyaan` atau `saran`)
6. `minat[]` (Input: Checkbox) — Topik yang diminati (`HTML`, `CSS`). Jika dipilih lebih dari satu, disimpan dalam satu kolom `minat` sebagai teks yang dipisahkan tanda koma (`HTML, CSS`)
7. `prodi` (Input: Select) — Program studi (`SI` atau `TI`)
8. `pesan` (Input: Textarea) — Isi pesan

## 3. Rancangan Struktur Tabel MySQL (Bagian D)
- **Nama Basis Data:** `db_pwd_2622500044`
- **Nama Tabel:** `tbl_kontak_2622500044`

Tabel memiliki 9 atribut (1 kunci utama `id` + 8 atribut dari formulir Kontak):
| No. | Atribut | Tipe Data | Ketentuan |
| :--- | :--- | :--- | :--- |
| 1 | `id` | `INT` | `PRIMARY KEY`, `AUTO_INCREMENT` |
| 2 | `nama` | `VARCHAR(50)` | - |
| 3 | `email` | `VARCHAR(255)` | - |
| 4 | `semester` | `TINYINT` | - |
| 5 | `tanggal` | `DATE` | - |
| 6 | `jenis_pesan` | `VARCHAR(20)` | - |
| 7 | `minat` | `VARCHAR(50)` | - |
| 8 | `prodi` | `VARCHAR(2)` | - |
| 9 | `pesan` | `VARCHAR(300)` | - |

## 4. Pembuatan Basis Data, Pemasukan Data Awal, dan Ekspor SQL (Bagian E – G)
- **Pembuatan & Pemeriksaan Tabel:** Basis data `db_pwd_2622500044` dan tabel `tbl_kontak_2622500044` telah dibuat melalui phpMyAdmin dan diperiksa kesesuaian 9 kolomnya menggunakan tab *Structure* serta perintah `DESCRIBE tbl_kontak_2622500044;`.
- **Pemasukan & Pemeriksaan Data Awal:** Data awal berhasil dimasukkan menggunakan fasilitas *Insert* dan perintah SQL `INSERT INTO`. Hasil penyimpanan telah diperiksa melalui tab *Browse* dan nilai `id` terisi otomatis oleh `AUTO_INCREMENT`.
- **Ekspor Basis Data:** Basis data `db_pwd_2622500044` telah diekspor menggunakan pengaturan **Export method: Quick** dan **Format: SQL** menjadi berkas `pertemuan-10\db_pwd_2622500044.sql`. Berkas SQL telah diperiksa melalui VS Code dan memuat perintah `CREATE TABLE` serta `INSERT INTO` secara lengkap.