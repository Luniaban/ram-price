"""RAM Price Intelligence - Machine Learning Inference Service.

FastAPI service that loads and serves the trained Random Forest Regressor
model for estimating RAM market prices based on hardware specifications.
"""

from contextlib import asynccontextmanager
import logging
import os
from pathlib import Path
import sys
from typing import Any, Dict, List, Literal, Optional, Union

from fastapi import FastAPI, HTTPException, Request, status
from fastapi.exceptions import RequestValidationError
from fastapi.middleware.cors import CORSMiddleware
from fastapi.responses import JSONResponse
import numpy as np
import pandas as pd
from pydantic import BaseModel, Field, field_validator
import sklearn

# Add current directory to path so ram_utils can be imported cleanly
BASE_DIR = Path(__file__).resolve().parent
if str(BASE_DIR) not in sys.path:
    sys.path.insert(0, str(BASE_DIR))

from ram_utils import load_bundle, predict_price

# Configure logging
logging.basicConfig(
    level=logging.INFO,
    format="%(asctime)s [%(levelname)s] %(name)s: %(message)s"
)
logger = logging.getLogger("ml_service")

# Global model state
bundle_state: Dict[str, Any] = {}

# Valid domain values based on training metadata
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
    """Lifespan context manager that loads the model bundle once on startup."""
    import time
    t0 = time.time()
    model_path = BASE_DIR / "ram_model.pkl"
    logger.info(f"Loading Machine Learning model from: {model_path}")
    if not model_path.exists():
        logger.error(f"Model file not found at: {model_path}")
        raise FileNotFoundError(f"Model file not found at {model_path}")

    try:
        loaded = load_bundle(str(model_path))
        bundle_state["pipeline"] = loaded["pipeline"]
        bundle_state["meta"] = loaded["meta"]
        load_duration = time.time() - t0
        logger.info(
            f"Successfully loaded '{bundle_state['meta'].get('model_name')}' model in {load_duration:.3f} seconds. "
            f"Trained on {bundle_state['meta'].get('n_rows')} records with scikit-learn {sklearn.__version__}."
        )
    except Exception as e:
        logger.exception("Failed to load model bundle during startup.")
        raise RuntimeError(f"Model initialization error: {e}") from e

    yield

    # Clean up on shutdown
    bundle_state.clear()
    logger.info("ML Service shutting down, model resources cleared.")


app = FastAPI(
    title="RAM Price Intelligence ML Service",
    description="Machine Learning REST API for RAM price prediction and market analytics.",
    version="1.0.0",
    lifespan=lifespan,
    docs_url="/docs",
    redoc_url="/redoc",
)

# Enable CORS for cross-origin integration (e.g., Laravel frontend or local testing)
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)


# --- Pydantic Data Contracts ---

class RAMPredictionRequest(BaseModel):
    """RAM Hardware Specifications Request Schema for Prediction."""
    ram_generation: Literal["DDR4", "DDR5"] = Field(
        ...,
        description="Generasi RAM: DDR4 atau DDR5",
        examples=["DDR5"]
    )
    brand_group: Literal[
        "A-Tech", "BytecRAM", "Corsair", "Crucial", "G.Skill",
        "Generik", "Kingston", "Lainnya", "Micron", "OWC",
        "Patriot", "RigidRAM", "SK hynix", "Samsung", "TeamGroup"
    ] = Field(
        ...,
        description="Grup merek produsen RAM (15 kategori yang dikenali model)",
        examples=["Corsair"]
    )
    condition_group: Literal["Baru", "Bekas", "Open box", "Refurbished"] = Field(
        ...,
        description="Kondisi fisik barang: Baru, Bekas, Open box, atau Refurbished",
        examples=["Baru"]
    )
    capacity_gb: float = Field(
        ...,
        gt=0,
        le=2048,
        description="Kapasitas total RAM dalam Gigabyte (GB)",
        examples=[32.0]
    )
    bus_speed_mhz: float = Field(
        ...,
        ge=800,
        le=12000,
        description="Kecepatan frekuensi bus dalam Megahertz (MHz)",
        examples=[6000.0]
    )
    unit_type: Literal["Kit (2 keping)", "Single"] = Field(
        ...,
        description="Konfigurasi unit: Single atau Kit (2 keping)",
        examples=["Kit (2 keping)"]
    )
    form_factor: Literal["Desktop (UDIMM)", "Laptop (SODIMM)", "Server (RDIMM)"] = Field(
        ...,
        description="Faktor bentuk perangkat: Desktop (UDIMM), Laptop (SODIMM), atau Server (RDIMM)",
        examples=["Desktop (UDIMM)"]
    )
    is_ecc: Union[int, bool] = Field(
        0,
        description="Error-Correcting Code flag: 0/False = Non-ECC, 1/True = ECC",
        examples=[0]
    )

    @field_validator("is_ecc", mode="before")
    @classmethod
    def normalize_is_ecc(cls, v: Any) -> int:
        """Coerce boolean or integer input into 0 or 1."""
        if isinstance(v, bool):
            return 1 if v else 0
        try:
            val = int(v)
            if val in (0, 1):
                return val
        except (ValueError, TypeError):
            pass
        raise ValueError("is_ecc harus bernilai 0, 1, false, atau true.")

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
    lower_bound_p10: float = Field(..., description="Batas bawah estimasi persentil ke-10 (USD)")
    upper_bound_p90: float = Field(..., description="Batas atas estimasi persentil ke-90 (USD)")


class PredictionMetadata(BaseModel):
    model_name: str
    tree_count: int
    input_spec: Dict[str, Any]


class RAMPredictionResponse(BaseModel):
    success: bool = True
    currency: str = "USD"
    predicted_price: float = Field(..., description="Estimasi harga titik prediksi utama (USD)")
    confidence_interval: ConfidenceInterval
    metadata: PredictionMetadata


class HealthResponse(BaseModel):
    status: str = "healthy"
    service: str = "RAM Price Intelligence ML Service"
    model_loaded: bool
    model_name: Optional[str] = None
    scikit_learn_version: str
    python_version: str


# --- Custom Exception Handlers ---

@app.exception_handler(RequestValidationError)
async def validation_exception_handler(request: Request, exc: RequestValidationError):
    """Return clean, standardized JSON response on validation errors."""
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
    """Catch-all exception handler to ensure JSON response for server errors."""
    logger.exception(f"Unhandled server error on {request.url.path}: {exc}")
    return JSONResponse(
        status_code=status.HTTP_500_INTERNAL_SERVER_ERROR,
        content={
            "success": False,
            "error": "Internal Server Error",
            "message": "Terjadi kesalahan internal pada layanan Machine Learning.",
            "details": str(exc)
        }
    )


# --- API Routes ---

@app.get("/", summary="Root Index", tags=["General"])
def root_index():
    """Service status and quick info."""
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
    """Verify that the FastAPI service is running and the ML model is loaded."""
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
    """Return valid categories, supported speeds, capacities, and model evaluation metrics.

    Useful for frontend/Laravel dynamic dropdown population and analytics display.
    """
    if "meta" not in bundle_state:
        raise HTTPException(
            status_code=status.HTTP_503_SERVICE_UNAVAILABLE,
            detail="Model metadata belum siap dimuat."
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
    """Execute RAM Price prediction using the trained Random Forest model.

    Takes 8 required RAM specifications, applies preprocessing, and returns
    the point estimate along with 10th and 90th percentile bounds in USD.
    """
    if "pipeline" not in bundle_state or "meta" not in bundle_state:
        raise HTTPException(
            status_code=status.HTTP_503_SERVICE_UNAVAILABLE,
            detail="Model Machine Learning belum siap menerima inferensi."
        )

    try:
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

        # Predict using original bundle and preprocessing logic
        import time
        t_start = time.time()
        point, lo, hi = predict_price(bundle_state, spec)
        duration_ms = (time.time() - t_start) * 1000
        logger.info(
            f"Prediction completed in {duration_ms:.2f} ms | Spec: {spec['brand_group']} {spec['ram_generation']} "
            f"{spec['capacity_gb']}GB {spec['bus_speed_mhz']}MHz -> Point: ${point:.2f}"
        )

        # Ensure positive realistic numbers
        point = round(max(1.0, float(point)), 2)
        lo = round(max(1.0, float(lo)), 2)
        hi = round(max(1.0, float(hi)), 2)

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
        logger.exception(f"Inference error for input {request.model_dump()}: {e}")
        raise HTTPException(
            status_code=status.HTTP_500_INTERNAL_SERVER_ERROR,
            detail=f"Gagal memproses prediksi: {str(e)}"
        ) from e


if __name__ == "__main__":
    import uvicorn
    # Default port 8000 for FastAPI ML Service, overridable via ML_PORT or PORT env var
    port = int(os.getenv("ML_PORT", os.getenv("PORT", "8000")))
    uvicorn.run("main:app", host="127.0.0.1", port=port, reload=False)
