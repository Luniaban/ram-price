# DOKUMENTASI API LAYANAN MACHINE LEARNING (PHASE 2)
## RAM Price Intelligence ML Service

**Versi API:** 1.0.0  
**Framework:** FastAPI (Python 3.12.7)  
**Model ML:** Random Forest Regressor (`scikit-learn==1.8.0`)  
**Lokasi Kode:** `ml-service/`  
**Base URL Default:** `http://127.0.0.1:8000`

---

## 1. Ikhtisar Layanan

Layanan Machine Learning FastAPI ini bertindak sebagai backend inferensi khusus untuk proyek **RAM Price Intelligence**. Layanan ini memuat model Random Forest asli yang telah dilatih dan memproses spesifikasi perangkat keras RAM dari pengunjung (melalui antarmuka Laravel) untuk menghasilkan estimasi harga pasar (USD) beserta interval ketidakpastian persentil ke-10 (P10) dan ke-90 (P90).

### Fitur Kunci Layanan:
- **Zero Retraining:** Menggunakan berkas model biner asli `ram_model.pkl` tanpa modifikasi bobot atau arsitektur.
- **Pipeline Preprocessing Asli:** Menggunakan `ColumnTransformer` (OneHotEncoder + SimpleImputer) yang tertanam di dalam model pipeline.
- **Pemuatan Sekali Saat Startup (*Lifespan Cache*):** Model berukuran 19.7 MB hanya dimuat satu kali ke memori server saat aplikasi pertama kali dijalankan, menghindari overhead pembacaan disk berulang pada setiap request.
- **Validasi Ketat Berbasis Pydantic:** Seluruh input divalidasi tipe data, batas nilai, dan daftar pilihan kategori yang sah.
- **Dukungan CORS Penuh:** Memungkinkan integrasi lintas domain dan komunikasi HTTP mulus dengan Laravel.

---

## 2. Cara Menjalankan Layanan

### 2.1 Menjalankan Server Uvicorn
Buka terminal PowerShell pada direktori proyek:

```powershell
# 1. Pindah ke folder ml-service
cd "d:\Project Kuliah\Machine Learning\RAM-PRICE-INTELLIGENCE\ml-service"

# 2. Jalankan server Uvicorn
..\ram_price_app\env\Scripts\python.exe -m uvicorn main:app --host 127.0.0.1 --port 8000 --reload
```

Server akan aktif dan siap menerima request pada `http://127.0.0.1:8000`.

### 2.2 Menjalankan Pengujian Otomatis (Test Suite)
Untuk memverifikasi fungsionalitas seluruh endpoint dan logika validasi:

```powershell
..\ram_price_app\env\Scripts\python.exe ml-service\test_api.py
```

### 2.3 Dokumentasi Interaktif Swagger / OpenAPI
FastAPI menyediakan antarmuka dokumentasi interaktif bawaan:
- **Swagger UI:** `http://127.0.0.1:8000/docs`
- **ReDoc:** `http://127.0.0.1:8000/redoc`

---

## 3. Rincian Endpoint API

### 3.1 `GET /` — Informasi Indeks Layanan
Mengembalikan status dasar layanan dan tautan cepat ke endpoint yang tersedia.

- **Method:** `GET`
- **URL:** `/`
- **Autentikasi:** Tidak ada

#### Response `200 OK`:
```json
{
  "service": "RAM Price Intelligence ML Service",
  "version": "1.0.0",
  "status": "online",
  "endpoints": {
    "health": "/health",
    "predict": "/predict",
    "metadata": "/metadata",
    "docs": "/docs"
  }
}
```

---

### 3.2 `GET /health` — Pemeriksaan Kesehatan Layanan
Digunakan oleh aplikasi Laravel atau orchestrator untuk memverifikasi apakah server ML aktif dan model telah dimuat dengan benar di memori.

- **Method:** `GET`
- **URL:** `/health`
- **Autentikasi:** Tidak ada

#### Response `200 OK`:
```json
{
  "status": "healthy",
  "service": "RAM Price Intelligence ML Service",
  "model_loaded": true,
  "model_name": "Random Forest",
  "scikit_learn_version": "1.8.0",
  "python_version": "3.12.7"
}
```

---

### 3.3 `GET /metadata` — Metadata Model & Pilihan Kategori
Mengembalikan daftar fitur, pilihan kategori sah, daftar kecepatan yang didukung per generasi, daftar kapasitas, dan metrik evaluasi model. Sangat berguna bagi Laravel untuk mengisi pilihan dropdown secara dinamis tanpa *hardcoding*.

- **Method:** `GET`
- **URL:** `/metadata`
- **Autentikasi:** Tidak ada

#### Response `200 OK`:
```json
{
  "success": true,
  "metadata": {
    "model_name": "Random Forest",
    "features": [
      "ram_generation",
      "brand_group",
      "condition_group",
      "capacity_gb",
      "bus_speed_mhz",
      "unit_type",
      "form_factor",
      "is_ecc"
    ],
    "categories": {
      "ram_generation": ["DDR4", "DDR5"],
      "brand_group": [
        "A-Tech", "BytecRAM", "Corsair", "Crucial", "G.Skill",
        "Generik", "Kingston", "Lainnya", "Micron", "OWC",
        "Patriot", "RigidRAM", "SK hynix", "Samsung", "TeamGroup"
      ],
      "condition_group": ["Baru", "Bekas", "Open box", "Refurbished"],
      "unit_type": ["Kit (2 keping)", "Single"],
      "form_factor": ["Desktop (UDIMM)", "Laptop (SODIMM)", "Server (RDIMM)"]
    },
    "speeds": {
      "DDR4": [2133, 2400, 2666, 3200],
      "DDR5": [4800, 5200, 5600, 6000, 6400, 7200, 8000]
    },
    "capacities": [4, 8, 16, 24, 32, 36, 38, 48, 64, 96, 128, 192, 256, 384, 532, 1536],
    "n_rows": 2700
  }
}
```

---

### 3.4 `POST /predict` — Estimasi Harga RAM (Utama)
Mengeksekusi model Random Forest untuk memperkirakan harga pasar RAM berdasarkan 8 spesifikasi teknis.

- **Method:** `POST`
- **URL:** `/predict`
- **Header:** `Content-Type: application/json`
- **Autentikasi:** Tidak ada

#### Parameter Request Body (JSON):

| Field | Tipe | Wajib | Keterangan & Batasan | Contoh |
|:---|:---|:---:|:---|:---|
| `ram_generation` | String | Ya | Harus salah satu dari: `"DDR4"`, `"DDR5"` | `"DDR5"` |
| `brand_group` | String | Ya | Salah satu dari 15 merek terdaftar (A-Tech, BytecRAM, Corsair, Crucial, G.Skill, Generik, Kingston, Lainnya, Micron, OWC, Patriot, RigidRAM, SK hynix, Samsung, TeamGroup) | `"Corsair"` |
| `condition_group` | String | Ya | Harus salah satu dari: `"Baru"`, `"Bekas"`, `"Open box"`, `"Refurbished"` | `"Baru"` |
| `capacity_gb` | Float / Int | Ya | Angka numerik kapasitas total ($> 0$, $\le 2048$) | `32.0` |
| `bus_speed_mhz` | Float / Int | Ya | Frekuensi kecepatan bus dalam MHz ($800$ s/d $12000$) | `6000.0` |
| `unit_type` | String | Ya | Harus salah satu dari: `"Kit (2 keping)"`, `"Single"` | `"Kit (2 keping)"` |
| `form_factor` | String | Ya | Harus salah satu dari: `"Desktop (UDIMM)"`, `"Laptop (SODIMM)"`, `"Server (RDIMM)"` | `"Desktop (UDIMM)"` |
| `is_ecc` | Int / Bool | Opsional | Nilai `0` / `false` untuk Non-ECC, atau `1` / `true` untuk ECC. Default: `0` | `0` |

#### Contoh Request Body (Desktop DDR5):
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

#### Contoh Response `200 OK`:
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

---

## 4. Penanganan Kesalahan (Error Handling)

Layanan mengembalikan format JSON konsisten saat terjadi kesalahan input atau error server.

### 4.1 Kesalahan Validasi Input (`422 Unprocessable Content`)
Terjadi ketika client mengirimkan tipe data yang salah, kolom wajib yang hilang, atau nilai di luar kategori yang diizinkan.

#### Contoh Request Salah (Generasi "DDR3"):
```json
{
  "ram_generation": "DDR3",
  "brand_group": "Corsair",
  "condition_group": "Baru",
  "capacity_gb": 16.0,
  "bus_speed_mhz": 1600.0,
  "unit_type": "Single",
  "form_factor": "Desktop (UDIMM)",
  "is_ecc": 0
}
```

#### Response `422`:
```json
{
  "success": false,
  "error": "Validation Error",
  "message": "Data spesifikasi RAM yang dikirimkan tidak valid.",
  "details": [
    {
      "field": "body -> ram_generation",
      "message": "Input should be 'DDR4' or 'DDR5'",
      "type": "literal_error"
    }
  ]
}
```

### 4.2 Layanan Belum Siap (`503 Service Unavailable`)
Terjadi jika request diterima sebelum model selesai dimuat.

#### Response `503`:
```json
{
  "detail": "Model Machine Learning belum siap menerima inferensi."
}
```

### 4.3 Kesalahan Internal Server (`500 Internal Server Error`)
Terjadi jika terdapat pengecualian tak terduga selama inferensi.

#### Response `500`:
```json
{
  "success": false,
  "error": "Internal Server Error",
  "message": "Terjadi kesalahan internal pada layanan Machine Learning.",
  "details": "Deskripsi kesalahan teknis..."
}
```

---

## 5. Panduan Integrasi dengan Laravel (Phase 3 & 5)

Pada aplikasi Laravel, komunikasi dengan FastAPI dapat diimplementasikan secara bersih menggunakan `Illuminate\Support\Facades\Http`.

### 5.1 Konfigurasi Environment (`.env` Laravel)
```env
ML_SERVICE_URL=http://127.0.0.1:8000
ML_SERVICE_TIMEOUT=5
DEFAULT_USD_TO_IDR=17900
```

### 5.2 Contoh Service Class di Laravel (`app/Services/MLService.php`)
```php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class MLService
{
    protected string $baseUrl;
    protected int $timeout;

    public function __construct()
    {
        $this->baseUrl = config('services.ml.url', 'http://127.0.0.1:8000');
        $this->timeout = config('services.ml.timeout', 5);
    }

    /**
     * Memeriksa kesehatan ML Service.
     */
    public function checkHealth(): array
    {
        try {
            $response = Http::timeout($this->timeout)->get("{$this->baseUrl}/health");
            return $response->json();
        } catch (Exception $e) {
            Log::error("ML Service health check failed: " . $e->getMessage());
            return ['status' => 'offline', 'model_loaded' => false];
        }
    }

    /**
     * Mengirim spesifikasi RAM dan menerima estimasi harga.
     */
    public function predictPrice(array $spec): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->asJson()
                ->post("{$this->baseUrl}/predict", $spec);

            if ($response->successful()) {
                return $response->json();
            }

            return [
                'success' => false,
                'message' => $response->json('message') ?? 'Gagal memproses prediksi di ML Service.',
                'details' => $response->json('details') ?? []
            ];
        } catch (Exception $e) {
            Log::error("ML Service prediction error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Layanan Machine Learning sedang tidak dapat dijangkau. Silakan coba sesaat lagi.'
            ];
        }
    }
}
```

---

## 6. Laporan Hasil Pengujian API

Seluruh 10 skenario pengujian otomatis pada `ml-service/test_api.py` dan pengujian langsung via HTTP client telah dieksekusi dengan hasil:

| No | Skenario Pengujian | Endpoint / Input | Hasil yang Diharapkan | Status | Keterangan |
|:---:|:---|:---|:---|:---:|:---|
| 1 | Service Index | `GET /` | Status 200, status "online" | ✅ PASSED | Respons cepat (<2ms) |
| 2 | Health Check | `GET /health` | Status 200, `model_loaded=true` | ✅ PASSED | Terdeteksi Random Forest scikit-learn 1.8.0 |
| 3 | Model Metadata | `GET /metadata` | Status 200, 15 brand valid | ✅ PASSED | Kategori lengkap sesuai data latih |
| 4 | Prediksi DDR4 Desktop | `POST /predict` (Corsair DDR4 16GB) | Status 200, point > 0, P10 <= point <= P90 | ✅ PASSED | Est: \$136.56, P10: \$93.50, P90: \$183.04 |
| 5 | Prediksi DDR5 Desktop | `POST /predict` (G.Skill DDR5 32GB) | Status 200, harga realistis | ✅ PASSED | Est: \$382.04, P10: \$364.36, P90: \$402.69 |
| 6 | Prediksi Server RDIMM ECC | `POST /predict` (Samsung 64GB Bekas) | Status 200, is_ecc=1 | ✅ PASSED | Est: \$329.24, P10: \$239.14, P90: \$646.55 |
| 7 | Tipe Koersi Boolean ECC | `POST /predict` (`is_ecc=true`) | Status 200, dikoersi ke 1 | ✅ PASSED | Kompatibel dengan boolean Laravel |
| 8 | Validasi Generasi Salah | `POST /predict` (`"ram_generation": "DDR3"`) | Status 422, pesan deskriptif | ✅ PASSED | Ditolak dengan pesan validasi rapi |
| 9 | Validasi Merek Salah | `POST /predict` (`"brand_group": "FakeBrand"`) | Status 422, pesan deskriptif | ✅ PASSED | Merek tidak dikenal ditolak |
| 10 | Validasi Field Kosong | `POST /predict` (`{}`) | Status 422, daftar field hilang | ✅ PASSED | Terdeteksi 6 field wajib yang belum diisi |

---

## 7. Status Integritas & Kepatuhan Proyek
- ✅ Seluruh berkas asli di `ram_price_app/` **tetap utuh dan tidak tersentuh**.
- ✅ Model biner asli `ram_model.pkl` dipreservasi 100%.
- ✅ Layanan FastAPI mandiri telah siap di folder `ml-service/`.
- ⏸️ Pembuatan antarmuka Laravel belum dimulai, menunggu instruksi untuk Phase 3.

