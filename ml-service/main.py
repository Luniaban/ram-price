"""
RAM Price Intelligence - Layanan Inferensi REST API Machine Learning (FastAPI).

Layanan ini bertugas memuat dan melayani model Random Forest Regressor yang telah dilatih
untuk memprediksi estimasi nilai wajar pasar RAM (USD) berdasarkan 8 spesifikasi perangkat keras.
Layanan ini berkomunikasi secara langsung dengan antarmuka web Laravel melalui protokol HTTP/JSON.
"""

from contextlib import asynccontextmanager
import logging
import os
from pathlib import Path
import sys
import time
from typing import Any, Dict, List, Literal, Optional, Union

from fastapi import FastAPI, HTTPException, Request, status
from fastapi.exceptions import RequestValidationError
from fastapi.middleware.cors import CORSMiddleware
from fastapi.responses import JSONResponse
import numpy as np
import pandas as pd
from pydantic import BaseModel, Field, field_validator
import sklearn

# Menambahkan direktori aktif ke sys.path agar modul ram_utils dapat diimpor tanpa kendala path
BASE_DIR = Path(__file__).resolve().parent
if str(BASE_DIR) not in sys.path:
    sys.path.insert(0, str(BASE_DIR))

from ram_utils import load_bundle, predict_price

# Konfigurasi sistem logging untuk melacak aktivitas dan performa inferensi
logging.basicConfig(
    level=logging.INFO,
    format="%(asctime)s [%(levelname)s] %(name)s: %(message)s"
)
logger = logging.getLogger("ml_service")

# State global di memori untuk menyimpan objek pipeline dan metadata model terlatih.
# Model dimuat HANYA SATU KALI saat startup aplikasi untuk efisiensi CPU dan RAM.
bundle_state: Dict[str, Any] = {}

# Daftar domain nilai valid yang diakui oleh model berdasarkan dataset pelatihan
VALID_GENERATIONS = ("DDR4", "DDR5")
VALID_BRANDS = (
    "A-Tech", "BytecRAM", "Corsair", "Crucial", "G.Skill",
    "Generik", "Kingston", "Lainnya", "Micron", "OWC",
    "Patriot", "RigidRAM", "SK hynix", "Samsung", "TeamGroup"
)
VALID_CONDITIONS = ("Baru", "Bekas", "Open box", "Refurbished")
VALID_UNIT_TYPES = ("Kit (2 keping)", "Single")
VALID_FORM_FACTORS = ("Desktop (UDIMM)", "Laptop (SODIMM)", "Server (RDIMM)")


@asynccontextmanager
async def lifespan(app: FastAPI):
    """
    Manajer siklus hidup aplikasi (Lifespan Context Manager).

    Fungsi ini dieksekusi secara otomatis saat server FastAPI dijalankan (startup)
    dan dimatikan (shutdown):
    1. Saat Startup: Memeriksa keberadaan berkas biner 'ram_model.pkl' dan memuatnya ke memori.
    2. Saat Shutdown: Membersihkan cache memori model untuk mencegah memory leak.
    """
    t0 = time.time()
    model_path = BASE_DIR / "ram_model.pkl"
    logger.info(f"Memuat model Machine Learning dari berkas: {model_path}")
    
    # Validasi apakah berkas serialisasi model tersedia di disk
    if not model_path.exists():
        logger.error(f"Berkas model tidak ditemukan pada lokasi: {model_path}")
        raise FileNotFoundError(f"Berkas model tidak ditemukan pada: {model_path}")

    try:
        # Memuat objek pipeline Scikit-Learn dan metadata menggunakan fungsi pickle
        loaded = load_bundle(str(model_path))
        bundle_state["pipeline"] = loaded["pipeline"]
        bundle_state["meta"] = loaded["meta"]
        load_duration = time.time() - t0
        logger.info(
            f"Model '{bundle_state['meta'].get('model_name')}' berhasil dimuat dalam {load_duration:.3f} detik. "
            f"Dilatih pada {bundle_state['meta'].get('n_rows')} sampel dengan Scikit-Learn {sklearn.__version__}."
        )
    except Exception as e:
        logger.exception("Terjadi kegagalan saat memuat model ML pada tahap inisialisasi startup.")
        raise RuntimeError(f"Kesalahan inisialisasi model Machine Learning: {e}") from e

    yield

    # Membersihkan resource saat aplikasi dimatikan
    bundle_state.clear()
    logger.info("Layanan ML FastAPI dimatikan, alokasi memori model telah dibersihkan.")


# Inisialisasi aplikasi FastAPI dengan metadata dokumentasi OpenAPI / Swagger
app = FastAPI(
    title="RAM Price Intelligence ML Service",
    description="Machine Learning REST API for RAM price prediction and market analytics.",
    version="1.0.0",
    lifespan=lifespan,
    docs_url="/docs",
    redoc_url="/redoc",
)

# Konfigurasi CORS (Cross-Origin Resource Sharing) agar API dapat diakses aman oleh Laravel
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)


# ==============================================================================
# KONTRAK DATA & SKEMA VALIDASI (PYDANTIC V2)
# ==============================================================================

class RAMPredictionRequest(BaseModel):
    """
    Skema validasi data masukan spesifikasi perangkat keras RAM.

    Memastikan 8 fitur yang dikirim oleh pengguna/Laravel memiliki tipe data,
    nilai kategori, dan rentang numerik yang sesuai dengan ekspektasi model ML.
    """
    ram_generation: Literal["DDR4", "DDR5"] = Field(
        ...,
        description="Generasi teknologi RAM: DDR4 atau DDR5",
        examples=["DDR5"]
    )
    brand_group: Literal[
        "A-Tech", "BytecRAM", "Corsair", "Crucial", "G.Skill",
        "Generik", "Kingston", "Lainnya", "Micron", "OWC",
        "Patriot", "RigidRAM", "SK hynix", "Samsung", "TeamGroup"
    ] = Field(
        ...,
        description="Merek produsen RAM (14 merek utama pasar + kategori 'Lainnya')",
        examples=["Corsair"]
    )
    condition_group: Literal["Baru", "Bekas", "Open box", "Refurbished"] = Field(
        ...,
        description="Kondisi fisik unit barang di pasar",
        examples=["Baru"]
    )
    capacity_gb: float = Field(
        ...,
        gt=0,
        le=2048,
        description="Kapasitas total memori dalam Gigabyte (GB)",
        examples=[32.0]
    )
    bus_speed_mhz: float = Field(
        ...,
        ge=800,
        le=12000,
        description="Frekuensi kecepatan bus transfer data dalam Megahertz (MHz)",
        examples=[6000.0]
    )
    unit_type: Literal["Kit (2 keping)", "Single"] = Field(
        ...,
        description="Konfigurasi modul fisik RAM (keping tunggal atau sepasang kit)",
        examples=["Kit (2 keping)"]
    )
    form_factor: Literal["Desktop (UDIMM)", "Laptop (SODIMM)", "Server (RDIMM)"] = Field(
        ...,
        description="Bentuk fisik modul RAM sesuai peruntukan perangkat komputer",
        examples=["Desktop (UDIMM)"]
    )
    is_ecc: Union[int, bool] = Field(
        0,
        description="Flag Error-Correcting Code: 0/False = Non-ECC, 1/True = ECC (server/workstation)",
        examples=[0]
    )

    @field_validator("is_ecc", mode="before")
    @classmethod
    def normalize_is_ecc(cls, v: Any) -> int:
        """
        Melakukan normalisasi otomatis (type coercion) untuk nilai is_ecc.
        Menerima input boolean (True/False) maupun integer (1/0) dan mengubahnya menjadi integer 0 atau 1.
        """
        if isinstance(v, bool):
            return 1 if v else 0
        try:
            val = int(v)
            if val in (0, 1):
                return val
        except (ValueError, TypeError):
            pass
        raise ValueError("Field 'is_ecc' harus bernilai biner: 0, 1, false, atau true.")

    model_config = {
        "json_schema_extra": {
            "example": {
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


class ConfidenceInterval(BaseModel):
    """Skema respon untuk rentang batas bawah dan atas estimasi harga (USD)."""
    lower_bound_p10: float = Field(..., description="Batas bawah estimasi kuantil persentil ke-10 (USD)")
    upper_bound_p90: float = Field(..., description="Batas atas estimasi kuantil persentil ke-90 (USD)")


class PredictionMetadata(BaseModel):
    """Metadata teknis eksekusi model pada saat inferensi."""
    model_name: str = Field(..., description="Nama algoritma model terpilih")
    tree_count: int = Field(..., description="Jumlah pohon keputusan pada ensemble Random Forest")
    input_spec: Dict[str, Any] = Field(..., description="Vektor parameter spesifikasi yang diproses model")


class RAMPredictionResponse(BaseModel):
    """Skema payload respon sukses prediksi harga RAM dari API."""
    success: bool = True
    currency: str = "USD"
    predicted_price: float = Field(..., description="Estimasi titik harga utama hasil prediksi model (USD)")
    confidence_interval: ConfidenceInterval
    metadata: PredictionMetadata


class HealthResponse(BaseModel):
    """Skema status kesiapan dan kesehatan layanan ML."""
    status: str = "healthy"
    service: str = "RAM Price Intelligence ML Service"
    model_loaded: bool
    model_name: Optional[str] = None
    scikit_learn_version: str
    python_version: str


# ==============================================================================
# PENANGANAN PENGECUALIAN / ERROR HANDLING
# ==============================================================================

@app.exception_handler(RequestValidationError)
async def validation_exception_handler(request: Request, exc: RequestValidationError):
    """
    Menangani kesalahan validasi skema input (HTTP 422).
    Mengembalikan respon JSON yang rapi dan terstruktur agar mudah diparsing oleh Laravel.
    """
    errors = []
    for err in exc.errors():
        field_name = " -> ".join(str(loc) for loc in err.get("loc", []))
        errors.append({
            "field": field_name,
            "message": err.get("msg"),
            "type": err.get("type")
        })
    return JSONResponse(
        status_code=getattr(status, "HTTP_422_UNPROCESSABLE_CONTENT", 422),
        content={
            "success": False,
            "error": "Validation Error",
            "message": "Data spesifikasi RAM yang dikirimkan tidak valid.",
            "details": errors
        }
    )


@app.exception_handler(Exception)
async def global_exception_handler(request: Request, exc: Exception):
    """
    Menangkap semua pengecualian yang tidak terduga pada server (HTTP 500).
    Mencegah crash aplikasi dan menyajikan pesan error JSON yang informatif.
    """
    logger.exception(f"Terjadi kesalahan internal tidak tertangani pada rute {request.url.path}: {exc}")
    return JSONResponse(
        status_code=status.HTTP_500_INTERNAL_SERVER_ERROR,
        content={
            "success": False,
            "error": "Internal Server Error",
            "message": "Terjadi kesalahan internal pada layanan Machine Learning.",
            "details": str(exc)
        }
    )


# ==============================================================================
# RUTE-RUTE ENDPOINT REST API
# ==============================================================================

@app.get("/", summary="Root Index", tags=["General"])
def root_index():
    """
    Endpoint indeks utama layanan.
    Menampilkan status online dan daftar endpoint yang tersedia pada layanan ini.
    """
    return {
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


@app.get("/health", response_model=HealthResponse, summary="Health Check", tags=["General"])
def health_check():
    """
    Endpoint pemeriksaan kesehatan dan kesiapan model (Health Check).

    Rute ini dipanggil oleh Laravel (GET /prediction/health) untuk memastikan:
    1. Server FastAPI aktif dan merespon pada port 8000.
    2. Model Random Forest telah sukses dimuat ke memori.
    3. Versi dependensi Python dan Scikit-Learn cocok dengan model biner.
    """
    is_loaded = "pipeline" in bundle_state and "meta" in bundle_state
    model_name = bundle_state["meta"].get("model_name") if is_loaded else None
    return HealthResponse(
        status="healthy" if is_loaded else "degraded",
        model_loaded=is_loaded,
        model_name=model_name,
        scikit_learn_version=sklearn.__version__,
        python_version=sys.version.split()[0]
    )


@app.get("/metadata", summary="Model Metadata & Options", tags=["Model"])
def get_model_metadata():
    """
    Endpoint untuk mengambil metadata model dan daftar opsi kategori valid.

    Data ini digunakan oleh backend Laravel untuk mempopulasi pilihan formulir,
    memvalidasi input di sisi klien, dan menampilkan metrik performa model pada halaman analitik.
    """
    if "meta" not in bundle_state:
        raise HTTPException(
            status_code=status.HTTP_503_SERVICE_UNAVAILABLE,
            detail="Model metadata belum siap dimuat ke dalam memori."
        )
    return {
        "success": True,
        "metadata": bundle_state["meta"]
    }


@app.post(
    "/predict",
    response_model=RAMPredictionResponse,
    summary="Predict RAM Price",
    tags=["Prediction"]
)
def predict_ram_price(request: RAMPredictionRequest):
    """
    Endpoint inti inferensi prediksi harga RAM menggunakan Random Forest Regressor.

    Alur eksekusi:
    1. Memverifikasi kesiapan model di memori.
    2. Menyusun dictionary spesifikasi hardware dari objek request tervalidasi.
    3. Memanggil predict_price() untuk menjalankan preprocessing dan inferensi pada 300 pohon.
    4. Mengukur dan mencatat latensi eksekusi (durasi dalam milidetik).
    5. Menghitung titik estimasi dan interval ketidakpastian P10 & P90 dalam USD.
    6. Mengembalikan payload JSON lengkap ke Laravel.
    """
    if "pipeline" not in bundle_state or "meta" not in bundle_state:
        raise HTTPException(
            status_code=status.HTTP_503_SERVICE_UNAVAILABLE,
            detail="Model Machine Learning belum siap menerima inferensi."
        )

    try:
        # Menyusun dictionary spesifikasi hardware sesuai 8 fitur yang dipelajari model
        spec = {
            "ram_generation": request.ram_generation,
            "brand_group": request.brand_group,
            "condition_group": request.condition_group,
            "capacity_gb": float(request.capacity_gb),
            "bus_speed_mhz": float(request.bus_speed_mhz),
            "unit_type": request.unit_type,
            "form_factor": request.form_factor,
            "is_ecc": int(request.is_ecc)
        }

        # Menjalankan proses prediksi dengan mencatat waktu eksekusi inferensi
        t_start = time.time()
        point, lo, hi = predict_price(bundle_state, spec)
        duration_ms = (time.time() - t_start) * 1000
        logger.info(
            f"Inferensi berhasil dalam {duration_ms:.2f} ms | Spesifikasi: {spec['brand_group']} {spec['ram_generation']} "
            f"{spec['capacity_gb']}GB {spec['bus_speed_mhz']}MHz -> Estimasi: ${point:.2f}"
        )

        # Memastikan nilai prediksi berupa angka realistis positif (minimal $1.00) dan dibulatkan 2 desimal
        point = round(max(1.0, float(point)), 2)
        lo = round(max(1.0, float(lo)), 2)
        hi = round(max(1.0, float(hi)), 2)

        # Mengembalikan struktur data sesuai kontrak RAMPredictionResponse
        return RAMPredictionResponse(
            success=True,
            currency="USD",
            predicted_price=point,
            confidence_interval=ConfidenceInterval(
                lower_bound_p10=lo,
                upper_bound_p90=hi
            ),
            metadata=PredictionMetadata(
                model_name=bundle_state["meta"].get("model_name", "Random Forest"),
                tree_count=len(bundle_state["pipeline"].named_steps["m"].estimators_),
                input_spec=spec
            )
        )
    except Exception as e:
        logger.exception(f"Terjadi kesalahan saat memproses inferensi untuk input {request.model_dump()}: {e}")
        raise HTTPException(
            status_code=status.HTTP_500_INTERNAL_SERVER_ERROR,
            detail=f"Gagal memproses prediksi: {str(e)}"
        ) from e


# Titik masuk eksekusi langsung jika berkas dijalankan secara mandiri
if __name__ == "__main__":
    import uvicorn
    # Port default 8000 untuk layanan ML FastAPI, dapat disesuaikan lewat environment variable
    port = int(os.getenv("ML_PORT", os.getenv("PORT", "8000")))
    uvicorn.run("main:app", host="127.0.0.1", port=port, reload=False)
