# Dokumentasi Pertemuan 7: Pemrosesan Formulir dengan PHP, Validasi Sisi Peladen, dan PRG

- **Nama**: Keyla Melvia
- **NIM**: 2622500044
- **Kelas**: SI1J
- **Program Studi**: Sistem Informasi (SI)
- **Tahun Akademik**: 2026/2027 (Gasal)

---

## Catatan Pengujian Pertemuan 7

### Pengujian Penerimaan Parameter GET (bagian C.3)
1. **Pengujian URL dengan Parameter `nama`:**
   - Mengakses alamat: `http://localhost/2622500044-PWD-SI1J-26271O/pertemuan-07/?nama=Keyla%20Melvia`[span_5](start_span)[span_5](end_span)
   - **Hasil Aktual:**Halaman berhasil membaca Parameter GET dan menampilkan pesan `"Nama yang diterima: Keyla Melvia"` di bagian atas halaman dengan aman menggunakan `htmlspecialchars()`[span_6](start_span)[span_6](end_span).

2. **Pengujian Tanpa Parameter:**
   - Mengakses alamat `http://localhost/2622500044-PWD-SI1J-26271O/pertemuan-07/` tanpa parameter `nama`[span_7](start_span)[span_7](end_span).
   - **Hasil Aktual:**Kode PHP berjalan aman dengan fungsi `isset()`, tidak ada nilai nama yang ditampilkan, dan tidak menimbulkan error/peringatan PHP[span_8](star_span)[span_8](end_span).