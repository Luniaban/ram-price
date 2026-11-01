# RENCANA KOMPREHENSIF REDESAIN UI/UX (PHASE 1 AUDIT & PLAN)
## RAM Price Intelligence — Futuristic AI Robotics × Premium Technology

**Dokumen Versi:** 1.0.0  
**Tanggal:** 1 November 2026  
**Status:** Disetujui untuk Eksekusi Bertahap (Approved for Execution)  
**Tim Perancang:** Senior UI/UX Designer, Creative Director, Senior Laravel Developer, Motion Graphics Designer, 3D Visual Specialist, ML Application Engineer.

---

## 1. Hasil Audit Proyek (*Current Project Audit*)

### 1.1 Arsitektur Antarmuka Eksisting
- **Frontend Framework:** Laravel 10 Blade + Tailwind CSS (via Tailwind Script & Theme Extension).
- **Komponen Visual Saat Ini:**
  - Layout master: `resources/views/layouts/app.blade.php` (dengan navbar dan footer terpisah).
  - 7 Halaman Portofolio Aktif:
    1. `/` (`home.index`) — Landing page portofolio.
    2. `/about` (`about.index`) — Latar belakang dan metodologi penelitian.
    3. `/prediction` (`prediction.index`) — Kalkulator inferensi Random Forest interaktif.
    4. `/analysis` (`analysis.index`) — Eksplorasi analitik pasar (5 Chart.js charts).
    5. `/dataset` (`dataset.index`) — Eksplorasi dataset 2.700 baris & pipeline pembersihan.
    6. `/model` (`model.index`) — Evaluasi komparatif 5 algoritma ML & scatter plot prediksi vs aktual.
    7. `/documentation` (`documentation.index`) — Dokumentasi API RESTful & arsitektur sistem.
- **Tipografi Eksisting:** *Plus Jakarta Sans* (Heading & Body) dan *JetBrains Mono* (Angka & Kode).
- **Visual Asset Eksisting:** Belum memiliki maskot resmi, saat ini mengandalkan ikon SVG generik dan diagram berbasis teks.

### 1.2 Status Backend & Machine Learning
- **Backend Service:** Laravel 10 di port 8001 terhubung dengan Python FastAPI di port 8000.
- **Model ML:** *Random Forest Regressor* (300 estimator pohon keputusan) dengan target transformasi `log1p(price)` dan inverse `expm1()`.
- **Integritas Sistem:** 39 pengujian otomatis (29 PHPUnit + 10 FastAPI) berjalan lulus 100%.
- **Batasan Ketat (Mandatory):** Seluruh rute, controller, skema validasi `PredictionRequest`, kontrak JSON API, serta dataset `ram_clean.csv` **tetap dipertahankan 100% tanpa modifikasi algoritma**.

---

## 2. Arah Desain (*Core Design Direction*)

### Konsep Utama: **"FUTURISTIC AI ROBOTICS × PREMIUM TECHNOLOGY"**
Platform RAM Price Intelligence ditransformasikan dari tampilan prototipe menjadi produk teknologi AI berkelas tinggi (*flagship AI tech product*).

### Karakteristik Visual:
1. **Identitas Maskot AI Robot Tunggal (*RAM-Bot*):**
   - Karakter robot 3D humanoid-android yang canggih namun ramah (*friendly & intelligent*).
   - Material: Bodi logam putih keramik (*matte white titanium/ceramic*), sambungan mekanis dark teal (`#062A2C` dan `#257D7D`), visor hitam mengkilap dengan mata bercahaya cyan lembut (`#38BDF8`).
   - Digunakan secara konsisten pada Homepage Hero, About, Prediction, indikator scanning, dan empty state.
2. **Keseimbangan Warna (*Dark Teal as Brand Identity, Not Full Dark*):**
   - *Primary Dark Teal* (`#062A2C`) difokuskan pada Hero Section, banner teknologi, dan aksen navigasi.
   - *Clean Light Gray & White* (`#F3F6F6` & `#FFFFFF`) menjadi kanvas utama untuk kartu konten, tabel data, dan form, guna menjaga keterbacaan (*readability*) dan kenyamanan mata tingkat tinggi.
   - *Secondary Teal* (`#257D7D`) & *Cyan Glow* (`#38BDF8`) digunakan secara presisi untuk interaksi, tombol aksi, dan status sensorik AI.
3. **Glassmorphism Selektif & Modern:**
   - Panel kaca tembus pandang (*translucent glassmorphism*) dengan *subtle backdrop blur* ($12\text{px}-16\text{px}$), border tipis semi-transparan (`rgba(255,255,255,0.12)` atau `rgba(6,42,44,0.08)`), dan bayangan halus.
   - Tidak diterapkan berlebihan pada setiap kartu agar informasi teknis tetap tajam dan mudah dibaca.
4. **Gerakan & Animasi Bertujuan (*Purposeful Motion*):**
   - Efek melayang robot (*floating robot animation*) dengan CSS keyframe lembut.
   - Efek pemindaian matriks AI (*holographic radar scanner*) saat inferensi prediksi berlangsung.
   - Transisi hover interaktif, entrance reveal bertahap (*staggered fade-up*), dan dukungan `prefers-reduced-motion`.

---

## 3. Sistem Desain Resmi (*Official Design System*)

### 3.1 Palet Warna (*Color Tokens*)
```css
:root {
    --brand-dark: #062A2C;         /* Primary Dark Teal - Depth, Authority */
    --brand-dark-glass: rgba(6, 42, 44, 0.85);
    --brand-teal: #257D7D;         /* Secondary Teal - Action, Focus */
    --brand-light-teal: #3EA8A8;   /* Interactive Highlight */
    --brand-cyan: #38BDF8;         /* Glowing Sensoric / Pulse Indicator */
    --brand-bg: #F3F6F6;           /* Clean Surface Background */
    --brand-surface: #FFFFFF;      /* Content Card Base */
    --brand-border: #E2E8F0;       /* Crisp Neutral Borders */
    --brand-text: #182B2C;         /* High-contrast Primary Text */
    --brand-muted: #64748B;        /* Secondary Technical Text */
}
```

### 3.2 Tipografi
- **Headings & Brand:** `Plus Jakarta Sans`, bobot 700 (Bold) dan 800 (Extra Bold), tracking rapat (`-0.025em`).
- **Body & Labels:** `Plus Jakarta Sans`, bobot 400 (Regular), 500 (Medium), dan 600 (Semi Bold).
- **Data, Numbers, Metrik, & Code:** `JetBrains Mono`, bobot 500 dan 600.

### 3.3 Komponen Antarmuka yang Dapat Digunakan Kembali (*Reusable Components*)
1. `<x-robot-visual>` / Robot Asset Containers — Menampilkan maskot 3D dengan floating animation dan halo glow.
2. `<x-glass-card>` — Kartu glassmorphism dengan efek frosted glass dan border luminous.
3. `<x-status-badge>` — Badge status real-time ML Engine dengan animasi denyut sensorik cyan.
4. `<x-button-primary>` — Tombol bergradasi teal gelap ke terang dengan micro-interaction hover.
5. `<x-stat-counter>` — Kartu metrik empiris dengan label uppercase dan nilai numerik menonjol.

---

## 4. Rencana Implementasi Per Halaman

### 4.1 Layout Utama & Navigasi (`layouts/app.blade.php`, `navbar`, `footer`)
- **Navbar Glassmorphism:** Header melayang (*sticky floating navbar*) dengan backdrop blur, logo siluet prosesor RAM berpadu sensor AI, indikator halaman aktif bercahaya, dan tombol *"Coba Prediksi"* bergradasi futuristik.
- **Footer Teknologi:** Tautan navigasi terstruktur, badge arsitektur dual-service, status microservice, dan hak cipta.

### 4.2 Homepage (`home/index.blade.php`)
- **Hero Section:**
  - Headline utama: *"INTELLIGENCE BEHIND EVERY RAM PRICE."*
  - Visual robot 3D berskala besar melayang anggun di sisi kanan dengan partikel data dan grid futuristik di latar belakang dark teal.
  - CTAs kembar: *"Coba Prediksi Sekarang"* dan *"Pelajari Arsitektur"*.
- **Live Metric Counter:** 4 pilar metrik: 2.700 Baris Dataset Bersih, 300 Decision Trees, 9.1% Median Error, dan Akses Publik 100%.
- **Showcase Kapabilitas Portofolio:** Tiga kartu fitur utama dengan aksen glassmorphism.
- **Workflow & Arsitektur Interaktif:** Visual alur kerja prediksi dari browser $\to$ Laravel $\to$ FastAPI $\to$ Random Forest.

### 4.3 Halaman Prediksi (`prediction/index.blade.php`) — *Signature AI Experience*
- **Panel Asisten AI Robot:** Kehadiran maskot RAM-Bot mendampingi formulir spesifikasi.
- **Formulir Ergonomis:** Pengelompokan 8 spesifikasi teknis (Generasi, Tipe, Kapasitas, Frekuensi Bus, Merek, Kondisi, Konfigurasi Unit, ECC).
- **Animasi Scanning AI Riil:** Ketika inferensi dikirim ke FastAPI, robot menampilkan animasi pindaian sensorik holografik (*scanning beam*) yang berputar lembut hingga hasil komputasi selesai.
- **Kartu Hasil Prediksi Futuristik:**
  - Estimasi harga terformat dalam USD (`$`) dan Rupiah (`Rp`).
  - Rentang ketidakpastian persentil P10 hingga P90.
  - Indikator peringatan kapasitas server ($\ge 128\text{ GB}$).
  - Tombol *"Reset / Prediksi Spek Lain"*.

### 4.4 Halaman Analisis Pasar (`analysis/index.blade.php`)
- Kartu metrik pasar terintegrasi (Harga Min \$10, Median \$160, Rata-rata \$244.45, Maks \$6.000).
- 5 visualisasi Chart.js berestetika teal futuristik:
  1. Histogram Sebaran Harga RAM (*Price Tiers*).
  2. Median Harga Berdasarkan Kapasitas (4 GB s/d 256 GB).
  3. Perbandingan DDR4 vs DDR5 Berdasarkan Kondisi Fisik.
  4. Peringkat Median Harga 15 Merek.
  5. Proporsi Form Factor Desktop/Laptop/Server.

### 4.5 Halaman Dataset (`dataset/index.blade.php`)
- Ringkasan data mentah Kaggle (2.899) $\to$ data latih bersih (2.700).
- Penjelasan langkah pembersihan data dengan diagram step-by-step.
- 2 Chart.js sebaran kapasitas dan generasi.
- Tabel pratinjau data bersih dengan styling modern dan horizontal scroll yang nyaman di perangkat seluler.

### 4.6 Halaman Performa Model (`model/index.blade.php`)
- Highlight metrik kunci Random Forest (Median APE 9.096%, MAE \$53.286, R² log 0.897, 300 Pohon).
- Tabel komparasi 5 algoritma (Baseline, Ridge, Decision Tree, Random Forest, Gradient Boosting).
- Scatter Plot aktual vs prediksi pada data uji dengan garis kesesuaian $y = x$.
- Diagram sebaran deviasi galat (APE Tiers) dan diagram Top 15 Feature Importances.

### 4.7 Halaman Dokumentasi (`documentation/index.blade.php`)
- Arsitektur sistem 2-tier (Laravel Frontend/BFF + FastAPI Inference Engine).
- Dokumentasi endpoint RESTful (`/health`, `/metadata`, `/predict`).
- Blok kode interaktif dengan sintaks rapi dan diagram alur sistem.

---

## 5. Rencana Tahapan Eksekusi (*Execution Roadmap*)

| Tahap | Fokus Pekerjaan | Deliverables |
|---|---|---|
| **Phase 1** | Audit Proyek & Penyusunan Dokumen Perencanaan | `docs/UI-UX-REDESIGN-PLAN.md` (Dokumen ini) |
| **Phase 2** | Pembaruan Sistem Desain, CSS Utilities & Master Layout | `layouts/app.blade.php`, `navbar.blade.php`, `footer.blade.php` |
| **Phase 3** | Integrasi Aset Maskot AI Robot & Visual FX | Pembuatan aset 3D render robot, CSS floating & scanning animations |
| **Phase 4** | Transformasi Homepage Portofolio | `resources/views/home/index.blade.php` |
| **Phase 5** | Transformasi Halaman Prediksi & Scanning Scanner | `resources/views/prediction/index.blade.php` |
| **Phase 6** | Transformasi Halaman Analisis, Dataset, Model, Dokumentasi | `analysis`, `dataset`, `model`, `documentation` |
| **Phase 7** | Uji Responsivitas Seluler & Polish Visual | CSS breakpoint optimization, accessibility check |
| **Phase 8** | Pengujian Integrasi Penuh & Quality Assurance | Verifikasi `php artisan test`, pengujian inferensi live, laporan final |

---

Dokumen perencanaan ini menjadi panduan kerja terpadu untuk mengeksekusi Phase 2 hingga Phase 8 secara berkesinambungan.

