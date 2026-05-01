# NutriCycle AI — ANP + MOORA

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
DB_DATABASE=nutricycle
DB_USERNAME=root
DB_PASSWORD=
```

Jika Python tidak tersedia di PATH sebagai `python3`, tambahkan:
```env
PYTHON_BIN=python

**Error database**
- Pastikan database sudah dibuat dan konfigurasi `.env` sudah benar
- Jalankan ulang: `php artisan migrate`
- Clear cache: `php artisan cache:clear && php artisan config:clear`
