"""Logika prediksi (tanpa Streamlit) agar mudah diuji."""
import pickle
import numpy as np
import pandas as pd


def load_bundle(path="ram_model.pkl"):
    with open(path, "rb") as f:            # rb = read binary, seperti di buku (bab 3.7)
        return pickle.load(f)


def predict_price(bundle, spec: dict):
    """Mengembalikan (estimasi, batas_bawah, batas_atas) dalam USD.

    Estimasi = prediksi Random Forest. Rentang = persentil 10-90 dari prediksi
    tiap pohon (menggambarkan ketidakpastian model, bukan jaminan harga pasar).
    """
    pipe, meta = bundle["pipeline"], bundle["meta"]
    row = pd.DataFrame([spec])[meta["features"]]
    z = pipe.named_steps["prep"].transform(row)
    rf = pipe.named_steps["m"]
    per_tree = np.expm1(np.array([t.predict(z)[0] for t in rf.estimators_]))
    point = float(np.expm1(rf.predict(z)[0]))
    return point, float(np.percentile(per_tree, 10)), float(np.percentile(per_tree, 90))


def format_rupiah(x):
    return "Rp " + f"{x:,.0f}".replace(",", ".")
