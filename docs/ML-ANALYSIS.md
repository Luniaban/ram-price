# DOKUMENTASI ANALISIS MODEL MACHINE LEARNING (PHASE 1)
## RAM Price Intelligence System

**Tanggal Analisis:** 31 Oktober 2026  
**Status Analisis:** Selesai (Phase 1 Approved for Review)  
**Tujuan Dokumen:** Memberikan audit teknis komprehensif atas proyek Machine Learning asli di folder `ram_price_app`, mencakup arsitektur model, preprocessing, data pipeline, metrik evaluasi, serta rekomendasi teknis untuk integrasi FastAPI dan Laravel.

---

## 1. Struktur Folder & Berkas Proyek Asli

Proyek Machine Learning terletak pada subfolder `ram_price_app/`. Hasil inspeksi struktur direktori:

```text
RAM-PRICE-INTELLIGENCE/
│
├── docs/
│   └── ML-ANALYSIS.md                     # Berkas dokumentasi analisis ini
├── PRD.md                                 # Product Requirements Document
│
└── ram_price_app/                         # Proyek Machine Learning Python asli
    ├── .streamlit/
    │   └── config.toml                    # Konfigurasi tema Streamlit (warna, font, padding)
    ├── __pycache__/                       # Cache bytecode Python
    ├── env/                               # Python Virtual Environment (Python 3.12.7)
    ├── meta.json                          # Metadata model, fitur, kategori, metrik, importances
    ├── ram_clean.csv                      # Dataset bersih siap latih (2.700 baris, 10 kolom)
    ├── ram_model.pkl                      # Model serialized bundle (Scikit-Learn Pipeline + Meta)
    ├── ram_price_model.ipynb              # Jupyter Notebook eksperimen langkah-demi-langkah
    ├── ram_pricing_intelligence_2026.csv  # Dataset mentah dari Kaggle (2.899 baris, 17 kolom)
    ├── ram_utils.py                       # Utilitas pemuatan bundle dan kalkulasi interval prediksi
    ├── README.md                          # Panduan eksekusi proyek awal
    ├── requirements.txt                   # Daftar dependensi utama
    ├── train_model.py                     # Skrip pembersihan data, training, evaluasi, dan serialisasi
    └── webRAM.py                          # Aplikasi web antarmuka asli berbasis Streamlit
```

### Ringkasan Fungsi Berkas Utama:
- **`ram_model.pkl` (19.7 MB):** Berkas biner pickle yang menyimpan dictionary bundle berisi:
  1. `pipeline`: Object `sklearn.pipeline.Pipeline` yang menggabungkan `ColumnTransformer` (preprocessing) dan `RandomForestRegressor`.
  2. `meta`: Dictionary metadata berisi daftar fitur, kategori valid, kecepatan valid, kapasitas, metrik evaluasi pengujian, dan feature importance.
- **`meta.json` (2.4 KB):** Berkas teks JSON yang merupakan representasi statis dari `bundle["meta"]`, berguna untuk parsing cepat tanpa harus memuat model biner pickle.
- **`ram_utils.py`:** Berisi fungsi `load_bundle(path)`, `predict_price(bundle, spec)`, dan `format_rupiah(x)`. Menghitung estimasi titik harga serta interval ketidakpastian persentil ke-10 (P10) dan ke-90 (P90) dari seluruh pohon individual.
- **`train_model.py`:** Skrip end-to-end yang melakukan data ingestion, regex extraction dari judul listing, imputasi missing values, perbandingan 4 algoritma ML + 1 baseline, evaluasi pada data uji 20%, pelatihan ulang pada 100% data bersih, dan ekspor ke `ram_model.pkl`, `meta.json`, serta `ram_clean.csv`.
- **`webRAM.py`:** Antarmuka visual Streamlit dengan 4 tab: *Prediksi Harga*, *Eksplorasi Data*, *Performa Model*, dan *Tentang*.

---

## 2. Analisis Model & Algoritma Machine Learning

### 2.1 Algoritma yang Digunakan
- **Model Terpilih:** **Random Forest Regressor** (`sklearn.ensemble.RandomForestRegressor`).
- **Pendekatan Pemodelan:** Supervised Learning - Regression dengan target kontinu harga RAM (USD).
- **Transformasi Target:** Nilai target $y$ ditransformasi menggunakan fungsi logaritma natural:
  $$y = \ln(1 + \text{price}) = \text{log1p}(\text{price})$$
  Hal ini diterapkan karena distribusi harga RAM mentah sangat menceng ke kanan (*heavily right-skewed*) dengan rentang \$10 hingga \$6.000.
- **Transformasi Balik (Inference):** Prediksi model berada pada skala log, sehingga harga prediksi dikembalikan ke skala USD menggunakan fungsi eksponensial:
  $$\hat{\text{price}} = \exp(\hat{y}) - 1 = \text{expm1}(\hat{y})$$

### 2.2 Arsitektur Scikit-Learn Pipeline
Model dibungkus secara utuh di dalam `sklearn.pipeline.Pipeline` dengan dua tahapan utama:

```mermaid
flowchart LR
    A["Input Raw Dictionary (8 Fitur)"] --> B["Pandas DataFrame (1 baris)"]
    B --> C["Pipeline Step: 'prep'<br/>(ColumnTransformer)"]
    subgraph Preprocessing ["Tahap Preprocessing ('prep')"]
        C1["OneHotEncoder<br/>5 Fitur Kategorikal<br/>(26 fitur biner)"]
        C2["SimpleImputer (strategy='median')<br/>3 Fitur Numerikal<br/>(3 fitur angka)"]
    end
    C --> C1 & C2
    C1 & C2 --> D["Feature Matrix (1, 29)"]
    D --> E["Pipeline Step: 'm'<br/>(RandomForestRegressor)"]
    E --> F["Array 300 Tree Estimators"]
    F --> G["Inverse Log: expm1()"]
    G --> H["Point Estimate (USD)<br/>+ P10 (Bawah) & P90 (Atas)"]
```

### 2.3 Hyperparameter RandomForestRegressor
Berdasarkan inspeksi langsung terhadap objek model di dalam `ram_model.pkl`:
- `n_estimators`: `300` (terdiri dari 300 pohon keputusan)
- `min_samples_leaf`: `2` (mencegah overfitting ekstrem pada daun individual)
- `criterion`: `'squared_error'`
- `bootstrap`: `True`
- `max_depth`: `None` (pohon tumbuh hingga leaf minimum tercapai)
- `max_features`: `1.0` (mempertimbangkan seluruh fitur pada setiap percabangan)
- `random_state`: `0`
- `n_jobs`: `-1`

### 2.4 Mekanisme Estimasi Ketidakpastian (Uncertainty Range P10 - P90)
Alih-alih hanya menghasilkan 1 angka statis, model menghitung rentang dispersi prediksi dari 300 pohon estimator independen:
1. Matriks input $z$ ditransformasi melalui `pipe.named_steps["prep"]`.
2. Setiap pohon dalam `pipe.named_steps["m"].estimators_` memprediksi nilai dalam skala log.
3. Seluruh 300 prediksi dieksponensialkan: `np.expm1(...)`.
4. Dihitung persentil ke-10 (`P10`) sebagai batas bawah perkiraan (*lower bound*).
5. Dihitung persentil ke-90 (`P90`) sebagai batas atas perkiraan (*upper bound*).
6. Prediksi utama (*point estimate*) diperoleh dari prediksi agregat Random Forest ensemble.

---

## 3. Identifikasi Fitur Input & Skema Validasi

Model memerlukan tepat **8 fitur input**. Tidak boleh ada fitur yang kurang atau salah urutan kolom.

### 3.1 Daftar Fitur Input

| No | Nama Fitur | Tipe Data | Kategori / Tipe | Nilai Valid / Rentang | Keterangan |
|:---|:---|:---|:---|:---|:---|
| 1 | `ram_generation` | String | Kategorikal | `"DDR4"`, `"DDR5"` | Generasi teknologi RAM |
| 2 | `brand_group` | String | Kategorikal | 15 brand valid (lihat daftar di bawah) | Merek produsen RAM |
| 3 | `condition_group`| String | Kategorikal | `"Baru"`, `"Bekas"`, `"Open box"`, `"Refurbished"` | Kondisi fisik barang |
| 4 | `capacity_gb` | Float / Int | Numerikal | `4` s/d `512` GB (umum: 4, 8, 16, 24, 32, 48, 64, 96, 128, 192, 256, 384, 512) | Kapasitas total memori |
| 5 | `bus_speed_mhz` | Float / Int | Numerikal | DDR4: `2133, 2400, 2666, 3200`<br/>DDR5: `4800, 5200, 5600, 6000, 6400, 7200, 8000` | Kecepatan frekuensi bus dalam MHz |
| 6 | `unit_type` | String | Kategorikal | `"Kit (2 keping)"`, `"Single"` | Jumlah keping memori dalam satu paket |
| 7 | `form_factor` | String | Kategorikal | `"Desktop (UDIMM)"`, `"Laptop (SODIMM)"`, `"Server (RDIMM)"` | Faktor bentuk fisik memori |
| 8 | `is_ecc` | Integer | Numerikal Biner | `0` (Non-ECC) atau `1` (ECC) | Dukungan Error-Correcting Code |

### 3.2 Rincian Kategori yang Sah
1. **`brand_group` (15 Brand):**
   - `"A-Tech"`
   - `"BytecRAM"`
   - `"Corsair"`
   - `"Crucial"`
   - `"G.Skill"`
   - `"Generik"`
   - `"Kingston"`
   - `"Lainnya"`
   - `"Micron"`
   - `"OWC"`
   - `"Patriot"`
   - `"RigidRAM"`
   - `"SK hynix"`
   - `"Samsung"`
   - `"TeamGroup"`
   *(Jika pengguna memasukkan merek di luar 14 merek utama, model mengelompokkannya ke `"Lainnya"` atau `"Generik"`).*

2. **`condition_group` (4 Kondisi):**
   - `"Baru"` (Kondisi barang baru / New)
   - `"Bekas"` (Kondisi barang second / Used)
   - `"Open box"` (Kondisi kotak terbuka / barang display)
   - `"Refurbished"` (Kondisi rekondisi pabrik/toko)

3. **`form_factor` (3 Jenis):**
   - `"Desktop (UDIMM)"` (RAM komputer desktop standar)
   - `"Laptop (SODIMM)"` (RAM laptop/komputer ringkas)
   - `"Server (RDIMM)"` (RAM terdaftar/server enterprise)

4. **`unit_type` (2 Jenis):**
   - `"Single"` (1 modul tunggal)
   - `"Kit (2 keping)"` (Paket sepasang dual-channel)

5. **`is_ecc`:**
   - `0`: Non-ECC (biasa untuk Desktop dan Laptop)
   - `1`: ECC (umumnya digunakan pada Server RDIMM / Workstation)

---

## 4. Proses Preprocessing Data

Pipeline preprocessing model dirancang secara otomatis via `ColumnTransformer`:

### 4.1 Kolom Kategorikal (5 Fitur)
- Diterapkan `OneHotEncoder(handle_unknown='ignore', sparse_output=False)`
- Menghasilkan 26 kolom biner:
  - `ram_generation`: 2 kolom (`DDR4`, `DDR5`)
  - `brand_group`: 15 kolom
  - `condition_group`: 4 kolom (`Baru`, `Bekas`, `Open box`, `Refurbished`)
  - `unit_type`: 2 kolom (`Kit (2 keping)`, `Single`)
  - `form_factor`: 3 kolom (`Desktop (UDIMM)`, `Laptop (SODIMM)`, `Server (RDIMM)`)
- Fitur `handle_unknown='ignore'` memastikan bahwa jika ada kategori baru yang tidak dikenal saat inferensi, model tidak crash melainkan memberikan bobot `0` ke seluruh kolom kategori tersebut.

### 4.2 Kolom Numerikal (3 Fitur)
- Diterapkan `SimpleImputer(strategy='median')`
- Mengisi nilai kosong (*null*) dengan nilai median data latih:
  - `capacity_gb`
  - `bus_speed_mhz`
  - `is_ecc`
- Total dimensi matriks fitur setelah preprocessing adalah **29 fitur**.

### 4.3 Pembersihan Data pada `train_model.py`
Tahapan pembersihan data mentah asli meliputi:
1. **Eliminasi Baris Non-Unit:** Menghapus baris judul yang memuat kata kunci barang rongsok/aksesori (`lot of`, `bulk`, `empty box`, `box only`, `for parts`, `not working`, `heatsink only`).
2. **Eliminasi Generasi Lama:** Menghapus baris `DDR3` (hanya ada 2 baris dalam dataset).
3. **Rekayasa Fitur Regex dari Judul (`title`):**
   - Ekstraksi `bus_speed_mhz` dari pola `DDR4-3200`, `3200 MHz`, atau format standar JEDEC/PC rate (`PC4-21300` $\to$ 2666 MHz).
   - Ekstraksi `capacity_gb` total jika listing adalah multipack (misal `2 x 16GB` $\to$ 32 GB).
   - Deteksi `form_factor` dari kata kunci `SODIMM`, `laptop`, `RDIMM`, `server`.
   - Deteksi `is_ecc` dari kata kunci `ECC` atau tipe `ECC RAM`.
4. **Pembersihan Merek & Kondisi:** Standarisasi ejaan merek (misal `gskill` $\to$ `G.Skill`, `unbranded` $\to$ `Generik`) dan pemetaan ke 14 merek teratas + `"Lainnya"`.
5. **Penanganan Missing Values Kecepatan:** Kecepatan yang tidak tercantum diisi dengan median berdasarkan generasinya (DDR4: 2666 MHz, DDR5: 5600 MHz).

---

## 5. Dataset yang Digunakan

### 5.1 Dataset Mentah (`ram_pricing_intelligence_2026.csv`)
- **Sumber:** Kaggle (diunggah oleh pengguna *kanchana1990*).
- **Domain:** Data listing e-commerce RAM pasar Amerika Serikat (periode Maret–April 2026).
- **Dimensi:** 2.899 baris $\times$ 17 kolom.
- **Kolom Mentah:** `ram_generation`, `brand`, `seller_id`, `condition`, `title`, `capacity_gb`, `bus_speed_mhz`, `unit_type`, `price`, `wasPrice`, `available`, `sold`, `itemLocation`, `lastUpdated`, `mpn`, `type`, `is_bulk_server`.
- **Kolom yang Ditinggalkan:** `wasPrice`, `sold`, `available`, `lastUpdated`, `seller_id`, `itemLocation`, `mpn`. Kolom-kolom ini merupakan sinyal pasca-listing e-commerce atau atribut penjual, bukan spesifikasi fisik perangkat keras RAM.

### 5.2 Dataset Bersih (`ram_clean.csv`)
- **Dimensi:** 2.700 baris $\times$ 10 kolom (8 fitur input + `price` + `title`).
- **Missing Values:** 0 (*clean without nulls*).

### 5.3 Statistik Deskriptif Harga RAM (`price` dalam USD)
Berdasarkan perhitungan aktual dari `ram_clean.csv`:
- **Jumlah Sampel ($N$):** 2.700
- **Harga Minimum:** \$10.00
- **Kuartil 1 (25%):** \$89.99
- **Median (50%):** \$160.00
- **Rata-rata (Mean):** \$244.45
- **Kuartil 3 (75%):** \$324.96
- **Harga Maksimum:** \$6.000.00
- **Standar Deviasi:** \$281.30

### 5.4 Distribusi Segmen Data Aktual

#### A. Berdasarkan Generasi RAM:
| Generasi | Jumlah Listing | Rata-rata Harga (USD) | Median Harga (USD) | Min (USD) | Max (USD) |
|:---|:---|:---|:---|:---|:---|
| **DDR4** | 1.269 (47.0%) | \$107.69 | \$84.99 | \$10.00 | \$6.000.00 |
| **DDR5** | 1.431 (53.0%) | \$365.72 | \$305.00 | \$54.99 | \$4.799.99 |

#### B. Berdasarkan Tipe Perangkat (Form Factor):
| Form Factor | Jumlah Listing | Rata-rata Harga (USD) | Median Harga (USD) | Min (USD) | Max (USD) |
|:---|:---|:---|:---|:---|:---|
| **Desktop (UDIMM)** | 1.741 (64.5%) | \$274.65 | \$231.98 | \$10.00 | \$2.099.00 |
| **Laptop (SODIMM)** | 846 (31.3%) | \$141.19 | \$96.95 | \$10.99 | \$1.249.99 |
| **Server (RDIMM)** | 113 (4.2%) | \$552.27 | \$258.95 | \$24.95 | \$6.000.00 |

#### C. Berdasarkan Kondisi Fisik:
| Kondisi | Jumlah Listing | Rata-rata Harga (USD) | Median Harga (USD) | Min (USD) | Max (USD) |
|:---|:---|:---|:---|:---|:---|
| **Baru** | 1.474 (54.6%) | \$249.46 | \$158.47 | \$14.99 | \$3.829.00 |
| **Bekas** | 771 (28.6%) | \$220.40 | \$150.00 | \$10.00 | \$6.000.00 |
| **Open box** | 440 (16.3%) | \$271.62 | \$199.85 | \$16.99 | \$2.047.00 |
| **Refurbished** | 15 (0.5%) | \$190.57 | \$106.99 | \$39.99 | \$549.94 |

---

## 6. Metrik Evaluasi Model & Pemilihan Algoritma

Pengujian model dilakukan menggunakan skema **Holdout Validation 80:20** (2.160 data latih, 540 data uji) dengan `random_state=0`.

### 6.1 Tabel Evaluasi Perbandingan Algoritma pada Data Uji (Test Set)
*(Data diambil langsung dari `meta.json` dan hasil eksekusi `train_model.py`)*

| Nama Model | MAE (USD) $\downarrow$ | RMSE (USD) $\downarrow$ | $R^2$ (USD) $\uparrow$ | $R^2$ (skala log) $\uparrow$ | Median APE (%) $\downarrow$ |
|:---|:---:|:---:|:---:|:---:|:---:|
| **Baseline (Median per Generasi)** | 115.749 | 324.046 | 0.103 | 0.529 | 43.779% |
| **Regresi Linear (Ridge)** | 55.068 | **152.107** | **0.802** | 0.898 | 12.766% |
| **Decision Tree** | 60.128 | 245.176 | 0.487 | 0.890 | 10.043% |
| **Random Forest (Dipilih)** | 53.286 | 253.976 | 0.449 | 0.897 | **9.096%** |
| **HistGradientBoosting** | **52.774** | 244.710 | 0.489 | **0.907** | **8.893%** |

### 6.2 Analisis & Penjelasan Metrik:
1. **Mengapa Random Forest Dipilih:**
   - Nilai **Median APE** (Absolute Percentage Error) Random Forest adalah **9.096%**. Artinya, untuk mayoritas listing RAM konsumen, tingkat kesalahan estimasi model berada di kisaran 9% dari harga pasar sebenarnya.
   - Random Forest memiliki arsitektur ensemble yang memungkinkan perhitungan **Interval Estimasi (P10 - P90)** dari 300 pohon keputusan, memberikan transparansi ketidakpastian harga yang sangat berharga bagi pengguna portfolio.
2. **Penjelasan Mengapa $R^2$ (USD) Rendah (0.449) Sementara $R^2$ (log) Tinggi (0.897):**
   - Metrik $R^2$ pada skala linier USD sangat sensitif terhadap kuadrat selisih (*squared residuals*) pada nilai-nilai ekstrem. Di dalam dataset terdapat beberapa kit server kapasitas raksasa bernilai >\$1.000 hingga \$6.000.
   - Pada skala log, model merepresentasikan hubungan proporsional harga secara sangat akurat ($R^2 = 0.897$ atau $\approx 90\%$).

### 6.3 Tingkat Kepentingan Fitur (Feature Importance)
Berdasarkan bobot Gini importance dari 300 pohon Random Forest:

| Peringkat | Nama Fitur Ter-encode | Bobot Kepentingan | Persentase |
|:---:|:---|:---:|:---:|
| 1 | `num__capacity_gb` | 0.7121 | 71.21% |
| 2 | `num__bus_speed_mhz` | 0.1106 | 11.06% |
| 3 | `cat__condition_group_Bekas` | 0.0395 | 3.95% |
| 4 | `cat__ram_generation_DDR4` | 0.0376 | 3.76% |
| 5 | `cat__condition_group_Baru` | 0.0295 | 2.95% |
| 6 | `cat__form_factor_Server (RDIMM)` | 0.0098 | 0.98% |
| 7 | `cat__brand_group_Lainnya` | 0.0075 | 0.75% |
| 8 | `cat__condition_group_Open box` | 0.0069 | 0.69% |
| 9 | `cat__ram_generation_DDR5` | 0.0067 | 0.67% |
| 10 | `cat__form_factor_Laptop (SODIMM)` | 0.0049 | 0.49% |
| 11 | `num__is_ecc` | 0.0049 | 0.49% |
| 12 | `cat__form_factor_Desktop (UDIMM)` | 0.0037 | 0.37% |
| 13 | `cat__brand_group_Crucial` | 0.0035 | 0.35% |
| 14 | `cat__brand_group_Generik` | 0.0035 | 0.35% |
| 15 | `cat__brand_group_Samsung` | 0.0032 | 0.32% |

> **Temuan Kunci:** Faktor penentu harga RAM nomor satu adalah **Kapasitas (GB)** (71.2%), disusul oleh **Kecepatan Bus (MHz)** (11.1%), **Kondisi Bekas/Baru** (6.9%), dan **Generasi RAM** (4.4%).

---

## 7. Cara Menjalankan Aplikasi Python yang Ada

Proyek asli menggunakan Streamlit. Berikut cara menjalankannya di lingkungan lokal:

### Langkah Eksekusi (Windows PowerShell):
```powershell
# 1. Masuk ke direktori aplikasi ML
cd "d:\Project Kuliah\Machine Learning\RAM-PRICE-INTELLIGENCE\ram_price_app"

# 2. Mengaktifkan Virtual Environment yang sudah ada
.\env\Scripts\activate

# 3. (Opsional) Memastikan dependensi terinstal
pip install -r requirements.txt

# 4. Menjalankan aplikasi web Streamlit
streamlit run webRAM.py
```
Aplikasi Streamlit akan terbuka secara default di browser pada URL `http://localhost:8501`.

---

## 8. Spesifikasi Kontrak Input & Output Prediksi (FastAPI Schema)

Untuk keperluan Phase 2 (FastAPI), berikut adalah kontrak skema input dan output yang telah teruji kompatibel 100% dengan `ram_model.pkl`:

### 8.1 Skema Request (`POST /predict`)
```json
{
  "ram_generation": "DDR5",
  "brand_group": "Corsair",
  "condition_group": "Baru",
  "capacity_gb": 32.0,
  "bus_speed_mhz": 6000.0,
  "unit_type": "Kit (2 keping)",
  "form_factor": "Desktop (UDIMM)",
  "is_ecc": 0
}
```

### 8.2 Skema Response Sukses (`200 OK`)
```json
{
  "success": true,
  "currency": "USD",
  "predicted_price": 382.04,
  "confidence_interval": {
    "lower_bound_p10": 364.36,
    "upper_bound_p90": 402.69
  },
  "metadata": {
    "model_name": "Random Forest",
    "tree_count": 300,
    "input_spec": {
      "ram_generation": "DDR5",
      "brand_group": "Corsair",
      "condition_group": "Baru",
      "capacity_gb": 32.0,
      "bus_speed_mhz": 6000.0,
      "unit_type": "Kit (2 keping)",
      "form_factor": "Desktop (UDIMM)",
      "is_ecc": 0
    }
  }
}
```

### 8.3 Skema Endpoint Health Check (`GET /health`)
```json
{
  "status": "healthy",
  "service": "RAM Price Intelligence ML Service",
  "model_loaded": true,
  "sklearn_version": "1.8.0"
}
```

---

## 9. Dependensi Python & Lingkungan Eksekusi

### 9.1 Lingkungan Aktif
- **Python Version:** `3.12.7`
- **Virtual Environment Path:** `ram_price_app/env/`

### 9.2 Pustaka Kunci & Versi Terpasang:
- `scikit-learn`: `1.8.0` *(PENTING: Versi ini harus konsisten saat pickle di-unserialize)*
- `pandas`: `3.0.6`
- `numpy`: `2.5.4`
- `joblib`: `1.6.0`
- `uvicorn`: `0.54.0` (Sudah terpasang di venv)
- `starlette`: `1.8.0` (Sudah terpasang di venv)

### 9.3 Kebutuhan Tambahan untuk Phase 2 (FastAPI):
- `fastapi`
- `pydantic`

---

## 10. Potensi Masalah Integrasi dengan FastAPI

| Potensi Isu | Dampak | Solusi & Mitigasi |
|:---|:---|:---|
| **Ketidakcocokan Versi Scikit-Learn** | Gagal unpickle model (`ModuleNotFoundError` atau `AttributeError`). | Pastikan FastAPI service berjalan pada environment Python yang menggunakan `scikit-learn==1.8.0` persis seperti saat model dilatih. |
| **Overhead Iterasi 300 Pohon pada Event Loop Async** | Blokir event loop jika kalkulasi P10-P90 memakan waktu CPU pada concurrency tinggi. | Gunakan `run_in_threadpool` atau jalankan fungsi inferensi secara synchronous/worker thread di FastAPI. |
| **Path Berkas Pickle Relatif** | `FileNotFoundError` saat FastAPI dijalankan dari root direktori berbeda. | Gunakan `pathlib.Path(__file__).resolve().parent` untuk membangun path absolut ke berkas model. |
| **Validasi Nilai Kategori di Luar Dataset** | Model dapat memprediksi nilai default atau membingungkan pengguna jika input tidak divalidasi. | Implementasikan Enum Pydantic yang mencerminkan daftar kategori persis dari `meta.json`. |
| **Tipe Data Biner `is_ecc`** | Kesalahan deserialisasi jika Laravel mengirimkan nilai boolean `true/false` alih-alih `1/0`. | Gunakan Pydantic field validator untuk secara otomatis mengonversi `bool` $\to$ `int (0/1)`. |

---

## 11. Rekomendasi Integrasi Laravel (Phase 3 & Seterusnya)

1. **Service Layer di Laravel (`app/Services/MLService.php`):**
   - Membungkus pemanggilan ke FastAPI menggunakan `Http::baseUrl(config('services.ml.url'))->timeout(5)`.
   - Mengelola timeout dan fallback secara elegan jika ML service sedang mati/restarting.
2. **Form Request Validation di Laravel:**
   - Validasi ketat di sisi server Laravel (`Rule::in(...)`) sebelum request ditembakkan ke FastAPI untuk menghemat resource jaringan.
   - Pilihan dropdown di UI (generasi, brand, form factor, condition, unit type) harus disinkronkan secara dinamis dengan opsi yang didukung model.
3. **Konversi Mata Uang Fleksibel:**
   - Model memprediksi dalam mata uang utama **USD**.
   - Laravel dapat menyediakan pengaturan kurs USD ke IDR (default `17.900` atau dinamis via config/session) agar pengunjung dapat melihat estimasi dalam Rupiah maupun USD secara bersamaan.
4. **Visualisasi Data Tanpa Membebani FastAPI:**
   - Halaman *Eksplorasi Dataset* (`/dataset`) dan *Analisis Pasar* (`/analysis`) dapat membaca ringkasan data dari berkas `ram_clean.csv` atau `meta.json` yang di-cache di Laravel, sehingga FastAPI hanya difokuskan melayani endpoint prediksi (`/predict`).

---

## 12. Kesimpulan & Status Phase 1

Seluruh 10 poin investigasi teknis pada **Phase 1** telah diselesaikan dengan bukti empiris dan verifikasi kode langsung:
1. ✅ Struktur folder `ram_price_app` telah diperiksa menyeluruh.
2. ✅ Seluruh berkas Python (`train_model.py`, `ram_utils.py`, `webRAM.py`, dsb.) telah dibaca dan dipahami.
3. ✅ Model ML dianalisis secara mendalam (`sklearn.pipeline.Pipeline` dengan `RandomForestRegressor`).
4. ✅ Algoritma model, hyperparameter, dan perbandingannya dengan 4 metode lain telah diidentifikasi.
5. ✅ Seluruh 8 fitur input telah dipetakan beserta tipe dan nilainya.
6. ✅ Proses preprocessing (`OneHotEncoder` + `SimpleImputer`) telah diuji.
7. ✅ Mekanisme unpickling dan inferensi telah diverifikasi langsung via eksekusi Python.
8. ✅ Dataset mentah dan bersih telah dianalisis statistik dan distribusinya.
9. ✅ Metrik evaluasi aktual (MAE, RMSE, $R^2$, Median APE) dan feature importances telah didokumentasikan tanpa manipulasi.
10. ✅ Cara menjalankan aplikasi Python yang ada telah diverifikasi.

> **Pernyataan Integritas:** Tidak ada berkas asli yang diubah, dihapus, dilatih ulang, atau diasumsikan secara sepihak. Seluruh temuan siap ditinjau oleh pengguna sebelum melangkah ke **Phase 2 (FastAPI)**.

