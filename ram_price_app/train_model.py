# %% [markdown]
# # Prediksi Harga RAM (DDR4/DDR5) dengan Random Forest Regressor
# Alur Rekayasa Machine Learning Lengkap:
# **Muat Data Mentah → Pembersihan Data & Ekstraksi Fitur (Regex) → Pisah Fitur/Target → Split Train/Test →
# Pembuatan Pipeline Preprocessing → Pelatihan & Evaluasi Komparatif → Serialisasi Model (Pickle & JSON).**
#
# Target: Harga pasar wajar dalam mata uang **USD**.
# Karena target berupa angka kontinu dan memiliki skewness tinggi, digunakan **regresi dengan transformasi target log1p(price)**.
# Evaluasi menggunakan metrik: **MAE, RMSE, R² (USD & log), serta Median APE (%)**.
#
# Dataset Sumber: *E-Commerce RAM Pricing Intelligence 2026* (Kaggle, kanchana1990).

# %%
# ==============================================================================
# 1. MEMUAT DATASET MENTAH (RAW DATA INGESTION)
# ==============================================================================
# Mengimpor pustaka utama untuk pengolahan data numerik, regex, pemodelan, dan visualisasi
import re
import json
import pickle
import warnings
import numpy as np
import pandas as pd
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt

# Menonaktifkan peringatan warning yang tidak kritikal agar output terminal tetap bersih
warnings.filterwarnings("ignore")

# Membaca dataset mentah hasil scraping pasar e-commerce Amerika Serikat (Maret–April 2026)
df = pd.read_csv("ram_pricing_intelligence_2026.csv")
print("Dimensi data mentah:", df.shape)
df.head()

# %%
# ==============================================================================
# 2. PEMBERSIHAN DATA (DATA CLEANING) & FILTERING
# ==============================================================================
# 2a. Memeriksa keberadaan nilai kosong (missing values) pada seluruh kolom dataset mentah
print("Jumlah nilai kosong per kolom:")
print(df.isnull().sum())

# Kolom seperti wasPrice, sold, available, dan lastUpdated tidak digunakan sebagai fitur
# karena merupakan metrik pasca-listing (bukan atribut fisik spesifikasi RAM).
# Kolom seller_id, itemLocation, mpn, dan title juga tidak dimasukkan langsung sebagai fitur input,
# melainkan hanya digunakan untuk ekstraksi informasi (kecepatan bus, form factor, dan ECC).

# %%
# 2b. Mengeliminasi baris yang bukan merupakan unit modul RAM normal/fungsional
# Menghapus listing aksesoris kosong, heatsink saja, barang rongsok/for parts, atau unit bulk borongan
n0 = len(df)
bad_words = r"lot of|batch of|bulk|filler|box only|empty box|for parts|not working|heatsink only|pcs\b"
mask_bad = (
    df["title"].str.contains(bad_words, case=False, regex=True)
    | (df["unit_type"] == "Bulk")
    | (df["condition"] == "For parts or not working")
    | (df["ram_generation"] == "DDR3")          # Hanya terdapat 2 baris DDR3, dieliminasi agar model fokus pada DDR4 & DDR5
)
df = df[~mask_bad].copy()
print(f"Baris listing abnormal dibuang: {n0 - len(df)} dari {n0} -> Sisa baris valid: {len(df)}")

# %%
# ==============================================================================
# 2c. REKAYASA FITUR BERBASIS REGULAR EXPRESSION (FEATURE ENGINEERING FROM TITLE)
# ==============================================================================
# Daftar kecepatan bus standar JEDEC yang umum di pasar
STD_SPEED = [1600, 1866, 2133, 2400, 2666, 2933, 3200, 3600, 4000, 4400, 4800, 5200, 5600, 6000, 6400, 6800, 7200, 7600, 8000, 8400]

# Peta konversi PC Transfer Rate standar industri ke frekuensi Megahertz (MHz)
PC_RATE = {
    "PC4": {12800: 1600, 14900: 1866, 17000: 2133, 19200: 2400, 21300: 2666, 23400: 2933, 25600: 3200},
    "PC5": {32000: 4000, 35200: 4400, 38400: 4800, 41600: 5200, 44800: 5600, 48000: 6000, 51200: 6400}
}

def extract_speed(row):
    """Mengekstrak frekuensi bus kecepatan (MHz) dari kolom atau teks judul listing."""
    if pd.notna(row["bus_speed_mhz"]):
        return row["bus_speed_mhz"]
    t = row["title"]
    # Mencari pola seperti DDR4-3200 atau 6000MHz
    m = re.search(r"DDR[45]L?[-\s]?(\d{4,5})", t, re.I) or re.search(r"(\d{4,5})\s*(?:MHz|MT/?s)", t, re.I)
    if m and int(m.group(1)) in STD_SPEED:
        return float(m.group(1))
    # Mencari pola PC rate seperti PC4-21300
    m = re.search(r"(PC[45])L?[-\s](\d{4,5})", t, re.I)
    if m:
        return float(PC_RATE[m.group(1).upper()].get(int(m.group(2)), np.nan))
    return np.nan

def extract_capacity(row):
    """Mengekstrak total kapasitas memori dalam Gigabyte (GB) dari judul jika konfigurasi kit."""
    t = row["title"]
    # Pola perkalian kit: misal 2x16GB = 32GB total
    m = re.search(r"(\d+)\s*[xX]\s*(\d+)\s*GB", t) or re.search(r"(\d+)\s*GB\s*[xX]\s*(\d+)", t)
    if m:
        total = int(m.group(1)) * int(m.group(2))
        if pd.isna(row["capacity_gb"]) or total > row["capacity_gb"]:
            return float(total)
    if pd.isna(row["capacity_gb"]):
        m = re.search(r"(\d+)\s*GB", t, re.I)
        if m:
            return float(m.group(1))
    return row["capacity_gb"]

def form_factor(t):
    """Menentukan faktor bentuk modul RAM (Desktop, Laptop, atau Server) berdasarkan teks judul."""
    if re.search(r"SO-?DIMM|laptop|notebook", t, re.I):
        return "Laptop (SODIMM)"
    if re.search(r"RDIMM|LRDIMM|registered|server|\bREG\b", t, re.I):
        return "Server (RDIMM)"
    return "Desktop (UDIMM)"

# Menerapkan fungsi ekstraksi fitur regex ke seluruh baris dataset
df["bus_speed_mhz"] = df.apply(extract_speed, axis=1)
df["capacity_gb"] = df.apply(extract_capacity, axis=1)
df["form_factor"] = df["title"].apply(form_factor)
df["is_ecc"] = (df["title"].str.contains(r"\bECC\b", case=False, regex=True) | (df["type"] == "ECC RAM")).astype(int)

# %%
# ==============================================================================
# 2d. NORMALISASI MEREK & PENGELOMPOKAN KONDISI FISIK
# ==============================================================================
# Kamus penyelarasan variasi penulisan merek yang tidak baku
BRAND_MAP = {
    "g. skill": "G.Skill", "g.skill": "G.Skill", "gskill": "G.Skill",
    "hynix": "SK hynix", "sk hynix": "SK hynix",
    "patriot memory": "Patriot", "patriot": "Patriot",
    "team group": "TeamGroup", "teamgroup": "TeamGroup", "t-force": "TeamGroup",
    "mb": "Generik", "major brand": "Generik", "unbranded": "Generik",
    "ram": "Generik", "mixed": "Generik", "generic": "Generik",
    "mixed brand": "Generik", "oem": "Generik", "does not apply": "Generik"
}

raw_brand = df["brand"].fillna("Generik").str.strip()
canon = raw_brand.groupby(raw_brand.str.lower()).agg(lambda s: s.value_counts().index[0])
df["brand_clean"] = raw_brand.str.lower().map(lambda b: BRAND_MAP.get(b, canon.get(b, "Lainnya")))

# Memilih 14 merek dengan frekuensi kemunculan tertinggi; sisanya dimasukkan ke kategori 'Lainnya'
top_brands = df["brand_clean"].value_counts().head(14).index.tolist()
df["brand_group"] = df["brand_clean"].where(df["brand_clean"].isin(top_brands), "Lainnya")

# Penyelarasan kondisi fisik barang ke 4 kelompok utama
COND_MAP = {
    "New": "Baru",
    "Open box": "Open box",
    "Used": "Bekas",
    "Excellent - Refurbished": "Refurbished",
    "Very Good - Refurbished": "Refurbished"
}
df["condition_group"] = df["condition"].map(COND_MAP)
df["unit_type"] = df["unit_type"].replace({"Dual Kit": "Kit (2 keping)"})

# %%
# ==============================================================================
# 2e. MEMBENTUK DATASET BERSIH FINAL (CLEAN DATASET)
# ==============================================================================
# Menentukan 8 fitur formal input model
FEATURES = [
    "ram_generation", "brand_group", "condition_group",
    "capacity_gb", "bus_speed_mhz", "unit_type",
    "form_factor", "is_ecc"
]

# Menghapus baris yang memiliki nilai kosong pada kolom esensial
df = df.dropna(subset=["capacity_gb", "price", "condition_group"]).copy()

# Mengisi kekosongan kecepatan bus dengan nilai median per generasi (DDR4 / DDR5)
df["bus_speed_mhz"] = df.groupby("ram_generation")["bus_speed_mhz"].transform(lambda s: s.fillna(s.median()))
df = df.dropna(subset=["bus_speed_mhz"])

# Menyimpan hanya kolom fitur yang diperlukan ditambah target harga dan judul
df = df[FEATURES + ["price", "title"]].reset_index(drop=True)
print("Dimensi dataset bersih final:", df.shape)

# Mengekspor dataset bersih ke format CSV
df.to_csv("ram_clean.csv", index=False)

# %%
# ==============================================================================
# 3. PEMISAHAN FITUR (X), TARGET (y), DAN TRAIN-TEST SPLIT
# ==============================================================================
from sklearn.model_selection import train_test_split

X = df[FEATURES]

# Transformasi target ke skala logaritmik: log(1 + price) untuk mengatasi skewness ekstrem harga pasar
y = np.log1p(df["price"])

# Melakukan pembagian data: 80% data latih (training set) dan 20% data uji (test set)
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=0)
print(f"Dimensi Training: {X_train.shape}, Dimensi Testing: {X_test.shape}")

# %%
# ==============================================================================
# 4. MEMBANGUN PIPELINE PREPROCESSING & EVALUASI ALGORITMA KANDIDAT
# ==============================================================================
from sklearn.compose import ColumnTransformer
from sklearn.pipeline import Pipeline
from sklearn.preprocessing import OneHotEncoder, StandardScaler, FunctionTransformer
from sklearn.impute import SimpleImputer
from sklearn.linear_model import Ridge
from sklearn.tree import DecisionTreeRegressor
from sklearn.ensemble import RandomForestRegressor, HistGradientBoostingRegressor
from sklearn.model_selection import cross_val_score, KFold

# Definisi kolom kategorikal dan numerikal
CAT = ["ram_generation", "brand_group", "condition_group", "unit_type", "form_factor"]
NUM = ["capacity_gb", "bus_speed_mhz", "is_ecc"]

def make_prep(linear=False):
    """
    Membangun ColumnTransformer untuk standarisasi dan encoding fitur.
    Jika linear=True, kapasitas ditransformasikan ke log2 dan distandarisasi untuk model linier.
    Jika linear=False (default untuk tree-based), menerapkan OneHotEncoder pada CAT dan SimpleImputer pada NUM.
    """
    if linear:
        cap = Pipeline([("log", FunctionTransformer(np.log2)), ("sc", StandardScaler())])
        oth = Pipeline([("imp", SimpleImputer(strategy="median")), ("sc", StandardScaler())])
        return ColumnTransformer([
            ("cat", OneHotEncoder(handle_unknown="ignore", sparse_output=False), CAT),
            ("cap", cap, ["capacity_gb"]),
            ("num", oth, ["bus_speed_mhz", "is_ecc"])
        ])
    return ColumnTransformer([
        ("cat", OneHotEncoder(handle_unknown="ignore", sparse_output=False), CAT),
        ("num", SimpleImputer(strategy="median"), NUM)
    ])

# Daftar algoritma kandidat yang diuji dalam penelitian komparatif
candidates = {
    "Regresi Linear (Ridge)": Pipeline([("prep", make_prep(linear=True)), ("m", Ridge(alpha=1.0))]),
    "Decision Tree":          Pipeline([("prep", make_prep()), ("m", DecisionTreeRegressor(max_depth=12, min_samples_leaf=3, random_state=0))]),
    "Random Forest":          Pipeline([("prep", make_prep()), ("m", RandomForestRegressor(n_estimators=300, min_samples_leaf=2, n_jobs=-1, random_state=0))]),
    "Gradient Boosting":      Pipeline([("prep", make_prep()), ("m", HistGradientBoostingRegressor(learning_rate=0.08, max_iter=300, random_state=0))]),
}

# Evaluasi 5-Fold Cross Validation pada skala log
kf = KFold(5, shuffle=True, random_state=0)
print("\nHasil 5-Fold Cross Validation (R2 Skala Log):")
for name, pipe in candidates.items():
    cv = cross_val_score(pipe, X_train, y_train, cv=kf, scoring="r2")
    print(f"{name:24s} CV R2 (skala log) = {cv.mean():.3f} +/- {cv.std():.3f}")

# %%
# ==============================================================================
# 5. EVALUASI MODEL PADA DATA UJI INDEPENDEN (20% TEST SET)
# ==============================================================================
from sklearn.metrics import mean_absolute_error, mean_squared_error, r2_score

def evaluate(pipe):
    """Melatih pipeline pada data latih dan mengevaluasi seluruh metrik pada data uji dalam satuan USD riil."""
    pipe.fit(X_train, y_train)
    # Membalikkan skala logaritmik ke harga asli USD menggunakan expm1()
    pred = np.expm1(pipe.predict(X_test))
    true = np.expm1(y_test)
    return {
        "MAE_USD": mean_absolute_error(true, pred),
        "RMSE_USD": float(np.sqrt(mean_squared_error(true, pred))),
        "R2_USD": r2_score(true, pred),
        "R2_log": r2_score(y_test, np.log1p(pred)),
        "Median_APE_%": float(np.median(np.abs(pred - true) / true) * 100)
    }

# Evaluasi model Baseline sederhana (median harga per generasi) sebagai pembanding
base_pred = X_test["ram_generation"].map(np.expm1(y_train).groupby(X_train["ram_generation"]).median())
true = np.expm1(y_test)
results = {
    "Baseline (median per generasi)": {
        "MAE_USD": mean_absolute_error(true, base_pred),
        "RMSE_USD": float(np.sqrt(mean_squared_error(true, base_pred))),
        "R2_USD": r2_score(true, base_pred),
        "R2_log": r2_score(y_test, np.log1p(base_pred)),
        "Median_APE_%": float(np.median(np.abs(base_pred - true) / true) * 100)
    }
}

for name, pipe in candidates.items():
    results[name] = evaluate(pipe)

res = pd.DataFrame(results).T.round(3)
print("\nTabel Hasil Evaluasi Data Uji (Test Set 20%):")
print(res)

# %%
# ==============================================================================
# 6. MENGHITUNG FITUR PALING BERPENGARUH (FEATURE IMPORTANCE)
# ==============================================================================
rf_pipe = candidates["Random Forest"]
rf_pipe.fit(X_train, y_train)
feature_names = rf_pipe.named_steps["prep"].get_feature_names_out()
imp = pd.Series(rf_pipe.named_steps["m"].feature_importances_, index=feature_names).sort_values(ascending=False)
print("\nTop 12 Fitur Paling Berpengaruh (Random Forest):")
print(imp.head(12))

# %%
# ==============================================================================
# 7. SERIALISASI MODEL TERBAIK & METADATA KE DALAM BERKAS (PICKLE & JSON)
# ==============================================================================
# Model Random Forest dipilih karena memiliki akurasi tinggi (Median APE 9.096%)
# dan struktur ensemble 300 pohon memungkinkan penghitungan interval ketidakpastian (P10 & P90).
final_name = "Random Forest"
final_pipe = candidates[final_name]

# Melatih ulang model terpilih pada 100% data bersih untuk memaksimalkan representasi pengetahuan pasar
final_pipe.fit(X, y)

# Menyusun kamus metadata teknis untuk konsumsi aplikasi web
meta = {
    "model_name": final_name,
    "features": FEATURES,
    "categories": {c: sorted(df[c].unique().tolist()) for c in CAT},
    "speeds": {
        g: sorted(v for v, n in df.loc[df.ram_generation == g, "bus_speed_mhz"].astype(int).value_counts().items()
                  if v in STD_SPEED and n >= 8)
        for g in ["DDR4", "DDR5"]
    },
    "capacities": sorted(df["capacity_gb"].unique().astype(int).tolist()),
    "metrics_test": res.to_dict(orient="index"),
    "importance": imp.head(15).round(4).to_dict(),
    "n_rows": int(len(df)),
}

# Menyimpan bundle objek pipeline dan metadata ke berkas ram_model.pkl
with open("ram_model.pkl", "wb") as f:
    pickle.dump({"pipeline": final_pipe, "meta": meta}, f)

# Menyimpan metadata ke berkas meta.json
with open("meta.json", "w") as f:
    json.dump(meta, f, indent=1)

print("\nSukses menyimpan berkas:")
print("1. ram_model.pkl (Bundel Serialisasi Pickle)")
print("2. meta.json (Metadata Kategori & Evaluasi)")
print("3. ram_clean.csv (Dataset Bersih 2.700 Baris)")
