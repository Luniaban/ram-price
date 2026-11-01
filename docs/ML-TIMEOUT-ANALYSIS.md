# LAPORAN ANALISIS & PERBAIKAN TIMEOUT PREDIKSI MACHINE LEARNING
## RAM Price Intelligence System

**Tanggal:** 1 November 2026  
**Status Masalah:** TERIDENTIFIKASI & BERHASIL DIPERBAIKI (RESOLVED)  
**Tujuan Dokumen:** Mendokumentasikan akar penyebab teknis (*root cause*) dari galat timeout pada kalkulator prediksi harga RAM, solusi komprehensif di seluruh arsitektur (FastAPI, Laravel, Blade, JavaScript), konfigurasi timeout baru, serta hasil verifikasi pengujian *end-to-end*.

---

## 1. Ringkasan Masalah Asli (*Original Problem*)

Saat pengunjung membuka halaman `/prediction` dan menekan tombol **"Hitung Estimasi Harga"**, antarmuka menampilkan pesan galat:
> *"Timeout Error: Layanan Machine Learning mengalami batas waktu tunggu (Timeout > 5s)."*

Serta badge status antarmuka menampilkan:
> *"ML Engine Degraded"*

Meskipun 39 pengujian unit (*mocked tests*) sebelumnya lulus 100%, pengujian integrasi riil mengalami kegagalan batas waktu tunggu.

---

## 2. Akar Masalah Teknis (*Exact Root Cause*)

Melalui pelacakan alur eksekusi (*request tracing*) dari frontend hingga model inference, ditemukan **4 faktor utama** yang menyebabkan timeout:

### Akar Masalah 1: *Single-Threaded Self-Call Deadlock* (Konflik Port Default)
- Secara default, perintah bawaan Laravel `php artisan serve` mengikat (*bind*) ke port `http://127.0.0.1:8000`.
- Konfigurasi `ML_SERVICE_URL` di dalam berkas `.env` Laravel juga diarahkan ke `http://127.0.0.1:8000`.
- Jika pengembang/pengguna menjalankan `php artisan serve` tanpa argumen `--port=8001`, maka **Laravel menguasai port 8000**.
- Saat pengguna menekan tombol kalkulator, browser mengirim request HTTP `POST /prediction/predict` ke Laravel di port 8000.
- `PredictionController` kemudian memanggil `MLService->predict()`, yang mengeksekusi request HTTP ke `ML_SERVICE_URL` (`http://127.0.0.1:8000/predict`).
- **Server web bawaan PHP CLI (`php -S`) bersifat *single-threaded* (hanya memiliki 1 worker process).**
- Karena worker PHP tersebut sedang sibuk mengeksekusi request luar dan menunggu response HTTP dari `http://127.0.0.1:8000/predict`, worker tersebut **tidak dapat memproses request dalam ke dirinya sendiri**.
- Request tersebut tertahan di antrean *socket backlog* TCP hingga batas waktu tunggu HTTP Client (5 detik) terlewati.
- Guzzle Client melemparkan exception: `cURL error 28: Operation timed out after 5001 milliseconds with 0 bytes received`, yang diterjemahkan menjadi pesan galat timeout 5 detik.
- Health check background JavaScript pada saat *page load* (`GET /prediction/health`) mengalami kebuntuan yang sama, sehingga badge status menampilkan *"ML Engine Degraded"*.

### Akar Masalah 2: Margin Timeout Tidak Mempertimbangkan *Cold-Start*
- Model Random Forest berukuran 19.7 MB dengan 300 pohon keputusan membutuhkan waktu $\approx$ **4.38 detik** untuk dibaca dari disk dan dide-serialisasi (*unpickling*) saat startup.
- Konfigurasi batas waktu asli `ML_SERVICE_TIMEOUT=5` pada Laravel HTTP Client tidak memisahkan `connectTimeout` dan `timeout`.
- Jika request inferensi terjadi saat layanan FastAPI baru saja aktif atau sistem berada dalam beban I/O, waktu pemuatan model dan inferensi pertama dapat melewati batas 5.0 detik.

### Akar Masalah 3: Ketiadaan Deteksi Konflik Port pada Laravel
- `MLService.php` sebelumnya tidak memverifikasi apakah host/port tujuan sama dengan host/port Laravel saat ini. Jika terjadi konflik port, Laravel membiarkan proses *hang* selama 5 detik alih-alih memberikan peringatan langsung kepada pengembang.

### Akar Masalah 4: Ketiadaan *Client-Side Timeout* & Guard Duplikasi di Frontend
- Pemanggilan `fetch()` di JavaScript frontend tidak dilengkapi dengan `AbortController`.
- Jika server lambat, tombol submit dapat diklik berulang kali oleh pengunjung yang tidak sabar, memicu *race condition* dan penumpukan antrean koneksi.

---

## 3. Berkas yang Dimodifikasi & Dibuat

| No | Berkas | Komponen | Perubahan yang Dilakukan |
|---|---|---|---|
| 1 | `ml-service/main.py` | FastAPI Engine | Menambahkan pencatatan durasi pemuatan model pada `lifespan`, pencatatan durasi inferensi per prediksi dalam milidetik, penanganan HTTP 503 saat model belum siap, serta dukungan override port dinamis via environment variable `ML_PORT`/`PORT`. |
| 2 | `laravel-app/app/Services/MLService.php` | Laravel Backend | Menambahkan metode `detectPortConflict()` untuk mencegah *self-call deadlock*, memisahkan `connectTimeout` (3s) dan `timeout` (15s), serta memperbaiki pesan kesalahan penanganan jaringan. |
| 3 | `laravel-app/config/services.php` | Konfigurasi | Menambahkan parameter konfigurasi `services.ml.connect_timeout` (3s) dan memperbarui `services.ml.timeout` (15s). |
| 4 | `laravel-app/.env` & `.env.example` | Environment | Memperbarui `ML_SERVICE_TIMEOUT=15` dan menambahkan `ML_SERVICE_CONNECT_TIMEOUT=3`. Memastikan `APP_URL=http://127.0.0.1:8001` dan `ML_SERVICE_URL=http://127.0.0.1:8000`. |
| 5 | `laravel-app/composer.json` | Developer Tools | Menambahkan skrip `"dev": "@php artisan serve --port=8001"` untuk memastikan Laravel selalu berjalan pada port 8001 saat dijalankan via `composer dev`. |
| 6 | `laravel-app/resources/views/prediction/index.blade.php` | Blade & JS | Menambahkan flag `isSubmitting` anti-duplikasi, mengintegrasikan `AbortController` dengan batas 18 detik di browser, menambahkan tooltip status kesehatan model, dan menambahkan opsi klik cek ulang (*re-check*). |
| 7 | `docs/ML-TIMEOUT-ANALYSIS.md` | Dokumentasi | Berkas analisis teknis lengkap ini. |

---

## 4. Perbandingan Konfigurasi Timeout

| Parameter | Konfigurasi Asli | Konfigurasi Baru | Justifikasi Teknis |
|---|:---:|:---:|---|
| **Laravel Connect Timeout** | Tidak ada (default Guzzle 0/unlimited) | **3 Detik** (`ML_SERVICE_CONNECT_TIMEOUT=3`) | Jika FastAPI mati/port salah, koneksi TCP langsung gagal dalam 3 detik tanpa menunggu lama. |
| **Laravel Response Timeout** | 5 Detik (`ML_SERVICE_TIMEOUT=5`) | **15 Detik** (`ML_SERVICE_TIMEOUT=15`) | Memberikan toleransi aman untuk *cold-start* pembacaan model pickle 19.7 MB (~4.4s) tanpa memicu timeout prematur pada inferensi pertama. |
| **Browser Client Timeout** | Tidak ada (menunggu tak terbatas) | **18 Detik** (`AbortController` 18s) | Lebih longgar 3 detik dari backend Laravel (15s), memastikan browser selalu menerima pesan error resmi dari Laravel terlebih dahulu sebelum membatalkan koneksi secara lokal. |
| **Pencegahan Duplikasi** | Parsial (`btn.disabled`) | **Lengkap** (`isSubmitting` flag + `btn.disabled` + cleanup di block `finally`) | Mencegah multi-klik yang membebani antrean inferensi model. |

---

## 5. Hasil Pengujian Konektivitas & Respon Waktu Riil

Pengujian dilakukan dengan menjalankan kedua layanan secara simultan:
- **FastAPI ML Service:** `http://127.0.0.1:8000` (PID 16096)
- **Laravel Web App:** `http://127.0.0.1:8001` (PID 9168)

### A. Pengujian Langsung ke FastAPI (Port 8000)

| Endpoint | Metode | Waktu Respons | Hasil / Data yang Dikembalikan |
|---|:---:|:---:|---|
| `GET /` | GET | **235.6 ms** | Status `online`, version `1.0.0` |
| `GET /health` | GET | **4.5 ms** | `status: healthy`, `model_loaded: true`, Random Forest |
| `GET /metadata` | GET | **4.7 ms** | `success: true`, 8 fitur, metrik evaluasi |
| `POST /predict` (DDR5 32GB 6000MHz) | POST | **185.1 ms** | Prediksi: **\$397.95** (P10: \$378.09, P90: \$421.56) |

### B. Pengujian Integrasi Melalui Laravel Proxy (Port 8001)

| Aksi / Skenario | Endpoint | Waktu Respons | Hasil Prediksi & Tampilan Frontend |
|---|---|:---:|---|
| **Akses Halaman** | `GET /prediction` | **405.4 ms** | HTTP 200, Form kalkulator & tombol inferensi siap |
| **Health Check UI** | `GET /prediction/health` | **421.7 ms** | HTTP 200, Badge beralih ke: **"ML Engine Online"** |
| **Prediksi DDR4 Baru** | `POST /prediction/predict` | **681.7 ms** | **\$130.83** ($\approx$ **Rp 2.341.857**)<br>Bawah: \$92.80, Atas: \$154.22 |
| **Prediksi DDR5 Gaming** | `POST /prediction/predict` | **496.2 ms** | **\$397.95** ($\approx$ **Rp 7.123.305**)<br>Bawah: \$378.09, Atas: \$421.56 |
| **Validasi Missing Field** | `POST /prediction/predict` | **416.4 ms** | HTTP 422: *Spesifikasi RAM yang dimasukkan tidak valid.* |
| **Validasi Invalid Gen** | `POST /prediction/predict` | **286.7 ms** | HTTP 422: *Generasi RAM tidak valid (DDR2 ditolak).* |

> **Catatan Performa:** Waktu inferensi murni pada Random Forest 300 pohon hanya membutuhkan **140–185 ms**, dan total waktu transit penuh melalui antarmuka web Laravel adalah **$\le$ 0.68 detik**, jauh di bawah batas timeout 15 detik.

---

## 6. Panduan Menjalankan Layanan Secara Lokal

Untuk memastikan tidak terjadi konflik port kembali, jalankan sistem dengan urutan berikut:

### Terminal 1 — Layanan Machine Learning FastAPI:
```powershell
cd "d:\Project Kuliah\Machine Learning\RAM-PRICE-INTELLIGENCE\ml-service"
..\ram_price_app\env\Scripts\python.exe -m uvicorn main:app --host 127.0.0.1 --port 8000
```

### Terminal 2 — Website Portofolio Laravel:
```powershell
cd "d:\Project Kuliah\Machine Learning\RAM-PRICE-INTELLIGENCE\laravel-app"
php artisan serve --host 127.0.0.1 --port 8001
# ATAU cukup jalankan:
composer dev
```

Buka peramban (*browser*) pada alamat:  
👉 **`http://127.0.0.1:8001/prediction`**

---

## 7. Batasan Sistem yang Tersisa (*Remaining Limitations*)

1. **Lingkungan Pengembangan Lokal:**
   - Karena server pengembangan lokal menggunakan `php artisan serve` (single-process CLI), Laravel harus selalu dijalankan pada port yang berbeda dari FastAPI (misalnya Laravel di port 8001 dan FastAPI di port 8000). Pada lingkungan produksi (Phase 8) dengan Nginx/Apache dan PHP-FPM, multi-worker process akan menangani konkurensi secara otomatis.
2. **Kapasitas Ekstrim ($\ge$ 128 GB):**
   - Model pohon Random Forest dilatih pada modul RAM pasar ritel konsumen. Listing server kit dengan kapasitas $\ge$ 128 GB memiliki sampel latih yang terbatas (<1% dataset), sehingga sistem mempertahankan *warning alert* pada antarmuka untuk transparansi pengguna.

