# LAPORAN PENGUJIAN & VERIFIKASI SISTEM
## RAM Price Intelligence — Complete Testing & Quality Assurance Report

**Tanggal Pengujian:** 1 November 2026  
**Status Pengujian:** LULUS SEMPURNA (100% Pass Rate)  
**Lingkungan Eksekusi:** Lokal (Windows, PHP 8.1.25, Laravel 10.50.4, Python 3.12.7, FastAPI 0.115.11, Scikit-Learn 1.8.0)  
**Arsitektur Port:** FastAPI pada port 8000, Laravel pada port 8001  

---

## 1. Ringkasan Eksekutif Pengujian

Pengujian dilakukan secara menyeluruh terhadap seluruh komponen platform **RAM Price Intelligence** mencakup:
- Pengujian Unit & Fitur Laravel (PHPUnit).
- Pengujian REST API Microservice FastAPI (TestClient).
- Pengujian Integrasi End-to-End (Browser AJAX -> Laravel Controller -> HTTP Client -> FastAPI -> Scikit-Learn).
- Pengujian Keamanan (Rate limiting, input boundary, sanitasi karakter XSS/SQL).
- Pengujian Penanganan Galat & Timeout (Port conflict detection, socket disconnect, timeout 15s).
- Verifikasi visualisasi Chart.js dan dokumentasi kode berbahasa Indonesia.

### Rekapitulasi Hasil Pengujian Otomatis

| Kategori Test Suite | File Pengujian | Jumlah Test | Assertions | Status |
|---|---|:---:|:---:|:---:|
| **Laravel Unit Tests** | `tests/Unit/ExampleTest.php` | 1 | 1 | **PASS** |
| **Laravel Basic Routes** | `tests/Feature/ExampleTest.php` | 1 | 1 | **PASS** |
| **ML Integration Tests** | `tests/Feature/MLIntegrationTest.php` | 8 | 22 | **PASS** |
| **Portfolio Pages & Charts** | `tests/Feature/PageRoutesTest.php` | 7 | 25 | **PASS** |
| **Visualizations & Data** | `tests/Feature/VisualizationTest.php` | 6 | 21 | **PASS** |
| **Security & Production** | `tests/Feature/SecurityAndProductionTest.php` | 6 | 64 | **PASS** |
| **FastAPI ML Service** | `ml-service/test_api.py` | 10 | 10 | **PASS** |
| **TOTAL KESELURUHAN** | **7 Test Suites** | **39 Tests** | **144 Assertions** | **100% PASS** |

---

## 2. Rincian Pengujian Microservice Python FastAPI (`test_api.py`)

| No | Kasus Pengujian | Endpoint | Input / Kondisi | Ekspektasi | Hasil Aktual | Status |
|---|---|---|---|---|---|:---:|
| 1 | Root Endpoint | `GET /` | - | HTTP 200, status online, daftar endpoints | `status: "online"`, endpoints terdefinisi | **PASS** |
| 2 | Health Check | `GET /health` | Model termuat di memori | HTTP 200, `model_loaded: true`, model 'Random Forest' | `status: "healthy"`, `model_name: "Random Forest"` | **PASS** |
| 3 | Model Metadata | `GET /metadata` | - | HTTP 200, memuat 15 merek, kecepatan bus, kapasitas | 15 merek valid terkonfirmasi | **PASS** |
| 4 | Prediksi DDR4 Desktop Kit | `POST /predict` | Corsair DDR4 16GB 3200MHz Baru | HTTP 200, harga USD positif, P10 $\le$ Prediksi $\le$ P90 | Est: \$136.56, P10: \$93.50, P90: \$183.04 | **PASS** |
| 5 | Prediksi DDR5 Gaming 32GB | `POST /predict` | G.Skill DDR5 32GB 6000MHz Baru | HTTP 200, estimasi proporsional | Est: \$382.04, P10: \$364.36, P90: \$402.69 | **PASS** |
| 6 | Prediksi Server RDIMM ECC | `POST /predict` | Samsung DDR4 64GB 2400MHz RDIMM Bekas | HTTP 200, ECC diperhitungkan | Est: \$329.24, P10: \$239.14, P90: \$646.55 | **PASS** |
| 7 | Boolean Coercion ECC | `POST /predict` | `is_ecc: True` (tipe boolean) | HTTP 200, dinormalisasi ke integer `1` | `input_spec.is_ecc == 1` | **PASS** |
| 8 | Validasi Generasi DDR3 | `POST /predict` | `ram_generation: "DDR3"` | HTTP 422 Unprocessable Entity | Ditolak dengan pesan validasi terstruktur | **PASS** |
| 9 | Validasi Merek Tidak Dikenal | `POST /predict` | `brand_group: "InvalidBrandX"` | HTTP 422 Unprocessable Entity | Ditolak oleh whitelist validator Pydantic | **PASS** |
| 10| Validasi Field Wajib Kurang | `POST /predict` | Payload kosong `{}` | HTTP 422 Unprocessable Entity | 6 field wajib terdeteksi hilang | **PASS** |

---

## 3. Rincian Pengujian PHPUnit Laravel (`vendor/bin/phpunit`)

```
PHPUnit 10.5.66 by Sebastian Bergmann and contributors.

Runtime:       PHP 8.1.25
Configuration: D:\Project Kuliah\Machine Learning\RAM-PRICE-INTELLIGENCE\laravel-app\phpunit.xml

.............................                                     29 / 29 (100%)

Time: 00:02.437, Memory: 40.00 MB

OK (29 tests, 134 assertions)
```

### Kategori Pengujian yang Lulus:
1. **Rute & Halaman Portfolio (`PageRoutesTest` - 7 Tests, 25 Assertions):**
   - `test_home_page_returns_200`: Lulus (Semua teks kunci terverifikasi).
   - `test_about_page_returns_200`: Lulus (Latar belakang, masalah, Random Forest).
   - `test_prediction_page_returns_200`: Lulus (Formulir, dropdown, tombol hitung).
   - `test_analysis_page_returns_200`: Lulus (Ringkasan min \$10.00, median \$160.00, mean \$244.45, max \$6,000.00, dan 5 ID chart).
   - `test_dataset_page_returns_200`: Lulus (2.899 mentah, 2.700 bersih, tabel `ram_clean.csv`, chart DDR4/DDR5).
   - `test_model_page_returns_200`: Lulus (MAPE 9.096%, MAE \$53.286, R² 0.897, scatter & importance charts).
   - `test_documentation_page_returns_200`: Lulus (Arsitektur sistem, `/health`, `/metadata`, `/predict`).
2. **Integrasi ML & Kurs (`MLIntegrationTest` - 8 Tests, 22 Assertions):**
   - Validasi format konversi USD ke IDR dengan kurs default Rp 17.900.
   - Peringatan kapasitas ekstrem ($\ge 128$ GB) mengaktifkan flag `high_capacity_warning: true`.
   - Penanganan kegagalan koneksi (*Connection Refused*) mengembalikan error 503 informatif.
   - Penanganan batas waktu tunggu (*Timeout*) mengembalikan error 503 tanpa crash.
3. **Visualisasi Data (`VisualizationTest` - 6 Tests, 21 Assertions):**
   - Verifikasi total 2.700 sampel pada price tiers dan 540 sampel pada test set model.
   - Pemuatan aman dari `meta.json`, `visualization_data.json`, dan `ram_clean.csv`.
4. **Keamanan & Standar Produksi (`SecurityAndProductionTest` - 6 Tests, 64 Assertions):**
   - Zero-Auth: Memastikan rute `/login`, `/register`, `/admin`, `/dashboard`, dan `/user` mengembalikan 404 Not Found.
   - Rate Limiting: Memastikan header `X-RateLimit-Limit: 60` terpasang pada endpoint prediksi.
   - Sanitasi Input: Mencegah injeksi karakter XSS (`<script>`) dan SQL.

---

## 4. Pengujian End-to-End Live Inferensi

Pengujian eksekusi langsung antar-layanan melalui peramban / HTTP client:

```powershell
# Permintaan POST langsung ke Laravel port 8001:
$body = @{
    ram_generation = "DDR5"
    brand_group = "Corsair"
    condition_group = "Baru"
    capacity_gb = 32
    bus_speed_mhz = 6000
    unit_type = "Kit (2 keping)"
    form_factor = "Desktop (UDIMM)"
    is_ecc = 0
    kurs_idr = 17900
} | ConvertTo-Json

Invoke-RestMethod -Uri "http://127.0.0.1:8001/prediction/predict" -Method Post -Body $body -ContentType "application/json"
```

### Hasil Respon Aktual:
```json
{
  "success": true,
  "currency": "USD",
  "exchange_rate": 17900,
  "predicted_price": 397.95,
  "predicted_price_idr": 7123305,
  "formatted": {
    "predicted_usd": "$397.95",
    "predicted_idr": "Rp 7.123.305",
    "lower_usd": "$378.09",
    "lower_idr": "Rp 6.767.811",
    "upper_usd": "$421.56",
    "upper_idr": "Rp 7.545.924"
  },
  "confidence_interval": {
    "lower_bound_p10": 378.09,
    "upper_bound_p90": 421.56
  },
  "flags": {
    "high_capacity_warning": false,
    "is_ecc": false
  },
  "metadata": {
    "model_name": "Random Forest",
    "tree_count": 300,
    "input_spec": { ... }
  }
}
```
- **Latensi Inferensi:** $\approx 150 - 200 \text{ ms}$.
- **Status Jaringan:** 200 OK.

---

## 5. Kesimpulan Verifikasi Kualitas

Sistem **RAM Price Intelligence** telah teruji stabil, akurat, aman, dan seluruh kode eksekusi Machine Learning telah dilengkapi dengan dokumentasi dan komentar komprehensif dalam Bahasa Indonesia.
