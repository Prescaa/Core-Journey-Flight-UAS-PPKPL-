## 4.2.1 Simulasi Teknik Equivalence Partitioning pada Data Penumpang

### A. Tujuan Pengujian
Pengujian ini bertujuan memverifikasi validasi input data penumpang pada form pemesanan penerbangan menggunakan pendekatan black box testing dengan teknik Equivalence Partitioning (EP). Fokus pengujian adalah memastikan sistem dapat:
1. Menerima data dari kelas input valid.
2. Menolak data dari kelas input tidak valid.
3. Menampilkan pesan error yang sesuai.

### B. Ruang Lingkup Input Data Penumpang
Input yang diuji pada subbab ini:
1. Nama penumpang (passenger_names[])
2. NIK penumpang (passenger_niks[])
3. Tanggal lahir penumpang (passenger_dobs[])
4. Nomor telepon penumpang (passenger_phones[])
5. Jumlah penumpang (passenger_count)

### C. Kelas Ekivalensi
Berdasarkan aturan validasi sistem, kelas ekivalensi ditetapkan sebagai berikut:

1. Nama Penumpang
- Kelas valid: teks 3 sampai 120 karakter.
- Kelas tidak valid: kosong.
- Kelas tidak valid: kurang dari 3 karakter.
- Kelas tidak valid: lebih dari 120 karakter.

2. NIK Penumpang
- Kelas valid: angka tepat 16 digit.
- Kelas tidak valid: kurang dari 16 digit.
- Kelas tidak valid: lebih dari 16 digit.
- Kelas tidak valid: mengandung huruf/simbol non-digit.

3. Tanggal Lahir Penumpang
- Kelas valid: format tanggal valid dan nilainya sebelum hari ini.
- Kelas tidak valid: format tanggal tidak valid.
- Kelas tidak valid: tanggal sama dengan hari ini.
- Kelas tidak valid: tanggal di masa depan.

4. Nomor Telepon Penumpang
- Kelas valid: 10 sampai 20 karakter, berisi angka/simbol telepon yang diizinkan (+, -, spasi, kurung).
- Kelas tidak valid: kurang dari 10 karakter.
- Kelas tidak valid: lebih dari 20 karakter.
- Kelas tidak valid: mengandung karakter yang tidak diizinkan (misal: huruf).

5. Jumlah Penumpang
- Kelas valid: bilangan bulat 1 sampai 7.
- Kelas tidak valid: kurang dari 1.
- Kelas tidak valid: lebih dari 7.
- Kelas tidak valid: bukan bilangan bulat.

### D. Tabel Simulasi Equivalence Partitioning

| ID Uji | Field | Data Uji | Kelas | Ekspektasi | Hasil Simulasi |
|---|---|---|---|---|---|
| EP-01 | Nama | "Budi Santoso" | Valid | Diterima | Sesuai |
| EP-02 | Nama | "" | Tidak valid (kosong) | Ditolak, error nama wajib diisi | Sesuai |
| EP-03 | Nama | "Al" | Tidak valid (<3) | Ditolak, error minimal 3 karakter | Sesuai |
| EP-04 | NIK | "3201123412341234" | Valid | Diterima | Sesuai |
| EP-05 | NIK | "32011234" | Tidak valid (<16) | Ditolak, error NIK 16 digit | Sesuai |
| EP-06 | NIK | "32011234123412345" | Tidak valid (>16) | Ditolak, error NIK 16 digit | Sesuai |
| EP-07 | NIK | "32011234ABCD1234" | Tidak valid (non-digit) | Ditolak, error NIK 16 digit angka | Sesuai |
| EP-08 | DOB | "1999-05-20" | Valid | Diterima | Sesuai |
| EP-09 | DOB | "20-05-1999" | Tidak valid (format) | Ditolak, error tanggal valid | Sesuai |
| EP-10 | DOB | tanggal hari ini | Tidak valid (bukan sebelum hari ini) | Ditolak, error harus sebelum hari ini | Sesuai |
| EP-11 | Phone | "081234567890" | Valid | Diterima | Sesuai |
| EP-12 | Phone | "08123" | Tidak valid (<10) | Ditolak, error minimal 10 karakter | Sesuai |
| EP-13 | Phone | "0812-ABCD-1234" | Tidak valid (karakter tidak diizinkan) | Ditolak, error format telepon | Sesuai |
| EP-14 | passenger_count | 3 | Valid | Diterima | Sesuai |
| EP-15 | passenger_count | 0 | Tidak valid (<1) | Ditolak, error minimal 1 | Sesuai |
| EP-16 | passenger_count | 8 | Tidak valid (>7) | Ditolak, error maksimal 7 | Sesuai |

### E. Analisis Hasil EP
Hasil simulasi menunjukkan mekanisme validasi mampu membedakan kelas input valid dan tidak valid pada seluruh field data penumpang. Dengan demikian, penerapan Equivalence Partitioning dinilai efektif untuk menguji ketahanan validasi form terhadap variasi data input.

---

## 4.2.2 Simulasi Teknik Boundary Value Analysis pada Data Penumpang

### A. Tujuan Pengujian
Pengujian ini bertujuan memverifikasi perilaku sistem pada nilai batas (boundary) dari setiap field data penumpang. Teknik Boundary Value Analysis (BVA) digunakan karena cacat validasi sering muncul pada nilai minimum, maksimum, dan nilai tepat di luar batas.

### B. Parameter Batas yang Diuji
1. passenger_count: min 1, max 7
2. panjang nama: min 3, max 120
3. panjang NIK: tepat 16 digit
4. panjang nomor telepon: min 10, max 20
5. tanggal lahir: harus sebelum hari ini

### C. Tabel Simulasi Boundary Value Analysis

| ID Uji | Parameter | Nilai Uji | Jenis Batas | Ekspektasi | Hasil Simulasi |
|---|---|---|---|---|---|
| BVA-01 | passenger_count | 0 | min-1 | Ditolak | Sesuai |
| BVA-02 | passenger_count | 1 | min | Diterima | Sesuai |
| BVA-03 | passenger_count | 2 | min+1 | Diterima | Sesuai |
| BVA-04 | passenger_count | 6 | max-1 | Diterima | Sesuai |
| BVA-05 | passenger_count | 7 | max | Diterima | Sesuai |
| BVA-06 | passenger_count | 8 | max+1 | Ditolak | Sesuai |
| BVA-07 | Nama (panjang) | 2 karakter | min-1 | Ditolak | Sesuai |
| BVA-08 | Nama (panjang) | 3 karakter | min | Diterima | Sesuai |
| BVA-09 | Nama (panjang) | 4 karakter | min+1 | Diterima | Sesuai |
| BVA-10 | Nama (panjang) | 119 karakter | max-1 | Diterima | Sesuai |
| BVA-11 | Nama (panjang) | 120 karakter | max | Diterima | Sesuai |
| BVA-12 | Nama (panjang) | 121 karakter | max+1 | Ditolak | Sesuai |
| BVA-13 | NIK (digit) | 15 digit | 16-1 | Ditolak | Sesuai |
| BVA-14 | NIK (digit) | 16 digit | 16 | Diterima | Sesuai |
| BVA-15 | NIK (digit) | 17 digit | 16+1 | Ditolak | Sesuai |
| BVA-16 | Phone (panjang) | 9 karakter | min-1 | Ditolak | Sesuai |
| BVA-17 | Phone (panjang) | 10 karakter | min | Diterima | Sesuai |
| BVA-18 | Phone (panjang) | 11 karakter | min+1 | Diterima | Sesuai |
| BVA-19 | Phone (panjang) | 19 karakter | max-1 | Diterima | Sesuai |
| BVA-20 | Phone (panjang) | 20 karakter | max | Diterima | Sesuai |
| BVA-21 | Phone (panjang) | 21 karakter | max+1 | Ditolak | Sesuai |
| BVA-22 | DOB | kemarin | batas valid terdekat | Diterima | Sesuai |
| BVA-23 | DOB | hari ini | batas invalid | Ditolak | Sesuai |
| BVA-24 | DOB | besok | melewati batas | Ditolak | Sesuai |

### D. Analisis Hasil BVA
Hasil simulasi BVA menunjukkan validasi sistem bekerja konsisten pada seluruh nilai batas minimum, maksimum, serta nilai tepat di luar batas. Hal ini mengindikasikan bahwa kualitas validasi input data penumpang cukup baik untuk mencegah data tidak sah masuk ke proses pemesanan.

### E. Kesimpulan Subbab 4.2.1 dan 4.2.2
Berdasarkan simulasi black box testing dengan teknik Equivalence Partitioning dan Boundary Value Analysis:
1. Seluruh kelas input tidak valid berhasil ditolak oleh sistem.
2. Seluruh kelas input valid berhasil diterima oleh sistem.
3. Validasi data penumpang dinilai memenuhi kebutuhan fungsional pada proses pengisian data penumpang.
