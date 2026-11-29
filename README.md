# ⚡ RAM Prince V1.1 — Hardware Pricing Intelligence
### Complete Retro-Futurism Redesign & Machine Learning Refactoring

Platform portofolio Machine Learning enterprise untuk estimasi harga perangkat keras komputer (RAM DDR4/DDR5) berbasis model **Random Forest Regressor** (300 estimators ensemble). Proyek ini menggabungkan identitas visual **Retro-Futurism** (Synthwave, Cyberpunk Minimal, Chrome Metallic, 1980s Futuristic Tech) dengan arsitektur microservices terpisah yang tangguh dan teruji.

---

## 🎨 Retro-Futurism Design System

Antarmuka RamPrince V1.1 dirancang ulang secara menyeluruh menggunakan token desain bertema Retro-Futurism modern yang terintegrasi di seluruh halaman:

| Token Kategori | Hex Code / Nilai | Implementasi Visual |
| :--- | :--- | :--- |
| **Primary Background** | `#080B18` | Deep Void Black Canvas dengan grid neon digital halus |
| **Secondary Background**| `#0D1426` | Dark Midnight Blue untuk panel section & kontras |
| **Surface** | `#111B31` | Deep Indigo Console Card untuk komponen interaktif |
| **Surface Elevated** | `#17233B` | Raised Hover Card & Modal Overlay |
| **Neon Cyan (Utama)** | `#00E5FF` | Identitas brand utama, border bercahaya, terminal prompt |
| **Electric Blue (Utama)**| `#3478FF` | Gradien aksen, tombol primer, state aktif |
| **Neon Purple (Aksen)** | `#A855F7` | Tag aksen, badge machine learning, highlights |
| **Neon Magenta (Aksen)**| `#FF3CAC` | Glow highlights, indikator komparasi harga |
| **Primary Text** | `#F4F7FF` | Kontras tinggi, mudah dibaca, anti-glare |
| **Secondary Text** | `#9BA8C7` | Teks keterangan, deskripsi fitur, label input |
| **Muted Text** | `#64748B` | Timestamp, metadata teknis, breadcrumb |
| **Futuristic Headings** | `Orbitron`, `Space Grotesk` | Tipografi tegas bergaya konsol futuristik |
| **Clean Body Text** | `Inter`, `Manrope` | Tipografi modern yang nyaman untuk membaca data |
| **Code / Metrics** | `JetBrains Mono` | Tampilan angka, payload JSON, dan metrik teknis |

---

## 🧠 Machine Learning Pipeline (20 Structured Phases)

Model Machine Learning direfaktor secara komprehensif pada Jupyter Notebook [`ram_price_app/ram_price_model.ipynb`](file:///d:/Project%20Kuliah/Machine%20Learning/RamPrince-v.1.1/ram_price_app/ram_price_model.ipynb) melalui 20 tahapan terstruktur yang dilengkapi penjelasan matematika dan kode yang modular:

1. **Import Libraries:** NumPy, Pandas, Scikit-Learn 1.9.1, Matplotlib.
2. **Project Configuration:** Random seed terpusat (`RANDOM_STATE = 0`), definisi 8 fitur wajib, konstanta JEDEC.
3. **Load Dataset:** Ingesti 2.899 baris data mentah dari pasar e-commerce AS 2026.
4. **Dataset Overview:** Pemeriksaan tipe data, statistik ringkasan, dan integritas kolom.
5. **Exploratory Data Analysis (EDA):** Visualisasi distribusi harga RAM, kapasitas, dan frekuensi generasi.
6. **Missing Value Analysis:** Audit nilai kosong terstruktur dan isolasi kolom non-fitur.
7. **Duplicate Analysis:** Identifikasi dan penanganan baris duplikat.
8. **Data Cleaning:** Pembersihan 174 listing abnormal (bulk, casing kosong, parts only, unit DDR3 terisolasi).
9. **Feature Engineering (Regex Extraction):** Ekstraksi kapasitas kit ($2 \times 16\text{ GB} \to 32\text{ GB}$), form factor (UDIMM/SODIMM/RDIMM), ECC flag, dan konversi PC transfer rate ke MHz.
10. **Categorical Encoding:** OneHotEncoder (`handle_unknown='ignore'`) untuk 5 fitur kategorikal.
11. **Numerical Preprocessing:** Penanganan 3 fitur numerik via SimpleImputer, transformasi target $\log(1 + \text{price})$.
12. **Train-Test Split:** Pemisahan data latih 80% (2.160 baris) dan data uji independen 20% (540 baris).
13. **Model Training & Pipeline:** Pembangunan Scikit-Learn `Pipeline` terintegrasi dengan pra-pemrosesan `ColumnTransformer`.
14. **Hyperparameter Tuning:** Evaluasi arsitektur pohon Random Forest (300 estimator, `min_samples_leaf=2`).
15. **Model Evaluation:** Pengujian pada test set independen dengan 5 metrik utama.
16. **Actual vs Predicted Visualization:** Evaluasi grafis konsistensi estimasi harga terhadap nilai pasar aktual.
17. **Residual Analysis:** Pemeriksaan homoskedastisitas dan distribusi galat prediksi.
18. **Model Comparison:** Komparasi 4 algoritma regresi (Ridge, Decision Tree, Random Forest, HistGradientBoosting).
19. **Save Best Model:** Serialisasi bundel `ram_model.pkl` dan ekspor `meta.json`.
20. **Test New Prediction:** Inferensi sampel baru beserta perhitungan interval ketidakpastian persentil P10 dan P90.

### Hasil Evaluasi Model pada Data Uji (Test Set 20%):

| Model Kandidat | MAE (USD) | RMSE (USD) | $R^2$ (USD) | $R^2$ (Skala Log) | Median APE (%) |
| :--- | :---: | :---: | :---: | :---: | :---: |
| **Baseline (Median per Generasi)** | \$115.75 | \$324.05 | 0.103 | 0.529 | 43.78% |
| **Regresi Linear (Ridge)** | \$55.07 | \$152.11 | 0.802 | 0.898 | 12.77% |
| **Decision Tree Regressor** | \$60.25 | \$245.19 | 0.487 | 0.887 | 10.10% |
| **Random Forest Regressor (300 Trees)** | **\$53.28** | \$253.90 | 0.450 | **0.897** | **9.26%** |
| **HistGradientBoostingRegressor** | \$52.77 | \$244.71 | 0.489 | 0.907 | 8.89% |

---

## 🛠️ Prasyarat Sistem (Prerequisites)

1. **PHP:** Versi 8.1 atau lebih tinggi (ekstensi aktif: `curl`, `mbstring`, `openssl`, `fileinfo`).
2. **Composer:** Manajer dependensi PHP.
3. **Python:** Versi 3.10, 3.11, atau 3.12 (teruji penuh pada Python 3.12.7 & Scikit-Learn 1.9.1).
4. **Git:** Sistem kontrol versi.

---

## 🚀 Panduan Menjalankan di Lokal (Step-by-Step)

Aplikasi membutuhkan **2 layanan yang berjalan bersamaan** di background:
1. **FastAPI ML Service** pada port `8000`
2. **Laravel Web Application** pada port `8001`

> ⚠️ **ATURAN PENTING PORT:**
> Laravel **wajib** menggunakan port `8001` dan FastAPI pada port `8000`. Jangan menjalankan Laravel di port `8000` untuk menghindari deadlock pada server PHP CLI single-threaded.

---

### Langkah 1: Persiapan ML Service (Python FastAPI)

Buka terminal di root folder proyek:

```bash
# 1. Masuk ke virtual environment:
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

### Langkah 3: Akses Aplikasi di Browser

Buka browser pilihan Anda:
👉 **[http://127.0.0.1:8001](http://127.0.0.1:8001)**

Navigasi seluruh modul Retro-Futurism:
- `/` — Beranda Showcase, Hero Synthwave & RAM-Bot Holographic Mascot
- `/prediction` — Konsol Futuristik Prediksi Harga RAM & Estimasi Interval P10/P90
- `/analysis` — Dashboard Visualisasi Tren Pasar RAM (5 Grafik Chart.js Dark Neon)
- `/dataset` — Pipeline Rekayasa Data & Pratinjau 2.700 Baris Dataset Kaggle
- `/model` — Evaluasi Model, Scatter Plot Aktual vs Prediksi, dan Feature Importance
- `/about` — Latar Belakang Riset, Metodologi, dan Spesifikasi Tim Pengembang
- `/documentation` — Arsitektur Microservices, Skema API, dan Integrasi Teknis

---

## 🧪 Menjalankan Pengujian Otomatis (Automated Tests)

### Pengujian Laravel (PHPUnit — 29 Tests, 134 Assertions):
```bash
cd laravel-app
php -d xdebug.mode=off .\vendor\bin\phpunit --testdox
```
*Hasil: 29/29 Passed (100% Green).*

### Pengujian ML Service FastAPI (10 Automated Tests):
```bash
python ml-service/test_api.py
```
*Hasil: 10/10 Passed (100% Green).*

---

## 📁 Struktur Repositori

```
RamPrince-v1.1/
├── laravel-app/               # Aplikasi Web Laravel 10 (Port 8001)
│   ├── app/
│   │   ├── Http/Controllers/ # PageController & PredictionController
│   │   ├── Http/Requests/    # PredictionRequest (Validasi Form 8 Fitur Hardware)
│   │   └── Services/         # MLService (HTTP Client) & DataService (Analytics)
│   ├── resources/
│   │   ├── views/            # Blade Templates Retro-Futurism (layouts, home, prediction, etc.)
│   │   └── data/             # Salinan Sinkronisasi meta.json & ram_clean.csv
│   └── tests/                # Automated PHPUnit Feature & Unit Test Suites (29 Tests)
├── ml-service/                # Microservice FastAPI Python (Port 8000)
│   ├── main.py               # REST API Endpoints (/predict, /health, /metadata)
│   ├── meta.json             # Metadata Model, Kategori, Fitur, dan Evaluasi
│   ├── ram_model.pkl         # Bundel Serialisasi Pipeline Model Random Forest
│   ├── ram_utils.py          # Logika Preprocessing & Ekstraksi Persentil Pohon
│   └── test_api.py           # 10 Kasus Uji Otomatis Unit & Integrasi API
├── ram_price_app/             # Lab Machine Learning & Training Pipeline
│   ├── ram_price_model.ipynb # Jupyter Notebook Refaktorisasi 20 Tahapan
│   ├── train_model.py        # Skrip Python Standalone Pelatihan Model
│   ├── ram_pricing_intelligence_2026.csv # Dataset Mentah (2.899 Listing)
│   ├── ram_clean.csv         # Dataset Bersih Final (2.700 Listing)
│   ├── ram_model.pkl         # Model Terlatih Asli
│   └── meta.json             # Metadata Asli Pelatihan
├── docs/                      # Dokumentasi Teknis & Laporan Audit
└── README.md                  # Panduan Proyek & Referensi Lengkap
```

---

## 📜 Lisensi & Catatan Akademik
Dikembangkan untuk presentasi akademik dan portofolio profesional Machine Learning & Modern Web Architecture.  
Dataset riset bersumber dari Kaggle (*E-Commerce RAM Pricing Intelligence 2026*).
