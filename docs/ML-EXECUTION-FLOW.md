# DOKUMENTASI ALUR EKSEKUSI MACHINE LEARNING
## RAM Price Intelligence — End-to-End Execution Flow & Arsitektur Sistem

Dokumentasi ini menjelaskan secara mendalam bagaimana data mengalir dari interaksi pengguna di peramban web (*browser*), melalui lapisan validasi Laravel, dikomputasi oleh model Random Forest di microservice FastAPI, hingga ditampilkan kembali ke pengguna.

---

## 1. Diagram Arsitektur & Alur Kerja (Mermaid Flowchart)

```mermaid
sequenceDiagram
    autonumber
    actor Pengguna as Pengguna (Browser)
    participant Blade as Blade UI & JS (Port 8001)
    participant L_Controller as PredictionController.php
    participant L_Request as PredictionRequest.php
    participant L_Service as MLService.php
    participant F_API as FastAPI Service (Port 8000)
    participant Pipe as ColumnTransformer Preprocessing
    participant RF as Random Forest (300 Trees)

    Note over Pengguna,Blade: Tahap 1 & 2: Input Spesifikasi
    Pengguna->>Blade: Buka /prediction & pilih 8 spesifikasi RAM
    Pengguna->>Blade: Klik "Hitung Estimasi Harga"
    
    Note over Blade,L_Request: Tahap 3: Validasi Form Laravel
    Blade->>L_Controller: POST /prediction/predict (AJAX JSON)
    L_Controller->>L_Request: Validasi 8 fitur (Whitelist, Tipe, Min/Max)
    alt Validasi Form Gagal
        L_Request-->>Blade: Return 422 Unprocessable Entity (Pesan Indonesia)
        Blade-->>Pengguna: Tampilkan Kotak Pesan Error Validasi
    end

    Note over L_Controller,F_API: Tahap 4 & 5: Komunikasi HTTP ke FastAPI
    L_Controller->>L_Service: predict($spec)
    L_Service->>F_API: HTTP POST /predict (Connect Timeout 3s, Timeout 15s)
    
    alt FastAPI Offline atau Timeout > 15s
        L_Service-->>L_Controller: Return Failure Array (Timeout / Connection Error)
        L_Controller-->>Blade: Return 503 Service Unavailable
        Blade-->>Pengguna: Tampilkan "Layanan ML Offline / Timeout"
    end

    Note over F_API,RF: Tahap 6, 7 & 8: Preprocessing & Inferensi Model
    F_API->>F_API: Validasi Skema Pydantic V2 (RAMPredictionRequest)
    F_API->>Pipe: prep.transform(DataFrame[meta['features']])
    Pipe-->>RF: Matriks Numerik 29 Dimensi
    RF->>RF: Prediksi pada 300 Pohon (Ensemble Estimators)
    RF->>RF: Inversi Skala: expm1(mean(trees)) & expm1(percentiles)

    Note over RF,Blade: Tahap 9, 10, 11 & 12: Penyerahan Hasil
    RF-->>F_API: (point_usd, lower_p10, upper_p90)
    F_API-->>L_Service: JSON Response (success: true, USD values)
    L_Service-->>L_Controller: Raw Array Hasil Inferensi
    L_Controller->>L_Controller: Konversi USD -> IDR (Kurs default Rp 17.900)
    L_Controller->>L_Controller: Evaluasi Flag Kapasitas (>= 128GB) & ECC
    L_Controller-->>Blade: JSON Terformat (predicted_usd, predicted_idr, formatted strings)
    Blade->>Blade: Render Telemetri Kartu Hasil & Animasi Selesai
    Blade-->>Pengguna: Pengguna Melihat Estimasi Harga Wajar RAM
```

---

## 2. Penjelasan 12 Tahapan Alur Eksekusi

### Tahap 1: Pengguna Membuka Halaman Prediksi Laravel
- **File Terkait:** `resources/views/prediction/index.blade.php`, `app/Http/Controllers/PageController.php`.
- **Fungsi/Metode:** `PageController::prediction()`.
- **Penjelasan:** Pengguna mengakses URL `http://127.0.0.1:8001/prediction`. Laravel memuat tampilan Blade kalkulator interaktif lengkap dengan dropdown spesifikasi yang didukung model. Saat halaman dimuat, skrip JavaScript memicu fungsi `checkMLHealth()` ke rute internal `GET /prediction/health` untuk memverifikasi kesiapan model.

### Tahap 2: Pengguna Mengisi Spesifikasi RAM
- **File Terkait:** `resources/views/prediction/index.blade.php`.
- **Penjelasan:** Pengguna menentukan 8 fitur perangkat keras atau memilih tombol *Quick Preset*:
  1. `ram_generation`: DDR4 atau DDR5.
  2. `form_factor`: Desktop (UDIMM), Laptop (SODIMM), atau Server (RDIMM).
  3. `capacity_gb`: 4 GB hingga 512 GB.
  4. `bus_speed_mhz`: Frekuensi bus (misal 3200 MHz untuk DDR4, 6000 MHz untuk DDR5).
  5. `brand_group`: Merek produsen (14 merek utama atau 'Lainnya').
  6. `condition_group`: Baru, Bekas, Open box, atau Refurbished.
  7. `unit_type`: Kit (2 keping) atau Single (1 keping).
  8. `is_ecc`: 0 (Non-ECC) atau 1 (ECC).
  Pilihan ini secara reaktif memperbarui chip ringkasan *Live Feature Vector* pada kartu maskot RAM-Bot.

### Tahap 3: Laravel Melakukan Validasi Input
- **File Terkait:** `app/Http/Requests/PredictionRequest.php`.
- **Fungsi/Metode:** `PredictionRequest::rules()`, `PredictionRequest::failedValidation()`.
- **Penjelasan:** Saat tombol "Hitung Estimasi Harga" ditekan, formulir dikirim via AJAX POST. Laravel memvalidasi bahwa seluruh parameter ada, nilai kategori berada dalam daftar *whitelist* yang dipelajari model, dan nilai numerik berada dalam batas realistis. Jika tidak valid, dikembalikan respon HTTP 422 JSON dengan rincian pesan error berbahasa Indonesia tanpa menyentuh layanan ML.

### Tahap 4: Laravel Mengirim Request HTTP ke FastAPI
- **File Terkait:** `app/Services/MLService.php`, `app/Http/Controllers/PredictionController.php`.
- **Fungsi/Metode:** `PredictionController::predict()`, `MLService::predict()`.
- **Penjelasan:** Controller memanggil `MLService::predict($spec)`. Layanan ini terlebih dahulu melakukan pengecekan `detectPortConflict()` untuk mencegah deadlock server single-thread. Kemudian, HTTP Client mengirimkan request POST JSON ke `http://127.0.0.1:8000/predict` dengan batas waktu sambungan (`connectTimeout(3)`) dan batas waktu respon (`timeout(15)`).

### Tahap 5: FastAPI Menerima dan Memvalidasi Data
- **File Terkait:** `ml-service/main.py`.
- **Fungsi/Metode:** `main.predict_ram_price()`, model Pydantic `RAMPredictionRequest`.
- **Penjelasan:** FastAPI menerima payload JSON. Pydantic memvalidasi tipe data dan domain nilai. Field validator `normalize_is_ecc` melakukan *type coercion* otomatis untuk nilai boolean (`true`/`false`) menjadi integer (`1`/`0`).

### Tahap 6: Data Disiapkan Sesuai Fitur Model
- **File Terkait:** `ml-service/ram_utils.py` (dan `ram_price_app/ram_utils.py`).
- **Fungsi/Metode:** `predict_price()`.
- **Penjelasan:** Data spesifikasi dimasukkan ke dalam DataFrame Pandas satu baris. Kolom-kolom diurutkan persis sesuai dengan metadata pelatihan:
  ```python
  row = pd.DataFrame([spec])[meta["features"]]
  ```
  Urutan fitur yang konsisten adalah syarat mutlak agar matriks encoder memproses kolom secara tepat.

### Tahap 7: Preprocessing Dilakukan Menggunakan Pipeline yang Benar
- **File Terkait:** `ml-service/ram_utils.py`, `ram_model.pkl`.
- **Fungsi/Metode:** `pipe.named_steps['prep'].transform(row)`.
- **Penjelasan:** Objek `ColumnTransformer` Scikit-Learn menjalankan:
  - `OneHotEncoder`: Mengubah 5 kolom teks kategorikal menjadi vektor biner berekstensi 26 kolom.
  - `SimpleImputer`: Memastikan kolom numerik terbebas dari nilai NaN.
  Hasil transformasi $z$ berupa matriks numerik 29 dimensi siap komputasi.

### Tahap 8: Model Random Forest Menjalankan Prediksi
- **File Terkait:** `ml-service/ram_utils.py`.
- **Fungsi/Metode:** `rf.predict(z)`, loop per-pohon `tree.predict(z)`.
- **Penjelasan:** 
  1. Matriks $z$ diproses oleh 300 pohon keputusan pada named step `'m'`.
  2. Model memprediksi target dalam skala logaritmik $\ln(1 + \text{harga})$.
  3. Nilai dikembalikan ke skala riil USD menggunakan fungsi invers:
     $$\text{Harga USD} = \exp(\text{prediksi}) - 1 = \text{expm1}(\text{prediksi})$$
  4. Titik estimasi dihitung dari mean ensemble, sementara batas bawah (P10) dan batas atas (P90) diambil dari persentil prediksi ke-300 pohon keputusan.

### Tahap 9: Hasil Prediksi Dikembalikan oleh FastAPI
- **File Terkait:** `ml-service/main.py`.
- **Fungsi/Metode:** `predict_ram_price() -> RAMPredictionResponse`.
- **Penjelasan:** FastAPI mencatat latensi inferensi ke file log dan menyusun respon JSON:
  ```json
  {
    "success": true,
    "currency": "USD",
    "predicted_price": 397.95,
    "confidence_interval": {
      "lower_bound_p10": 378.09,
      "upper_bound_p90": 421.56
    },
    "metadata": {
      "model_name": "Random Forest",
      "tree_count": 300,
      "input_spec": { ... }
    }
  }
  ```

### Tahap 10: Laravel Menerima Response API
- **File Terkait:** `app/Services/MLService.php`.
- **Penjelasan:** Laravel HTTP Client menerima respon 200 OK dan mengubahnya menjadi associative array PHP. Jika terjadi kegagalan jaringan atau timeout, `MLService` menangkap `ConnectionException` dan mengembalikan struktur error terpadu.

### Tahap 11: Laravel Mengirim Hasil ke Halaman Blade
- **File Terkait:** `app/Http/Controllers/PredictionController.php`.
- **Penjelasan:** Controller melakukan pengayaan data (*payload enrichment*):
  - Mengalikan harga USD dengan nilai kurs rujukan (misal Rp 17.900) untuk mendapatkan estimasi Rupiah.
  - Memformat string tampilan (misal `$397.95` dan `Rp 7.123.305`).
  - Menyetel flag peringatan jika kapasitas $\ge 128$ GB atau jika modul memiliki ECC.
  - Mengembalikan respon JSON 200 ke browser.

### Tahap 12: Pengguna Melihat Estimasi Harga RAM
- **File Terkait:** `resources/views/prediction/index.blade.php`.
- **Fungsi/Metode:** JavaScript `executePrediction()` callback.
- **Penjelasan:** Antarmuka mematikan animasi loading dan laser pemindai. Kartu telemetri hasil estimasi ditampilkan dengan transisi halus (*smooth animation*), menampilkan titik estimasi utama, batas bawah P10, batas atas P90, perbandingan Rupiah, serta komentar analitik dari asisten RAM-Bot.

---

## 3. Penanganan Kesalahan & Keandalan (Error Handling)

| Jenis Kendala | Lapisan Deteksi | Mekanisme Penanganan |
|---|---|---|
| **Port Conflict (Deadlock)** | `MLService::detectPortConflict()` | Mendeteksi jika Laravel dan FastAPI berada di host/port yang sama pada server single-threaded. Menghentikan request lebih awal dan menginstruksikan pengguna menjalankan port yang berbeda (Laravel 8001, FastAPI 8000). |
| **Layanan ML Offline** | `MLService::predict()` (`ConnectionException`) | Menangkap pesan kegagalan koneksi TCP dan mengembalikan status 503 dengan panduan menyalakan Uvicorn FastAPI. |
| **Batas Waktu Tunggu (Timeout)** | `MLService.php` & Fetch Client JS | Laravel membatasi waktu tunggu ke FastAPI maksimal 15 detik. Browser memiliki batas waktu cadangan 18 detik (`AbortController`). Menghindari antrean menggantung. |
| **Spesifikasi Tidak Valid** | `PredictionRequest.php` & Pydantic | Validasi berlapis (*defense-in-depth*). Input disaring di Laravel sebelum dikirim ke Python, dan diverifikasi kembali oleh Pydantic di FastAPI. |
| **Nilai Ekstrem (> 128 GB)** | `PredictionController.php` | Sistem mendeteksi kit server berkapasitas tinggi dan memunculkan badge peringatan variansi harga tinggi tanpa membatalkan estimasi. |

---
*Dokumentasi ini mencerminkan arsitektur riil dari proyek RAM Price Intelligence.*

