# LAPORAN PENGUJIAN SISTEM (PHASE 7 TEST REPORT)
## RAM Price Intelligence System

**Tanggal Pengujian:** 1 November 2026  
**Status Pengujian:** LULUS SEMPURNA (100% Pass Rate)  
**Lingkungan:** Lokal (Windows, PHP 8.1.25, Laravel 10.50.4, Python 3.12.7, FastAPI 0.115.11)  
**Dokumen Referensi:** [PRD.md](file:///d:/Project%20Kuliah/Machine%20Learning/RAM-PRICE-INTELLIGENCE/PRD.md) (Bagian 10, 11, 13, 14)

---

## 1. Ringkasan Eksekutif

Pengujian Phase 7 bertujuan untuk melakukan verifikasi menyeluruh terhadap seluruh komponen platform **RAM Price Intelligence** sebelum persiapan *deployment* produksi (Phase 8). Pengujian mencakup:
- Seluruh rute website dan navigasi publik.
- Responsivitas tampilan seluler (*mobile responsiveness*).
- Alur kerja inferensi dan prediksi harga (*prediction workflow*).
- Keamanan API (*API security, rate limiting, input sanitization*).
- Penanganan galat (*error handling* untuk 404, 405, 422, 503).
- Kesiapan konfigurasi produksi (*production configuration caching*).

### Ringkasan Hasil Pengujian Otomatis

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

## 2. Pengujian Rute Website (*All Website Routes*)

Setiap rute portofolio diuji untuk memastikan kode status HTTP 200, integrasi komponen antarmuka, ketiadaan galat 500, serta kepatuhan ketat terhadap aturan PRD (tanpa autentikasi, tanpa dashboard admin).

| No | Rute URL | Nama Halaman | Status HTTP | Elemen Kunci yang Terverifikasi |
|---|---|---|:---:|---|
| 1 | `/` | Home | **200 OK** | Hero section, statistik 2.700 baris, 300 pohon, 9.1% error, CTA ke kalkulator |
| 2 | `/about` | Tentang Proyek | **200 OK** | Latar belakang, rumusan masalah, metodologi ML, alur sistem 2-tier |
| 3 | `/prediction` | Kalkulator Prediksi | **200 OK** | Form 8 spesifikasi, badge live health check, currency toggle, kartu hasil |
| 4 | `/analysis` | Analisis Pasar | **200 OK** | Ringkasan min/med/mean/max, 5 chart visualisasi Chart.js, insight pasar |
| 5 | `/dataset` | Eksplorasi Data | **200 OK** | Metrik 2.899 mentah / 2.700 bersih, 2 chart sebaran, tabel 25 baris ram_clean |
| 6 | `/model` | Performa Model | **200 OK** | Tabel komparasi 5 model (MAE/MSE/RMSE/R²), Scatter plot aktual vs pred, APE tiers, Top 15 importances |
| 7 | `/documentation`| Dokumentasi Sistem | **200 OK** | Spesifikasi API REST, arsitektur microservice, diagram alur data, panduan request |
| 8 | `/prediction/health`| Health API Proxy | **200 OK** | Response status FastAPI `{status: ok, model_loaded: true}` |
| 9 | `/prediction/predict`| Inference API Proxy | **200 OK** | Validasi input, pemanggilan ML service, konversi kurs USD ke IDR |

### Kepatuhan Rute Tanpa Akun Pengguna (*Zero-Auth Compliance*)
Sesuai batasan PRD (tidak boleh ada login, registrasi, atau admin dashboard), rute berikut dipastikan **tidak terdaftar dan mengembalikan HTTP 404**:
- `GET /login` $\to$ **404 Not Found** (PASS)
- `GET /register` $\to$ **404 Not Found** (PASS)
- `GET /admin` $\to$ **404 Not Found** (PASS)
- `GET /dashboard` $\to$ **404 Not Found** (PASS)
- `GET /user` $\to$ **404 Not Found** (PASS)
- `GET /unknown-random-route` $\to$ **404 Not Found** (PASS)

---

## 3. Pengujian Responsivitas Seluler (*Mobile Responsiveness*)

Pengujian dilakukan untuk memastikan antarmuka tetap proporsional dan mudah digunakan pada berbagai resolusi layar:

| Aspek Pengujian | Kriteria Desain | Hasil Verifikasi |
|---|---|:---:|
| **Viewport Meta Tag** | `<meta name="viewport" content="width=device-width, initial-scale=1.0">` | **PASS** |
| **Mobile Navigation** | Tombol hamburger `#mobile-menu-btn` & container dropdown `#mobile-menu` terpasang | **PASS** |
| **Grid Breakpoints** | Kartu berpindah dari 1 kolom (`grid-cols-1`) pada mobile ke 2/4 kolom pada desktop | **PASS** |
| **Table Overflow** | Semua tabel data dibungkus dalam `overflow-x-auto` mencegah horizontal layout shift | **PASS** |
| **Chart Containers** | Elemen Chart.js menggunakan `maintainAspectRatio: false` dengan batasan tinggi fleksibel | **PASS** |
| **Form Inputs** | Ukuran elemen select dan tombol nyaman diakses pada perangkat layar sentuh | **PASS** |

---

## 4. Pengujian Alur Prediksi (*Prediction Workflow*)

Alur kerja inferensi diuji secara *end-to-end* menggunakan data spesifikasi nyata:

1. **Kasus Uji Standar DDR4 (Desktop):**
   - Input: DDR4, Corsair, Baru, 16 GB, 3200 MHz, Single, Desktop (UDIMM), Non-ECC.
   - Hasil: HTTP 200, Estimasi \$136.56 ($\approx$ Rp 2.444.424), P10: \$93.50, P90: \$183.04.
   - Verifikasi UI: Kartu hasil muncul dengan format mata uang USD & IDR yang rapi.
2. **Kasus Uji Standar DDR5 (Desktop Gaming):**
   - Input: DDR5, Corsair, Baru, 32 GB, 6000 MHz, Kit (2 keping), Desktop (UDIMM), Non-ECC.
   - Hasil: HTTP 200, Estimasi \$382.04 ($\approx$ Rp 6.838.516), P10: \$364.36, P90: \$402.69.
   - Verifikasi UI: Rentang ketidakpastian P10-P90 ditampilkan secara proporsional.
3. **Kasus Uji Server Ekstrim ($\ge$ 128 GB):**
   - Input: DDR4, SK hynix, Bekas, 128 GB, 2400 MHz, Single, Server (RDIMM), ECC.
   - Hasil: HTTP 200, Estimasi \$1,152.49, Warning flag: `is_high_capacity = true`.
   - Verifikasi UI: Alert peringatan warna kuning/amber muncul memberitahukan bahwa kapasitas $\ge$ 128 GB jarang di data latih sehingga estimasi kurang andal.
4. **Tombol Reset:**
   - Menekan tombol *Reset* mengembalikan form ke kondisi awal dan menyembunyikan kartu hasil prediksi.

---

## 5. Pengujian Keamanan API (*API Security*)

Sesuai Bab 10 PRD (*Security Requirements*):

| Parameter Uji | Skenario Pengujian | Hasil Pengujian |
|---|---|:---:|
| **Rate Limiting** | Endpoint `/prediction/predict` dilindungi middleware `throttle:60,1` | **PASS** (Header `X-RateLimit-Limit: 60` & `X-RateLimit-Remaining` terkonfirmasi) |
| **Input Sanitization** | Payload memuat karakter injection `<script>` & SQL syntax | **PASS** (Ditolak oleh FormRequest validasi, HTTP 422) |
| **Out-of-Bound Numbers** | Kapasitas minus, kecepatan bus negatif atau berlebihan (> 10.000 MHz) | **PASS** (Ditolak dengan pesan validasi berbahasa Indonesia) |
| **Model Boundary** | Generasi usang (`DDR3`) yang tidak ada dalam model dilatih | **PASS** (Ditolak dengan HTTP 422) |
| **Information Leakage** | Uji kebocoran path server atau stack trace Python saat error | **PASS** (Tidak ada string `Traceback`, `vendor/laravel`, atau kredensial internal yang bocor) |
| **Method Not Allowed** | Request `GET` ke endpoint `POST /prediction/predict` | **PASS** (Mengembalikan HTTP 405 Method Not Allowed) |

---

## 6. Pengujian Penanganan Galat (*Error Handling Matrix*)

| Kondisi Sistem | Input / Trigger | Ekspektasi Respons | Hasil Aktual | Status |
|---|---|---|---|:---:|
| **Validasi Gagal** | Missing required fields / data tidak valid | HTTP 422 JSON terstruktur | HTTP 422 `{success: false, error: 'Validation Error', details: [...]}` | **PASS** |
| **Layanan ML Mati** | FastAPI dimatikan atau koneksi socket terputus | HTTP 503 Service Unavailable | HTTP 503 `{success: false, message: 'Layanan Machine Learning sedang offline...'}` | **PASS** |
| **Request Timeout** | FastAPI mengalami keterlambatan response > 5 detik | HTTP 503 Service Unavailable | HTTP 503 `{success: false, message: 'ML Service request timed out...'}` | **PASS** |
| **Halaman Tidak Ditemukan** | Mengakses URL tidak terdaftar | HTTP 404 Not Found | Halaman error 404 standar Laravel | **PASS** |
| **Metode HTTP Salah** | Mengakses endpoint POST via GET | HTTP 405 Method Not Allowed | HTTP 405 Method Not Allowed | **PASS** |

---

## 7. Pengujian Kesiapan Produksi (*Production Configuration*)

Untuk memastikan performa optimal saat dihosting pada VPS/Cloud Server di Phase 8, seluruh mekanisme caching Laravel telah diuji:

| Perintah Optimasi Produksi | Fungsi | Hasil Uji Eksekusi |
|---|---|:---:|
| `php artisan config:cache` | Menggabungkan seluruh file konfigurasi menjadi cache tunggal | **SUCCESS** (`Configuration cached successfully`) |
| `php artisan route:cache` | Memetakan seluruh route ke dalam registri bytecode | **SUCCESS** (`Routes cached successfully`) |
| `php artisan view:cache` | Mengompilasi seluruh template Blade ke dalam PHP murni | **SUCCESS** (`Blade templates cached successfully`) |
| `php artisan config:clear` | Pembersihan cache konfigurasi untuk mode pengembangan | **SUCCESS** |

---

## 8. Kesimpulan Phase 7

Seluruh 6 kriteria pengujian Phase 7:
1. All website routes: **LULUS**
2. Mobile responsiveness: **LULUS**
3. Prediction workflow: **LULUS**
4. API security & rate limiting: **LULUS**
5. Error handling: **LULUS**
6. Production configuration: **LULUS**

Aplikasi dinyatakan **Stabil, Aman, dan Siap untuk Tahap Deployment (Phase 8)**.

