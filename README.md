# UMKM Analyzer — ANP + MOORA

Aplikasi web untuk menentukan jenis dan lokasi usaha UMKM menggunakan metode **Analytic Network Process (ANP)** dan **Multi-Objective Optimization on the basis of Ratio Analysis (MOORA)**, dibangun dengan Laravel + Python.

---

## Persyaratan Sistem

| Software | Versi Minimum |
|----------|--------------|
| PHP | 8.1+ |
| Composer | 2.x |
| MySQL | 5.7+ / 8.x |
| Python | 3.8+ |
| Node.js | 18+ |

### Python Libraries yang dibutuhkan
```bash
pip install numpy
```

---

## Instalasi

### 1. Clone / Extract Project
Extract folder project ke direktori yang diinginkan.

### 2. Install Dependencies PHP
```bash
composer install
```

### 3. Install Dependencies Node
```bash
npm install
npm run build
```

### 4. Konfigurasi Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env`, sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=umkm_analyzer
DB_USERNAME=root
DB_PASSWORD=
```

Jika Python tidak tersedia di PATH sebagai `python3`, tambahkan:
```env
PYTHON_BIN=python
```

### 5. Buat Database
Buat database baru di MySQL/phpMyAdmin:
```sql
CREATE DATABASE umkm_analyzer;
```

### 6. Jalankan Migration
```bash
php artisan migrate
```

### 7. Jalankan Server
```bash
php artisan serve
```

Akses aplikasi di: **http://127.0.0.1:8000**

---

## Cara Penggunaan

### 1. Upload Dataset Excel
- Buka menu **Upload Excel**
- Drag & drop atau pilih file `.xlsx` / `.xls`
- Centang **"Hapus data lama sebelum import"** jika ingin replace data sebelumnya
- Klik **Import Data**

Format Excel yang didukung:
- **Format tabel kolom** — dengan header: Nama, Jenis Usaha, Latitude, Longitude, Penjualan, Sewa, Bahan Baku, Fasilitas, Pesaing
- **Format wawancara vertikal** — format hasil wawancara UMKM langsung

### 2. Kelola Data Lokasi
- Buka menu **Data Lokasi** untuk melihat semua lokasi yang sudah diupload
- Bisa tambah lokasi manual atau hapus lokasi yang tidak diperlukan

### 3. Jalankan Analisis
- Buka menu **Jalankan Analisis**
- Isi **Nama Sesi** (opsional)
- Isi **Koordinat Pusat Kota** (Latitude & Longitude) sebagai acuan perhitungan jarak
- Klik **Jalankan Analisis**
- Sistem akan otomatis menghitung bobot ANP dan ranking MOORA

### 4. Lihat Hasil Ranking
- Buka menu **Hasil Ranking**
- Pilih sesi analisis dari dropdown
- Lihat ranking lokasi UMKM berdasarkan Y-Score MOORA
- Klik **Export CSV** untuk mengunduh hasil

---

## Struktur Kriteria ANP + MOORA

| Kriteria | Tipe | Keterangan |
|----------|------|------------|
| Penjualan/hari | BENEFIT | Makin tinggi makin baik |
| Sewa/bulan | COST | Makin murah makin baik |
| Bahan Baku | BENEFIT | Skor 1–5 (kemudahan akses) |
| Fasilitas | BENEFIT | Skor 1–6 (jumlah fasilitas) |
| Pesaing | COST | Skor 1–5 (makin sedikit makin baik) |
| Jarak ke Pusat | COST | Dihitung otomatis via Haversine (km) |

Bobot kriteria dihitung otomatis menggunakan **Pairwise Comparison Matrix (PCM)** yang sudah ditentukan. Nilai CR < 0.10 menandakan matrix konsisten.

---

## Struktur Folder Penting

```
umkm-analyzer/
├── app/
│   ├── Http/Controllers/
│   │   ├── AnalysisController.php
│   │   └── LocationController.php
│   ├── Models/
│   │   ├── AnalysisSession.php
│   │   ├── AnalysisResult.php
│   │   └── Location.php
│   └── Services/
│       ├── AnpMooraService.php
│       └── ExcelImportService.php
├── database/migrations/
├── python/anp_moora/
│   └── main.py          ← Script Python ANP + MOORA
├── resources/views/
│   └── app.blade.php    ← Single-page UI
└── routes/
    └── api.php
```

---

## Troubleshooting

**Analisis gagal / CR Gagal**
- Pastikan Python 3 terinstall: `python3 --version`
- Pastikan numpy terinstall: `pip install numpy`
- Cek path script Python di `config/app.php` → key `python_bin`

**Upload Excel gagal**
- Pastikan file berformat `.xlsx` atau `.xls`
- Ukuran maksimal 10MB
- Cek format kolom sesuai panduan di halaman Upload

**Error database**
- Pastikan database sudah dibuat dan konfigurasi `.env` sudah benar
- Jalankan ulang: `php artisan migrate`
- Clear cache: `php artisan cache:clear && php artisan config:clear`
