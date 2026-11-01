"""Automated Test Suite for RAM Price Intelligence ML Service."""

import os
import sys
from pathlib import Path

# Add current directory to path
BASE_DIR = Path(__file__).resolve().parent
if str(BASE_DIR) not in sys.path:
    sys.path.insert(0, str(BASE_DIR))

from fastapi.testclient import TestClient
from main import app, bundle_state

client = TestClient(app)


def test_root():
    print("Testing GET / ...", end=" ")
    response = client.get("/")
    assert response.status_code == 200, f"Expected 200, got {response.status_code}"
    data = response.json()
    assert data["status"] == "online"
    assert "endpoints" in data
    print("PASSED")


def test_health():
    print("Testing GET /health ...", end=" ")
    response = client.get("/health")
    assert response.status_code == 200, f"Expected 200, got {response.status_code}"
    data = response.json()
    assert data["status"] == "healthy"
    assert data["model_loaded"] is True
    assert data["model_name"] == "Random Forest"
    assert "scikit_learn_version" in data
    assert "python_version" in data
    print("PASSED (Model loaded: True, Name: Random Forest)")


def test_metadata():
    print("Testing GET /metadata ...", end=" ")
    response = client.get("/metadata")
    assert response.status_code == 200, f"Expected 200, got {response.status_code}"
    data = response.json()
    assert data["success"] is True
    meta = data["metadata"]
    assert "features" in meta
    assert "categories" in meta
    assert "speeds" in meta
    assert "capacities" in meta
    assert len(meta["categories"]["brand_group"]) == 15
    print("PASSED")


def test_predict_ddr4_desktop():
    print("Testing POST /predict (DDR4 Desktop Kit) ...", end=" ")
    payload = {
        "ram_generation": "DDR4",
        "brand_group": "Corsair",
        "condition_group": "Baru",
        "capacity_gb": 16.0,
        "bus_speed_mhz": 3200.0,
        "unit_type": "Kit (2 keping)",
        "form_factor": "Desktop (UDIMM)",
        "is_ecc": 0
    }
    response = client.post("/predict", json=payload)
    assert response.status_code == 200, f"Expected 200, got {response.status_code}: {response.text}"
    data = response.json()
    assert data["success"] is True
    assert data["currency"] == "USD"
    price = data["predicted_price"]
    lo = data["confidence_interval"]["lower_bound_p10"]
    hi = data["confidence_interval"]["upper_bound_p90"]
    assert price > 0, f"Invalid price: {price}"
    assert lo <= price <= hi, f"Interval logic failed: lo={lo}, price={price}, hi={hi}"
    assert data["metadata"]["model_name"] == "Random Forest"
    assert data["metadata"]["tree_count"] == 300
    print(f"PASSED (Est: ${price:.2f}, P10: ${lo:.2f}, P90: ${hi:.2f})")


def test_predict_ddr5_desktop():
    print("Testing POST /predict (DDR5 Desktop 32GB 6000MHz) ...", end=" ")
    payload = {
        "ram_generation": "DDR5",
        "brand_group": "G.Skill",
        "condition_group": "Baru",
        "capacity_gb": 32.0,
        "bus_speed_mhz": 6000.0,
        "unit_type": "Kit (2 keping)",
        "form_factor": "Desktop (UDIMM)",
        "is_ecc": 0
    }
    response = client.post("/predict", json=payload)
    assert response.status_code == 200, f"Expected 200, got {response.status_code}: {response.text}"
    data = response.json()
    assert data["success"] is True
    price = data["predicted_price"]
    lo = data["confidence_interval"]["lower_bound_p10"]
    hi = data["confidence_interval"]["upper_bound_p90"]
    assert price > 0
    print(f"PASSED (Est: ${price:.2f}, P10: ${lo:.2f}, P90: ${hi:.2f})")


def test_predict_server_rdimm_ecc():
    print("Testing POST /predict (Server RDIMM 64GB ECC Bekas) ...", end=" ")
    payload = {
        "ram_generation": "DDR4",
        "brand_group": "Samsung",
        "condition_group": "Bekas",
        "capacity_gb": 64.0,
        "bus_speed_mhz": 2400.0,
        "unit_type": "Single",
        "form_factor": "Server (RDIMM)",
        "is_ecc": 1
    }
    response = client.post("/predict", json=payload)
    assert response.status_code == 200, f"Expected 200, got {response.status_code}: {response.text}"
    data = response.json()
    assert data["success"] is True
    price = data["predicted_price"]
    lo = data["confidence_interval"]["lower_bound_p10"]
    hi = data["confidence_interval"]["upper_bound_p90"]
    assert price > 0
    print(f"PASSED (Est: ${price:.2f}, P10: ${lo:.2f}, P90: ${hi:.2f})")


def test_predict_boolean_ecc_coercion():
    print("Testing POST /predict (is_ecc=true boolean coercion) ...", end=" ")
    payload = {
        "ram_generation": "DDR5",
        "brand_group": "SK hynix",
        "condition_group": "Baru",
        "capacity_gb": 48.0,
        "bus_speed_mhz": 5600.0,
        "unit_type": "Single",
        "form_factor": "Server (RDIMM)",
        "is_ecc": True  # boolean sent from client
    }
    response = client.post("/predict", json=payload)
    assert response.status_code == 200, f"Expected 200, got {response.status_code}: {response.text}"
    data = response.json()
    assert data["success"] is True
    assert data["metadata"]["input_spec"]["is_ecc"] == 1
    print("PASSED (Boolean True correctly coerced to int 1)")


def test_validation_invalid_generation():
    print("Testing validation error (DDR3 rejected) ...", end=" ")
    payload = {
        "ram_generation": "DDR3",  # Invalid
        "brand_group": "Corsair",
        "condition_group": "Baru",
        "capacity_gb": 8.0,
        "bus_speed_mhz": 1600.0,
        "unit_type": "Single",
        "form_factor": "Desktop (UDIMM)",
        "is_ecc": 0
    }
    response = client.post("/predict", json=payload)
    assert response.status_code == 422, f"Expected 422, got {response.status_code}"
    data = response.json()
    assert data["success"] is False
    assert data["error"] == "Validation Error"
    print("PASSED (Proper 422 response returned)")


def test_validation_invalid_brand():
    print("Testing validation error (invalid brand rejected) ...", end=" ")
    payload = {
        "ram_generation": "DDR4",
        "brand_group": "FakeBrandName",  # Invalid brand
        "condition_group": "Baru",
        "capacity_gb": 16.0,
        "bus_speed_mhz": 3200.0,
        "unit_type": "Single",
        "form_factor": "Desktop (UDIMM)",
        "is_ecc": 0
    }
    response = client.post("/predict", json=payload)
    assert response.status_code == 422, f"Expected 422, got {response.status_code}"
    data = response.json()
    assert data["success"] is False
    print("PASSED (Proper 422 response returned)")


def test_validation_missing_fields():
    print("Testing validation error (missing required fields) ...", end=" ")
    payload = {
        "ram_generation": "DDR4"
        # missing other fields
    }
    response = client.post("/predict", json=payload)
    assert response.status_code == 422, f"Expected 422, got {response.status_code}"
    data = response.json()
    assert data["success"] is False
    assert len(data["details"]) > 0
    print(f"PASSED (Detected {len(data['details'])} missing fields)")


def run_all_tests():
    print("=" * 60)
    print("RAM Price Intelligence ML Service - Test Suite")
    print("=" * 60)
    with TestClient(app) as test_client:
        test_root()
        test_health()
        test_metadata()
        test_predict_ddr4_desktop()
        test_predict_ddr5_desktop()
        test_predict_server_rdimm_ecc()
        test_predict_boolean_ecc_coercion()
        test_validation_invalid_generation()
        test_validation_invalid_brand()
        test_validation_missing_fields()
    print("=" * 60)
    print("ALL 10 TESTS PASSED SUCCESSFULLY!")
    print("=" * 60)


if __name__ == "__main__":
    run_all_tests()

