# Sistem Pendukung Keputusan Pemilihan Smartphone Gaming Terbaik (AHP–TOPSIS)

Implementasi web **Sistem Pendukung Keputusan (SPK)** pemilihan smartphone gaming terbaik menggunakan metode gabungan **Analytical Hierarchy Process (AHP)** dan **Technique for Order Preference by Similarity to Ideal Solution (TOPSIS)** berbasis **Laravel 13 + MySQL (Laragon)**.

- **Nama:** Satria Febrian Issad
- **NIM:** 242520123
- **Mata Kuliah:** Sistem Pendukung Keputusan (UAS T.A 2026/2027-1)
- **Repositori:** `https://github.com/satriyafebriyan/laravel_spk_smartphone_gaming`

---

## Fitur Utama

1. **Home:** Ringkasan 127 alternatif, 6 kriteria (5 benefit, 1 cost), nilai Consistency Ratio (CR), podium 3 terbaik, batang bobot AHP, dan alur perhitungan.
2. **Dataset (CRUD + Import/Export):**
   - Tersimpan permanen di database MySQL (`smartphones`).
   - Impor langsung dari berkas `.xlsx` (sheet `Data_Alternatif`) maupun `.csv`.
   - Muat ulang data demo penelitian (127 smartphone) atau demo mini (8 smartphone).
   - Tambah dan hapus alternatif secara manual serta unduh template & data aktif dalam CSV.
3. **Criteria (AHP Interaktif):**
   - Edit matriks perbandingan berpasangan skala Saaty 1–9 (segitiga atas otomatis mengisi kebalikan `1/a` dan tersimpan di tabel `ahp_comparisons`).
   - Perhitungan otomatis matriks normalisasi, *Priority Vector*, bobot, $\lambda_{\max}$, CI, dan CR.
4. **Methods & Learning Center (6 Tahap TOPSIS):**
   - Ringkasan teori AHP–TOPSIS dengan rumus MathML.
   - Pembelajaran interaktif 6 tahap TOPSIS (*Decision Matrix*, *Normalized Matrix*, *Weighted Matrix*, *Ideal Solutions*, *Distances*, *Preference*) dengan pemilih contoh smartphone.
5. **Results & Analisis Sensitivitas:**
   - Tabel peringkat lengkap dengan pencarian nama dan filter anggaran (harga maksimum).
   - Penggeser bobot interaktif, 17 skenario perubahan bobot (±20% per kriteria + 4 skenario ekstrem), dan **simulasi Monte Carlo 10.000 set bobot acak** (seed 42).
6. **Visualization:** 5 grafik SVG interaktif (donat bobot, radar 3 besar, batang 10 besar, sebaran harga vs AnTuTu, dan sebaran jarak $D^+$ vs $D^-$).
7. **Export Results:** Cetak / Simpan Laporan PDF dan unduh CSV hasil peringkat maupun dataset aktif.

---

## Struktur Inti Proyek

```text
app/
├── Http/Controllers/SpkController.php      # Endpoint halaman, CRUD, AHP, sensitivitas, ekspor CSV
├── Models/
│   ├── AhpComparison.php                   # Matriks perbandingan berpasangan 6x6
│   ├── AppSetting.php                      # Metadata sumber dataset aktif
│   ├── Criterion.php                       # 6 kriteria (C1–C6)
│   └── Smartphone.php                      # 127 alternatif smartphone
└── Services/
    ├── AhpService.php                      # Normalisasi, PV, bobot, lambda maks, CI, CR
    ├── DatasetImportService.php            # Parser .xlsx (Data_Alternatif) & .csv tanpa dependensi luar
    └── TopsisService.php                   # 6 tahap TOPSIS, skenario sensitivitas, & Monte Carlo 10.000x

database/
├── migrations/                             # Skema tabel criteria, ahp_comparisons, smartphones, app_settings
├── seeders/
│   ├── CriterionSeeder.php                 # Seeder 6 kriteria
│   ├── AhpComparisonSeeder.php             # Seeder matriks AHP penelitian
│   ├── SmartphoneSeeder.php                # Seeder 127 smartphone rilis 2022–2024
│   └── data/smartphones_demo.json          # Dataset dasar 127 smartphone
└── spk_smartphone_gaming.sql               # Dump SQL siap impor di phpMyAdmin / HeidiSQL

resources/views/spk/index.blade.php         # Antarmuka 10 menu (HTML/CSS/SVG/JS tanpa node_modules)
routes/web.php                              # Definisi rute web, API, dan ekspor CSV
```

---

## Hasil Verifikasi Perhitungan (Dataset Penelitian 127 Smartphone)

- **Bobot AHP:** C1 AnTuTu `34,15%`, C2 RAM `23,37%`, C3 Storage `5,21%`, C4 Baterai `12,46%`, C5 Refresh Rate `8,15%`, C6 Harga `16,66%`.
- **Uji Konsistensi:** $\lambda_{\max} = 6{,}133744$, $CI = 0{,}026749$, $RI = 1{,}24$, $CR = 0{,}021572 \le 0{,}1$ (**Konsisten**).
- **Tiga Peringkat Teratas TOPSIS:**
  1. **Xiaomi Redmi K70 Ultra 12/256** ($V = 0{,}8516$)
  2. **vivo iQOO Neo9S Pro 12/256** ($V = 0{,}8430$)
  3. **vivo iQOO 12 12/256** ($V = 0{,}8121$)
- **Sensitivitas:** Peringkat pertama tetap pada seluruh skenario ±20% dan 100,00% dari 10.000 simulasi bobot acak; pada skenario harga dominan 50%, **vivo iQOO Z9 Turbo 12/256** ($V = 0{,}8821$) naik ke peringkat 1 dan **Xiaomi Redmi K70 Ultra 12/256** turun ke peringkat 6.

---

## Cara Instalasi & Menjalankan (Laragon + MySQL)

1. **Clone repositori:**
   ```bash
   git clone https://github.com/satriyafebriyan/laravel_spk_smartphone_gaming.git
   cd laravel_spk_smartphone_gaming
   ```
2. **Instal dependensi PHP:**
   ```bash
   composer install
   ```
3. **Salin konfigurasi environment & buat app key:**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
4. **Siapkan database MySQL di Laragon (phpMyAdmin / HeidiSQL):**
   - Aktifkan MySQL di Laragon.
   - Buat database bernama `spk_smartphone_gaming` (atau impor langsung file `database/spk_smartphone_gaming.sql` lewat phpMyAdmin / HeidiSQL).
   - Pastikan `.env` sesuai konfigurasi Laragon:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=spk_smartphone_gaming
     DB_USERNAME=root
     DB_PASSWORD=
     ```
5. **Jalankan migrasi & seeder (bila belum impor `.sql`):**
   ```bash
   php artisan migrate --seed
   ```
6. **Jalankan aplikasi:**
   ```bash
   php artisan serve
   ```
   Buka di browser: `http://127.0.0.1:8000`
