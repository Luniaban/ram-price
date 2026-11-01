"""
Modul Utilitas Machine Learning RAM Price Intelligence (Aplikasi Asli).

Modul ini berisi fungsi-fungsi inti untuk:
1. Memuat model Machine Learning yang tersimpan dalam format serialisasi biner (Pickle).
2. Menjalankan pra-pemrosesan data dan kalkulasi inferensi menggunakan Random Forest Regressor.
3. Menghitung rentang estimasi ketidakpastian persentil ke-10 (P10) dan persentil ke-90 (P90).
4. Melakukan pemformatan angka ke dalam mata uang Rupiah (IDR).
"""

import pickle
from typing import Any, Dict, Tuple
import numpy as np
import pandas as pd


def load_bundle(path: str = "ram_model.pkl") -> Dict[str, Any]:
    """
    Memuat berkas bundel model Machine Learning dari penyimpanan lokal ke dalam memori.

    Berkas bundel ini berisi dictionary dengan dua komponen utama:
    - 'pipeline': Objek Scikit-Learn Pipeline lengkap yang menggabungkan tahap
      pra-pemrosesan (ColumnTransformer) dan model regresi (Random Forest).
    - 'meta': Metadata pelatihan model, mencakup daftar urutan fitur wajib, kategori unik,
      rentang kecepatan bus yang valid per generasi, dan metrik hasil evaluasi data uji.

    Parameter:
        path (str): Lokasi path absolut atau relatif dari berkas model biner (.pkl).

    Return:
        Dict[str, Any]: Dictionary berisi objek pipeline dan metadata model.
    """
    # Membuka berkas dalam mode 'rb' (read binary) untuk membaca objek yang telah di-pickle
    with open(path, "rb") as f:
        return pickle.load(f)


def predict_price(bundle: Dict[str, Any], spec: dict) -> Tuple[float, float, float]:
    """
    Menjalankan estimasi harga RAM berdasarkan spesifikasi perangkat keras input.

    Proses yang dilakukan fungsi ini meliputi:
    1. Menyusun DataFrame satu baris dengan urutan fitur yang identik dengan saat pelatihan.
    2. Menjalankan tahap pra-pemrosesan (prep) melalui ColumnTransformer:
       - Mengubah 5 fitur kategorikal menjadi representasi numerik (One-Hot Encoding).
       - Menangani nilai numerik dengan pengisian nilai median jika diperlukan (SimpleImputer).
    3. Mengambil estimator Random Forest ('m') yang terdiri atas 300 pohon keputusan.
    4. Menjalankan inferensi pada setiap pohon keputusan secara individual.
    5. Mengembalikan nilai target dari skala logaritmik ke skala riil USD menggunakan expm1(),
       karena target saat pelatihan model ditransformasikan menggunakan log1p(price).
    6. Menghitung nilai titik estimasi utama (point estimate) dan batas ketidakpastian:
       - Titik Estimasi: Prediksi rata-rata ensemble Random Forest.
       - Batas Bawah (P10): Persentil ke-10 dari sebaran 300 pohon keputusan.
       - Batas Atas (P90): Persentil ke-90 dari sebaran 300 pohon keputusan.

    Parameter:
        bundle (dict): Bundel model yang memuat 'pipeline' dan 'meta'.
        spec (dict): Dictionary 8 fitur spesifikasi hardware RAM dari pengguna.

    Return:
        Tuple[float, float, float]: (titik_estimasi, batas_bawah_p10, batas_atas_p90) dalam USD.
    """
    # Mengekstrak komponen pipeline Scikit-Learn dan metadata pelatihan
    pipe = bundle["pipeline"]
    meta = bundle["meta"]

    # 1. Menyusun input menjadi DataFrame dan menyelaraskan urutan kolom fitur
    # Urutan fitur HARUS sesuai dengan meta["features"] agar matriks input cocok dengan encoder
    row = pd.DataFrame([spec])[meta["features"]]

    # 2. Menjalankan tahapan preprocessing (OneHotEncoder & Imputer) yang tersimpan pada named step 'prep'
    # Hasil transformasi z berupa matriks numerik 29 dimensi
    prep_transformer = pipe.named_steps["prep"]
    z = prep_transformer.transform(row)

    # 3. Mengambil model estimator ensemble Random Forest pada named step 'm'
    rf_regressor = pipe.named_steps["m"]

    # 4. Melakukan prediksi pada masing-masing pohon (total 300 estimators)
    # Output tiap pohon berada dalam skala log(1 + price), sehingga dikembalikan menggunakan np.expm1()
    tree_predictions = np.array([tree.predict(z)[0] for tree in rf_regressor.estimators_])
    per_tree_usd = np.expm1(tree_predictions)

    # 5. Menghitung titik estimasi utama dari ensemble model
    point_estimate_log = rf_regressor.predict(z)[0]
    point_estimate_usd = float(np.expm1(point_estimate_log))

    # 6. Menghitung batas dispersi empiris persentil ke-10 dan ke-90
    lower_bound_p10 = float(np.percentile(per_tree_usd, 10))
    upper_bound_p90 = float(np.percentile(per_tree_usd, 90))

    return point_estimate_usd, lower_bound_p10, upper_bound_p90


def format_rupiah(x: float) -> str:
    """
    Memformat angka numerik ke dalam representasi format mata uang Rupiah Indonesia (IDR).

    Contoh: 1790000 -> "Rp 1.790.000"

    Parameter:
        x (float): Nilai nominal mata uang dalam bentuk angka.

    Return:
        str: String terformat dengan awalan 'Rp ' dan pemisah ribuan berupa titik.
    """
    return "Rp " + f"{x:,.0f}".replace(",", ".")
