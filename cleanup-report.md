# Cleanup & Integration Audit Report (`cleanup-report.md`)

**Proyek:** RAM Prince (`RamPrince-v.1.1`)  
**Branch Aktif:** `redesign-ui`  
**Tanggal Audit:** 2026-12-02  

---

## 1. Ringkasan Eksekutif

Audit menyeluruh dilakukan terhadap integrasi Laravel Blade, modul JavaScript Vite (`resources/js/*.js`), CSS (`resources/css/app.css`), data analitik (`resources/data/`), serta layanan Machine Learning FastAPI (`ml-service/`). Fokus utama adalah memastikan **zero regression** tanpa mengubah desain UI/UX Positivus yang telah dibuat pengguna.

---

## 2. File yang Dipulihkan (Critical Fix)

| File | Status Sebelumnya | Tindakan | Alasan & Referensi |
| :--- | :--- | :--- | :--- |
| `laravel-app/resources/data/meta.json` | Terhapus (`D` di Git) | Dipulihkan via `git checkout HEAD` | Dibutuhkan oleh `DataService::getMetadata()` untuk daftar merek dan `importance` di `/model`. |
| `laravel-app/resources/data/ram_clean.csv` | Terhapus (`D` di Git) | Dipulihkan via `git checkout HEAD` | Dibutuhkan oleh `DataService::getDatasetPreview(25)` untuk tabel pratinjau di `/dataset`. |
| `laravel-app/resources/data/visualization_data.json` | Terhapus (`D` di Git) | Dipulihkan via `git checkout HEAD` | Dibutuhkan oleh `DataService::getModelVisualizations()` (`scatter_points`, `error_tiers`) dan `VisualizationTest`. |

---

## 3. File yang Dimodifikasi

| File | Perubahan | Alasan |
| :--- | :--- | :--- |
| `laravel-app/resources/js/charts-model.js` | 1. Menormalisasi format koordinat scatter plot agar mendukung `{x, y}` (dari `visualization_data.json`) maupun `{actual, predicted}`.<br>2. Mengubah parsing `evalData.importances` agar mendukung format Object key-value dari `meta.json` (`{ "num__capacity_gb": 0.7121, ... }`) maupun Array, serta memetakan label fitur `num__`/`cat__` ke bahasa Indonesia. | Sebelumnya `chartActualVsPred` menghasilkan `NaN` karena mengakses `p.actual`/`p.predicted`, dan `chartImportance` tidak pernah dirender karena `rawImportances.length` bernilai `undefined` pada Object. |
| `laravel-app/public/build/*` | Dikompilasi ulang melalui `npm run build` (`app-7b3b5065.css`, `app-d698f8ba.js`, `manifest.json`). | Build Vite sebelumnya (`11/29/2026 11:41 PM`) tertinggal dari pembaruan `app.css`, `navbar.js`, `prediction.js`, dan `charts-*.js` (`11/30/2026`). |

---

## 4. File yang Dihapus & Dipertahankan

### A. File yang Sudah Dihapus Sebelumnya oleh Pengguna (Terverifikasi Aman)
- `laravel-app/public/images/robot/ram-bot.png` (digantikan oleh `ram-bot.svg`, tidak ada referensi tersisa)
- `laravel-app/public/images/robot/robot-hero.png` (tidak ada referensi tersisa)
- `laravel-app/resources/views/welcome.blade.php` (template default Laravel tanpa route)

### B. Kandidat Cleanup (Belum Dihapus — Membutuhkan Keputusan / Risiko Rendah)
| File / Item | Alasan Dicurigai Tidak Terpakai | Referensi yang Diperiksa | Dampak Potensial | Rekomendasi |
| :--- | :--- | :--- | :--- | :--- |
| `laravel-app/public/favicon.ico` | Berukuran `0 bytes`; `<head>` menggunakan `images/favicon.svg`. | `layouts/app.blade.php` baris 16 | Browser lama kadang meminta `/favicon.ico` secara otomatis (mencegah 404). | Pertahankan atau ganti dengan `.ico` valid jika diperlukan. |
| `axios` di `resources/js/bootstrap.js` & `package.json` | `prediction.js` menggunakan `fetch()` native, bukan `axios`. Mengimpor `axios` menambah ~50 KB pada bundle `app.js`. | Pencarian di `resources/js/*.js` dan `resources/views/**/*.blade.php` | Jika ada script masa depan yang memakai `window.axios`, akan error jika dihapus. | Pertahankan sementara, hapus import di `bootstrap.js` jika ingin optimasi ukuran bundle. |
| `laravel-app/app/Models/User.php` & `database/migrations/*` | Aplikasi bersifat publik tanpa login/database aktif. | `routes/web.php`, `SecurityAndProductionTest.php` | Bagian dari kerangka standar Laravel 10. | **Dipertahankan** sesuai aturan (jangan hapus file migrasi/model bawaan). |
| `ram_price_app/webRAM.py` | Aplikasi Streamlit lama sebelum migrasi ke Laravel + FastAPI. | `ram_price_app/` | Tidak memengaruhi Laravel atau `ml-service/`. | **Dipertahankan** sebagai arsip prototipe awal. |

---

## 5. Hasil Pengujian Pasca-Perbaikan

- `npm run build`: **SUKSES** (66 modules transformed, built in 4.16s).
- `php artisan view:cache`: **SUKSES** (seluruh Blade template terkompilasi tanpa syntax error).
- `php artisan route:list`: **SUKSES** (9 routes aktif terverifikasi).
- `VisualizationTest.php`: **6/6 PASSED**.
- `MLIntegrationTest.php`: **8/8 PASSED**.
- `SecurityAndProductionTest.php`: **6/6 PASSED**.
- `ml-service/test_api.py`: **10/10 PASSED**.
- `PageRoutesTest.php`: **2/7 PASSED, 5 FAILED** — seluruh halaman mengembalikan HTTP 200 OK, namun assertion teks di `PageRoutesTest.php` masih mengacu pada copywriting tema lama (*Retro-Futurism*) sebelum pengguna mengubah tampilan menjadi tema *Positivus* (mis. `"Understand RAM Prices."` vs `"Ketahui harga wajar RAM sebelum membeli"`).
