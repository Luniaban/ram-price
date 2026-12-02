# Dokumentasi Admin Dashboard & Sistem Moderasi Feedback — RAM Price Intelligence

---

## 1. Arsitektur Dashboard
RAM Price Intelligence memiliki dua lingkungan antarmuka terpisah dalam satu aplikasi Laravel 10 yang terhubung ke satu database utama:
1. **Website Publik (`/`, `/about`, `/prediction`, `/analysis`, `/dataset`, `/model`, `/documentation`):** Dapat diakses terbuka tanpa login, menggunakan layout `resources/views/layouts/app.blade.php` serta bundle Vite `app.css` & `app.js`.
2. **Admin Dashboard (`/admin/*`):** Terisolasi menggunakan guard autentikasi khusus `admin`, middleware `admin.auth` (`AdminMiddleware`), layout terpisah `resources/views/admin/layouts/app.blade.php`, serta bundle Vite terpisah `admin.css` & `admin.js`.

---

## 2. Struktur Folder
```text
laravel-app/
├── app/
│   ├── Console/Commands/CreateAdminCommand.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── FeedbackController.php
│   │   │   └── Admin/
│   │   │       ├── AuthController.php
│   │   │       ├── DashboardController.php
│   │   │       ├── FeedbackController.php
│   │   │       ├── ProfileController.php
│   │   │       └── TestimonialController.php
│   │   └── Middleware/AdminMiddleware.php
│   └── Models/
│       ├── Admin.php
│       └── Feedback.php
├── database/migrations/
│   ├── 2026_12_02_000001_create_admins_table.php
│   └── 2026_12_02_000002_create_feedbacks_table.php
└── resources/
    ├── css/admin.css
    ├── js/admin.js
    └── views/admin/
        ├── auth/login.blade.php
        ├── layouts/{app,sidebar,navbar,footer}.blade.php
        ├── dashboard/index.blade.php
        ├── feedbacks/{index,show}.blade.php
        ├── testimonials/index.blade.php
        └── profile/index.blade.php
```

---

## 3. Database & Struktur Tabel
Aplikasi dikonfigurasi menggunakan koneksi database pada `.env` (`DB_CONNECTION=mysql`).

### A. Tabel `admins`
| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint` (PK) | Primary key auto-increment |
| `name` | `string` | Nama lengkap administrator |
| `email` | `string` (unique) | Email login administrator |
| `password` | `string` | Password ter-hash (`Hash::make` / bcrypt) |
| `remember_token` | `string` (nullable) | Token sesi "Ingat saya" |
| `created_at`, `updated_at` | `timestamp` | Timestamp Laravel |

### B. Tabel `feedbacks`
| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint` (PK) | Primary key auto-increment |
| `name` | `string(120)` | Nama pengirim |
| `email` | `string(160)` (nullable) | Email pengirim (tidak pernah ditampilkan di publik) |
| `type` | `string(30)` | `sapa` (Sapa Kami) atau `masukan` (Beri Masukan) |
| `message` | `text` | Isi pesan pengunjung |
| `status` | `string(20)` | `pending` (default), `approved`, atau `rejected` |
| `reviewed_by` | `foreignId` (nullable) | Relasi ke `admins.id` (`nullOnDelete`) |
| `reviewed_at` | `timestamp` (nullable) | Waktu moderasi terakhir |
| `created_at`, `updated_at` | `timestamp` | Timestamp Laravel |

---

## 4. Sistem Autentikasi & Provisioning Akun Admin
- **Guard & Provider:** `config/auth.php` mendefinisikan guard `admin` (driver `session`) dan provider `admins` (Eloquent `App\Models\Admin`).
- **Keamanan:** Tidak ada endpoint registrasi admin publik. Login dilindungi `RateLimiter` (maksimal 5 percobaan gagal per menit), CSRF token, regenerasi ID sesi saat login, serta invalidasi sesi saat logout.
- **Cara Membuat Akun Admin:**
  ```bash
  cd laravel-app
  php artisan admin:create
  ```
  Perintah ini bersifat interaktif dan meminta nama, email unik, serta password (disembunyikan di terminal).

---

## 5. Cara Login & Daftar Route Admin
Buka `http://127.0.0.1:8001/admin/login` lalu masukkan email dan password akun yang dibuat melalui `php artisan admin:create`.

| Method | URI | Route Name | Fungsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/admin/login` | `admin.login` | Halaman login administrator |
| `POST` | `/admin/login` | `admin.login.submit` | Proses autentikasi (throttled) |
| `POST` | `/admin/logout` | `admin.logout` | Logout & invalidasi sesi |
| `GET` | `/admin/dashboard` | `admin.dashboard` | Ringkasan statistik & aktivitas |
| `GET` | `/admin/feedbacks` | `admin.feedbacks.index` | Daftar masukan (cari, filter, urutkan, paginasi) |
| `GET` | `/admin/feedbacks/{feedback}` | `admin.feedbacks.show` | Detail lengkap masukan |
| `PATCH` | `/admin/feedbacks/{feedback}/approve` | `admin.feedbacks.approve` | Menyetujui masukan |
| `PATCH` | `/admin/feedbacks/{feedback}/reject` | `admin.feedbacks.reject` | Menolak masukan |
| `DELETE` | `/admin/feedbacks/{feedback}` | `admin.feedbacks.destroy` | Menghapus permanen masukan |
| `GET` | `/admin/testimonials` | `admin.testimonials.index` | Daftar testimoni terpublikasi |
| `PATCH` | `/admin/testimonials/{feedback}/hide` | `admin.testimonials.hide` | Menyembunyikan testimoni (`status = rejected`) |
| `DELETE` | `/admin/testimonials/{feedback}` | `admin.testimonials.destroy` | Menghapus permanen testimoni |
| `GET` | `/admin/profile` | `admin.profile` | Halaman profil admin |
| `PATCH` | `/admin/profile` | `admin.profile.update` | Memperbarui profil & password admin |

---

## 6. Cara Moderasi Feedback & Mengelola Testimoni
1. Pesan dari formulir **Hubungi kami** di beranda (`POST /feedback`) otomatis tersimpan dengan `status = pending`.
2. Admin memeriksa pesan di `/admin/feedbacks`, lalu menekan **Approve** atau **Reject**.
3. Hanya pesan bertipe `masukan` (*Beri Masukan*) dengan `status = approved` yang otomatis tampil di carousel **Testimoni** pada beranda publik (tanpa menampilkan email pengirim). Pesan bertipe `sapa` (*Sapa Kami*) tidak dipublikasikan ke testimoni.
4. Di halaman `/admin/testimonials`, admin dapat menekan **Sembunyikan** untuk menarik testimoni dari beranda tanpa menghapus data, atau **Hapus** untuk menghapus permanen.

---

## 7. Menjalankan Migration, Build & Project
1. Pastikan server database MySQL aktif, lalu jalankan migration:
   ```bash
   cd laravel-app
   php artisan migrate
   php artisan admin:create
   npm run build
   php artisan serve --host 127.0.0.1 --port 8001
   ```
2. Jalankan FastAPI ML Service di terminal terpisah:
   ```bash
   python -m uvicorn ml-service.main:app --host 127.0.0.1 --port 8000 --reload
   ```

---

## 8. Hasil Testing
Pengujian otomatis dijalankan menggunakan PHPUnit dengan environment SQLite in-memory (`phpunit.xml`):
- `AdminDashboardTest`: **5/5 PASSED** (autentikasi, rate limiting, otorisasi, siklus moderasi feedback, publikasi/sembunyi testimoni, isolasi `sapa`, dan pencegahan kebocoran email).
- `VisualizationTest`, `MLIntegrationTest`, `SecurityAndProductionTest`: **20/20 PASSED**.
