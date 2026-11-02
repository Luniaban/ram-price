# ⚡ RAM Price Intelligence
### Futuristic AI Platform & Machine Learning Hardware Valuation

Platform portofolio Machine Learning interaktif untuk analisis tren harga RAM komputer dan estimasi harga perangkat keras berbasis model **Random Forest Regressor** (300 estimators ensemble).

Proyek ini dibangun dengan arsitektur microservices terpisah:
- **Frontend & Web Core:** Laravel 10 (PHP 8.1+), Tailwind CSS, Blade Templates, Chart.js.
- **Machine Learning Microservice:** Python 3.12, FastAPI, Scikit-Learn, Pandas, NumPy.
- **Visual Identity:** Futuristic AI Robotics & Interactive RAM-Bot 3D Mascot.

---

## 🛠️ Prasyarat Sistem (Prerequisites)

Pastikan komputer telah terinstal perangkat lunak berikut:
1. **PHP:** Versi 8.1 atau lebih tinggi (ekstensi aktif: `curl`, `mbstring`, `openssl`, `fileinfo`).
2. **Composer:** Manajer dependensi PHP.
3. **Python:** Versi 3.10, 3.11, atau 3.12.
4. **Git:** Sistem kontrol versi.

---

## 🚀 Panduan Menjalankan di Lokal (Step-by-Step)

Aplikasi membutuhkan **2 layanan yang berjalan bersamaan** di background:
1. **FastAPI ML Service** pada port `8000`
2. **Laravel Web Application** pada port `8001`

> ⚠️ **ATURAN PENTING PORT:**
> Laravel **wajib** menggunakan port `8001` dan FastAPI pada port `8000`. Jangan menjalankan Laravel di port `8000` untuk menghindari deadlock pada server PHP CLI.

---

### Langkah 1: Persiapan ML Service (Python FastAPI)

Buka terminal di root folder proyek:

```bash
# 1. Masuk ke virtual environment (jika sudah ada):
ram_price_app\env\Scripts\activate

# Atau jika meng-clone baru di komputer lain, buat venv baru:
python -m venv venv
venv\Scripts\activate
pip install -r ml-service/requirements.txt
```

Jalankan FastAPI service:
```bash
python -m uvicorn ml-service.main:app --host 127.0.0.1 --port 8000 --reload
```
*Tunggu hingga muncul pesan: `Uvicorn running on http://127.0.0.1:8000`*

---

### Langkah 2: Persiapan Laravel Web Application

Buka **jendela terminal kedua** (Terminal baru):

```bash
# 1. Pindah ke direktori laravel-app
cd laravel-app

# 2. Instal dependensi PHP (jika baru di-clone)
composer install

# 3. Salin file environment jika belum ada .env
copy .env.example .env

# 4. Generate Application Key jika baru
php artisan key:generate

# 5. Jalankan server Laravel pada PORT 8001:
composer dev
# atau:
php artisan serve --host 127.0.0.1 --port 8001
```
*Tunggu hingga muncul pesan: `Server running on [http://127.0.0.1:8001]`*

---

### Langkah 3: Buka di Browser

Buka browser pilihan Anda (Chrome, Edge, Firefox):
👉 **[http://127.0.0.1:8001](http://127.0.0.1:8001)**

Halaman-halaman yang dapat diakses:
- `/` — Beranda Showcase & Kartu Spesifikasi AI
- `/about` — Latar Belakang & Profil Portofolio
- `/prediction` — Konsol Interaktif Prediksi Harga RAM
- `/analysis` — Visualisasi Tren Pasar RAM (Chart.js)
- `/dataset` — Eksplorasi 2.700 Baris Data Kaggle
- `/model` — Metrik Evaluasi Model Random Forest (R² = 0.88, Scatter Plot)
- `/documentation` — Dokumentasi Teknis Sistem & API

---

## 🧪 Menjalankan Pengujian Otomatis (Automated Tests)

### Pengujian Laravel (PHPUnit — 29 Tests, 134 Assertions):
```bash
cd laravel-app
php artisan test
```

### Pengujian ML Service FastAPI (10 Automated Tests):
```bash
python ml-service/test_api.py
```

---

## 📁 Struktur Repositori

```
RAM-PRICE-INTELLIGENCE/
├── laravel-app/               # Aplikasi Web Laravel 10
│   ├── app/
│   │   ├── Http/Controllers/ # PageController & PredictionController
│   │   ├── Http/Requests/    # PredictionRequest (Validasi Form)
│   │   └── Services/         # MLService & DataService
│   ├── resources/views/      # Blade Views (7 Halaman Publik)
│   └── public/images/robot/  # Aset Visual Maskot 3D RAM-Bot
├── ml-service/                # Microservice FastAPI Python
│   ├── main.py               # REST API Endpoints (/predict, /health, /metadata)
│   ├── ram_model.pkl         # Trained Random Forest Model (300 Estimators)
│   └── ram_utils.py          # Data Preprocessing & Percentiles Logic
├── docs/                      # Dokumentasi Proyek & Laporan Audit
│   ├── CODE-AUDIT-REPORT.md  # Laporan Audit Kode Menyeluruh
│   ├── ML-EXECUTION-FLOW.md  # Alur Detail Eksekusi Machine Learning
│   └── INDONESIAN-CODE-DOCUMENTATION.md
└── README.md                  # Panduan Memulai Proyek
```

---

## 📜 Lisensi & Catatan Akademik
Dikembangkan untuk presentasi akademik dan portofolio profesional Machine Learning.  
Dataset riset bersumber dari Kaggle (*E-Commerce RAM Pricing Intelligence 2026*).
