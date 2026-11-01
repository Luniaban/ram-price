# DOKUMENTASI KODE MACHINE LEARNING BAHASA INDONESIA
## RAM Price Intelligence — Struktur Berkas & Tanggung Jawab Komponen

Dokumentasi ini menyediakan panduan referensi lengkap mengenai seluruh berkas kode yang terlibat dalam pemrosesan data, pelatihan model, penyediaan layanan inferensi, dan integrasi web pada proyek **RAM Price Intelligence**.

---

## 1. Direktori Layanan Machine Learning Python (`ml-service/` & `ram_price_app/`)

### A. `ml-service/main.py`
- **Peran & Tanggung Jawab:**
  Titik masuk utama (*entry point*) server microservice REST API berbasis FastAPI. Bertanggung jawab melayani endpoint publik untuk health check, metadata, dan inferensi model.
- **Fungsi & Blok Kunci:**
  - `lifespan(app)`: Context manager yang memuat model biner `ram_model.pkl` satu kali ke dalam memori global (`bundle_state`) saat startup dan membersihkannya saat shutdown.
  - `RAMPredictionRequest`: Skema validasi Pydantic V2 untuk 8 fitur spesifikasi hardware.
  - `normalize_is_ecc()`: Field validator yang melakukan konversi tipe data boolean (`True`/`False`) menjadi representasi integer (`1`/`0`).
  - `validation_exception_handler()`: Mengubah error validasi Pydantic (HTTP 422) menjadi struktur JSON yang rapi bagi Laravel.
  - `global_exception_handler()`: Menangkap error server tak terduga (HTTP 500).
  - `GET /health`: Endpoint verifikasi kesiapan model dan versi pustaka Scikit-Learn.
  - `GET /metadata`: Menyediakan daftar 15 merek valid, pemetaan kecepatan bus per generasi, dan metrik data uji.
  - `POST /predict`: Menerima spesifikasi hardware, memanggil fungsi inferensi, dan mengembalikan estimasi harga beserta interval kuantil P10 dan P90.

### B. `ml-service/ram_utils.py` & `ram_price_app/ram_utils.py`
- **Peran & Tanggung Jawab:**
  Modul pustaka utilitas logika Machine Learning murni (independen dari framework web).
- **Fungsi & Blok Kunci:**
  - `load_bundle(path)`: Membuka dan membaca berkas model biner serialisasi (`.pkl`) menggunakan `pickle.load()` dalam mode binary read (`rb`).
  - `predict_price(bundle, spec)`:
    1. Mengonversi dictionary spesifikasi menjadi DataFrame satu baris dengan urutan fitur yang sesuai `meta["features"]`.
    2. Menjalankan pra-pemrosesan data menggunakan pipeline `prep` (`ColumnTransformer`).
    3. Mengekstrak 300 pohon keputusan dari objek model Random Forest (`pipe.named_steps["m"]`).
    4. Menghitung prediksi pada skala logaritmik dan membalikkannya ke USD riil via `np.expm1()`.
    5. Menghitung titik estimasi utama (mean ensemble) serta batas kuantil persentil ke-10 (P10) dan ke-90 (P90).
  - `format_rupiah(x)`: Memformat angka numerik menjadi string mata uang Rupiah (`Rp X.XXX.XXX`).

### C. `ram_price_app/train_model.py`
- **Peran & Tanggung Jawab:**
  Skrip end-to-end untuk pelatihan ulang dan eksperimen pemodelan Machine Learning dari data mentah hingga penyimpanan model biner.
- **Tahapan Utama:**
  - **Tahap 1 (Data Ingestion):** Membaca dataset mentah `ram_pricing_intelligence_2026.csv` (2.899 baris).
  - **Tahap 2 (Data Cleaning & Regex):** Membuang listing abnormal (aksesoris, heatsink, barang rongsok, DDR3) dan mengekstrak frekuensi kecepatan bus, kapasitas total kit, form factor, dan ECC dari teks judul listing menggunakan regex.
  - **Tahap 3 (Data Standardization):** Mengelompokkan merek ke dalam 14 merek utama + 'Lainnya' dan kondisi barang ke 4 kategori (Baru, Bekas, Open box, Refurbished). Mengekspor data bersih ke `ram_clean.csv` (2.700 baris).
  - **Tahap 4 (Target Transform & Splitting):** Melakukan transformasi `y = np.log1p(df["price"])` untuk mengatasi skewness harga, lalu membagi data 80% train dan 20% test.
  - **Tahap 5 (Comparative Modeling):** Menguji 4 algoritma kandidat (Ridge Regression, Decision Tree, Random Forest, HistGradientBoosting) dengan 5-fold cross validation.
  - **Tahap 6 (Evaluation & Serialization):** Mengevaluasi model pada data uji USD ($MAE = \$53.286$, $RMSE = \$253.976$, $R^2_{\text{log}} = 0.897$, $\text{Median APE} = 9.096\%$). Melatih ulang Random Forest pada seluruh data bersih dan menyimpannya ke `ram_model.pkl` dan `meta.json`.

---

## 2. Direktori Backend Laravel (`laravel-app/app/`)

### A. `app/Services/MLService.php`
- **Peran & Tanggung Jawab:**
  Kelas servis penghubung HTTP antara aplikasi Laravel dan microservice FastAPI Python.
- **Metode Kunci:**
  - `detectPortConflict()`: Memeriksa apakah host dan port Laravel identik dengan `ML_SERVICE_URL` untuk mencegah deadlock single-thread server lokal.
  - `checkHealth()`: Mengirimkan HTTP GET ke endpoint `/health` FastAPI dengan `connectTimeout(3)` dan `timeout(15)`.
  - `getMetadata()`: Mengambil kamus metadata kategori dan metrik dari FastAPI.
  - `predict(array $spec)`: Mengirimkan payload JSON spesifikasi ke FastAPI `/predict`, menangani respon sukses, error validasi 422, atau pengecualian koneksi/timeout.

### B. `app/Http/Controllers/PredictionController.php`
- **Peran & Tanggung Jawab:**
  Controller antarmuka kalkulator prediksi.
- **Metode Kunci:**
  - `health()`: Merespon request AJAX pengecekan status kesiapan ML service dari frontend.
  - `predict(PredictionRequest $request)`: Menerima input tervalidasi, memanggil `MLService::predict()`, menghitung konversi kurs USD ke IDR, menyematkan flag peringatan kapasitas server, dan menyajikan respon JSON terformat.

### C. `app/Services/DataService.php`
- **Peran & Tanggung Jawab:**
  Penyedia data analitik empiris dan statistik deskriptif untuk halaman-halaman portofolio.
- **Metode Kunci:**
  - `getMetadata()`: Membaca berkas `meta.json`.
  - `getVisualizationData()`: Membaca berkas `visualization_data.json`.
  - `getSummaryStats()`: Menyediakan ringkasan statistik (N=2.700, min $10, median $160, mean $244.45, max $6.000).
  - `getMarketAnalytics()`: Menyiapkan dataset untuk 5 grafik Chart.js pada halaman Analisis.
  - `getDatasetCharts()`: Menyiapkan dataset grafik komposisi untuk halaman Dataset.
  - `getModelVisualizations()`: Menyiapkan koordinat scatter plot dan APE error tiers untuk halaman Model.
  - `getDatasetPreview(limit)`: Membaca 25 baris pertama dari `ram_clean.csv`.

### D. `app/Http/Requests/PredictionRequest.php`
- **Peran & Tanggung Jawab:**
  Validasi form request untuk parameter spesifikasi RAM.
- **Fitur Kunci:**
  - `authorize()`: Mengizinkan akses publik tanpa autentikasi.
  - `rules()`: Memvalidasi 8 parameter dengan whitelist kategori dan batasan numerik min-max.
  - `messages()`: Menyediakan pesan error validasi dalam Bahasa Indonesia yang informatif.
  - `failedValidation()`: Memastikan respon error dikembalikan dalam format JSON 422 standar.

---

## 3. Direktori Tampilan Blade & Skrip Visualisasi (`laravel-app/resources/views/`)

### A. `resources/views/prediction/index.blade.php`
- **Peran:** Halaman kalkulator prediksi harga RAM.
- **Logika JavaScript:**
  - Dynamic Bus Speed Dropdown: Menyesuaikan opsi kecepatan MHz berdasarkan generasi DDR4 atau DDR5.
  - Quick Presets: Pilihan cepat untuk konfigurasi populer (Gaming DDR5, Budget DDR4, Server Workstation).
  - Reaktif Feature Vector: Memperbarui chip ringkasan spesifikasi pada kartu RAM-Bot.
  - Health Check: Memanggil `prediction.health` dan memperbarui badge status.
  - Inference Execution: Mengirim AJAX request ke `prediction.predict`, memicu laser scanning animation, dan menampilkan kartu hasil estimasi holografis.

### B. `resources/views/analysis/index.blade.php`
- **Peran:** Halaman visualisasi analitik tren pasar RAM.
- **Logika JavaScript (Chart.js):**
  - Mengambil data melalui `@json($analytics)`.
  - `chartPriceDist`: Histogram sebaran harga per tier USD (right-skewed distribution).
  - `chartCapacity`: Diagram batang median harga per kapasitas GB.
  - `chartGenCond`: Diagram batang terkelompok DDR4 vs DDR5 per kondisi fisik.
  - `chartBrand`: Diagram batang horizontal peringkat valuasi merek RAM.
  - `chartFormFactor`: Diagram donat pangsa pasar modul Desktop, Laptop, dan Server.

### C. `resources/views/model/index.blade.php`
- **Peran:** Halaman evaluasi performa model Machine Learning.
- **Logika JavaScript (Chart.js):**
  - `chartActualVsPred`: Scatter plot harga aktual vs prediksi pada 540 sampel uji dengan garis ideal $y=x$.
  - `chartErrorDist`: Diagram batang sebaran tingkat galat Absolute Percentage Error (APE Tiers).
  - `chartImportance`: Diagram batang horizontal 15 fitur paling berpengaruh berdasarkan reduksi impuritas Gini.

### D. `resources/views/dataset/index.blade.php`
- **Peran:** Halaman transparansi data engineering dan pratinjau dataset bersih.
- **Logika JavaScript & Blade:**
  - `chartDataCap`: Distribusi kapasitas RAM pada data latih.
  - `chartDataGen`: Proporsi keseimbangan kelas DDR4 vs DDR5.
  - Tabel Pratinjau: Menampilkan 25 baris data nyata dari `ram_clean.csv`.

---
*Dokumentasi ini disusun untuk memudahkan mahasiswa, pengembang, dan evaluator dalam memahami seluruh arsitektur sistem.*

