# Pertemuan 11 - Koneksi PHP ke MySQL dan Operasi READ (SELECT)

## Identitas Mahasiswa
- **Nama:** Keyla Melvia
- **NIM:** 2622500044
- **Kelas:** SI1J

## Deskripsi Tugas
Pada Pertemuan 11, aplikasi web portofolio dan kontak dikembangkan untuk terhubung ke basis data MySQL menggunakan ekstensi MySQLi dan menampilkan data kontak secara dinamis dari tabel basis data ke halaman web.

## Struktur Berkas (`pertemuan-11/`)
- `koneksi.php` — Konfigurasi koneksi PHP ke basis data MySQL (`db-pwd-2622500044`).
- `index.php` — Halaman utama yang mengambil data dari tabel `tbl_kontak_2622500044` menggunakan kueri `SELECT` dan menampilkannya dengan perulangan `foreach`.
- `fungsi.php` — Kumpulan fungsi bantuan termasuk sanitasi output (`bersihkan()`).
- `style.css` — Lembar gaya tampilan halaman web.
- `script.js` — Skrip validasi formulir sisi klien.
- `db-pwd-2622500044.sql` — Berkas ekspor struktur dan data basis data MySQL.
- `img/` — Folder aset gambar profil.

## Hasil Implementasi
1. **Basis Data & Tabel:** Berhasil membuat basis data `db-pwd-2622500044` dan tabel `tbl_kontak_2622500044` melalui HeidiSQL serta mengisikan data awal.
2. **Koneksi PHP-MySQL:** Berhasil menghubungkan PHP dengan MySQL melalui `koneksi.php` menggunakan `mysqli_connect()`.
3. **Operasi READ (`SELECT`):** Berhasil mengambil seluruh baris data menggunakan `mysqli_query()` dan `mysqli_fetch_assoc()`, lalu menampilkannya ke halaman web dengan perulangan `foreach` dan sanitasi `bersihkan()`.