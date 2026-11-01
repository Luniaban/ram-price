# %% [markdown]
# # Prediksi Harga RAM (DDR4/DDR5) dengan Random Forest Regressor
# Mengikuti alur buku *Implementasi Algoritma Machine Learning Berbasis Web dengan Streamlit* (Abu Tholib, 2023):
# **muat data → pembersihan → pisah X/y → split → model → evaluasi → simpan pickle → aplikasi Streamlit.**
#
# Perbedaan dari buku: target (harga) berupa angka kontinu, sehingga memakai **regresi** dan evaluasi **MAE, RMSE, R²**
# (bukan accuracy/precision/recall).
#
# Dataset: *E-Commerce RAM Pricing Intelligence 2026* (Kaggle, kanchana1990). Harga dalam **USD**.

# %%
# 1. MEMUAT DATASET
import re, json, pickle, warnings
import numpy as np
import pandas as pd
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
warnings.filterwarnings("ignore")

df = pd.read_csv("ram_pricing_intelligence_2026.csv")
print(df.shape)
df.head()

# %%
# 2. PEMBERSIHAN DATA - cek nilai kosong
df.isnull().sum()

# %% [markdown]
# Kolom `wasPrice`, `sold`, `available`, `lastUpdated` banyak kosong dan merupakan **sinyal pasca-listing**
# (bukan spesifikasi RAM), jadi tidak dipakai sebagai fitur. Kolom `seller_id`, `itemLocation`, `mpn`, `title` juga tidak dipakai langsung;
# `title` hanya dipakai untuk mengekstrak informasi (kecepatan, form factor, ECC).

# %%
# 2b. Membuang baris yang bukan satu unit RAM normal
n0 = len(df)
bad_words = r"lot of|batch of|bulk|filler|box only|empty box|for parts|not working|heatsink only|pcs\b"
mask_bad = (
    df["title"].str.contains(bad_words, case=False, regex=True)
    | (df["unit_type"] == "Bulk")
    | (df["condition"] == "For parts or not working")
    | (df["ram_generation"] == "DDR3")          # hanya 2 baris
)
df = df[~mask_bad].copy()
print(f"Baris dibuang: {n0 - len(df)} dari {n0}  -> sisa {len(df)}")

# %%
# 2c. Rekayasa fitur dari judul listing
STD_SPEED = [1600, 1866, 2133, 2400, 2666, 2933, 3200, 3600, 4000, 4400, 4800, 5200, 5600, 6000, 6400, 6800, 7200, 7600, 8000, 8400]
PC_RATE = {"PC4": {12800:1600, 14900:1866, 17000:2133, 19200:2400, 21300:2666, 23400:2933, 25600:3200},
           "PC5": {32000:4000, 35200:4400, 38400:4800, 41600:5200, 44800:5600, 48000:6000, 51200:6400}}

def extract_speed(row):
    if pd.notna(row["bus_speed_mhz"]):
        return row["bus_speed_mhz"]
    t = row["title"]
    m = re.search(r"DDR[45]L?[-\s]?(\d{4,5})", t, re.I) or re.search(r"(\d{4,5})\s*(?:MHz|MT/?s)", t, re.I)
    if m and int(m.group(1)) in STD_SPEED:
        return float(m.group(1))
    m = re.search(r"(PC[45])L?[-\s](\d{4,5})", t, re.I)
    if m:
        return float(PC_RATE[m.group(1).upper()].get(int(m.group(2)), np.nan))
    return np.nan

def extract_capacity(row):
    t = row["title"]
    m = re.search(r"(\d+)\s*[xX]\s*(\d+)\s*GB", t) or re.search(r"(\d+)\s*GB\s*[xX]\s*(\d+)", t)   # 2 x 16GB, 8X64GB, 64GBx24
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
    if re.search(r"SO-?DIMM|laptop|notebook", t, re.I): return "Laptop (SODIMM)"
    if re.search(r"RDIMM|LRDIMM|registered|server|\bREG\b", t, re.I): return "Server (RDIMM)"
    return "Desktop (UDIMM)"

df["bus_speed_mhz"] = df.apply(extract_speed, axis=1)
df["capacity_gb"] = df.apply(extract_capacity, axis=1)
df["form_factor"] = df["title"].apply(form_factor)
df["is_ecc"] = (df["title"].str.contains(r"\bECC\b", case=False, regex=True) | (df["type"] == "ECC RAM")).astype(int)
print(df[["bus_speed_mhz", "capacity_gb"]].isna().sum())
df["form_factor"].value_counts()

# %%
# 2d. Merapikan merek & kondisi
BRAND_MAP = {"g. skill": "G.Skill", "g.skill": "G.Skill", "gskill": "G.Skill", "hynix": "SK hynix", "sk hynix": "SK hynix",
             "patriot memory": "Patriot", "patriot": "Patriot", "team group": "TeamGroup", "teamgroup": "TeamGroup", "t-force": "TeamGroup",
             "mb": "Generik", "major brand": "Generik", "unbranded": "Generik", "ram": "Generik", "mixed": "Generik", "generic": "Generik",
             "mixed brand": "Generik", "oem": "Generik", "does not apply": "Generik"}
raw = df["brand"].fillna("Generik").str.strip()
canon = raw.groupby(raw.str.lower()).agg(lambda s: s.value_counts().index[0])   # ejaan asli yang paling sering muncul
df["brand_clean"] = raw.str.lower().map(lambda b: BRAND_MAP.get(b, canon[b]))
top_brands = df["brand_clean"].value_counts().head(14).index.tolist()
df["brand_group"] = df["brand_clean"].where(df["brand_clean"].isin(top_brands), "Lainnya")

COND_MAP = {"New": "Baru", "Open box": "Open box", "Used": "Bekas",
            "Excellent - Refurbished": "Refurbished", "Very Good - Refurbished": "Refurbished"}
df["condition_group"] = df["condition"].map(COND_MAP)
df["unit_type"] = df["unit_type"].replace({"Dual Kit": "Kit (2 keping)"})
print(df["brand_group"].value_counts().to_dict())
print(df["condition_group"].value_counts().to_dict())

# %%
# 2e. Baris final: buang yang kapasitas/harga tidak terisi, lalu isi kecepatan kosong dengan median per generasi
FEATURES = ["ram_generation", "brand_group", "condition_group", "capacity_gb", "bus_speed_mhz", "unit_type", "form_factor", "is_ecc"]
df = df.dropna(subset=["capacity_gb", "price", "condition_group"]).copy()
df["bus_speed_mhz"] = df.groupby("ram_generation")["bus_speed_mhz"].transform(lambda s: s.fillna(s.median()))
df = df.dropna(subset=["bus_speed_mhz"])
df = df[FEATURES + ["price", "title"]].reset_index(drop=True)
print("Data bersih:", df.shape)
df.to_csv("ram_clean.csv", index=False)
df.describe().T

# %%
# Distribusi harga: sangat miring ke kanan -> dipakai transformasi log pada target
fig, ax = plt.subplots(1, 2, figsize=(10, 3.5))
ax[0].hist(df["price"], bins=50); ax[0].set_title("Harga (USD)")
ax[1].hist(np.log1p(df["price"]), bins=50); ax[1].set_title("log(1 + Harga)")
plt.tight_layout(); plt.show()

# %%
# 3. MEMISAHKAN X DAN y, LALU SPLIT 80% TRAINING / 20% TESTING
from sklearn.model_selection import train_test_split
X = df[FEATURES]
y = np.log1p(df["price"])          # target dalam skala log
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=0)
print(X_train.shape, X_test.shape)

# %%
# 4. MEMBUAT MODEL - bandingkan beberapa algoritma regresi (tiap model dibungkus Pipeline agar preprocessing ikut tersimpan)
from sklearn.compose import ColumnTransformer
from sklearn.pipeline import Pipeline
from sklearn.preprocessing import OneHotEncoder, StandardScaler
from sklearn.impute import SimpleImputer
from sklearn.linear_model import Ridge
from sklearn.tree import DecisionTreeRegressor
from sklearn.ensemble import RandomForestRegressor, HistGradientBoostingRegressor
from sklearn.model_selection import cross_val_score, KFold

CAT = ["ram_generation", "brand_group", "condition_group", "unit_type", "form_factor"]
NUM = ["capacity_gb", "bus_speed_mhz", "is_ecc"]

from sklearn.preprocessing import FunctionTransformer

def make_prep(linear=False):
    if linear:   # model linear: kapasitas dalam skala log + standarisasi (agar tidak mengekstrapolasi liar)
        cap = Pipeline([("log", FunctionTransformer(np.log2)), ("sc", StandardScaler())])
        oth = Pipeline([("imp", SimpleImputer(strategy="median")), ("sc", StandardScaler())])
        return ColumnTransformer([("cat", OneHotEncoder(handle_unknown="ignore", sparse_output=False), CAT),
                                  ("cap", cap, ["capacity_gb"]), ("num", oth, ["bus_speed_mhz", "is_ecc"])])
    return ColumnTransformer([("cat", OneHotEncoder(handle_unknown="ignore", sparse_output=False), CAT),
                              ("num", SimpleImputer(strategy="median"), NUM)])

candidates = {
    "Regresi Linear (Ridge)": Pipeline([("prep", make_prep(linear=True)), ("m", Ridge(alpha=1.0))]),
    "Decision Tree":          Pipeline([("prep", make_prep()), ("m", DecisionTreeRegressor(max_depth=12, min_samples_leaf=3, random_state=0))]),
    "Random Forest":          Pipeline([("prep", make_prep()), ("m", RandomForestRegressor(n_estimators=300, min_samples_leaf=2, n_jobs=-1, random_state=0))]),
    "Gradient Boosting":      Pipeline([("prep", make_prep()), ("m", HistGradientBoostingRegressor(learning_rate=0.08, max_iter=300, random_state=0))]),
}
kf = KFold(5, shuffle=True, random_state=0)
for name, pipe in candidates.items():
    cv = cross_val_score(pipe, X_train, y_train, cv=kf, scoring="r2")
    print(f"{name:24s} CV R2 (skala log) = {cv.mean():.3f} +/- {cv.std():.3f}")

# %%
# 5. EVALUASI MODEL pada data testing (metrik dihitung dalam USD)
from sklearn.metrics import mean_absolute_error, mean_squared_error, r2_score

def evaluate(pipe):
    pipe.fit(X_train, y_train)
    pred = np.expm1(pipe.predict(X_test)); true = np.expm1(y_test)
    return {"MAE_USD": mean_absolute_error(true, pred),
            "RMSE_USD": float(np.sqrt(mean_squared_error(true, pred))),
            "R2_USD": r2_score(true, pred),
            "R2_log": r2_score(y_test, np.log1p(pred)),
            "Median_APE_%": float(np.median(np.abs(pred - true) / true) * 100)}

# baseline: median harga per generasi
base_pred = X_test["ram_generation"].map(np.expm1(y_train).groupby(X_train["ram_generation"]).median())
true = np.expm1(y_test)
results = {"Baseline (median per generasi)": {"MAE_USD": mean_absolute_error(true, base_pred),
           "RMSE_USD": float(np.sqrt(mean_squared_error(true, base_pred))), "R2_USD": r2_score(true, base_pred),
           "R2_log": r2_score(y_test, np.log1p(base_pred)), "Median_APE_%": float(np.median(np.abs(base_pred - true) / true) * 100)}}
for name, pipe in candidates.items():
    results[name] = evaluate(pipe)
res = pd.DataFrame(results).T.round(3)
print(res)
res

# %%
# Prediksi vs aktual (Random Forest)
rf_pipe = candidates["Random Forest"]
pred_rf = np.expm1(rf_pipe.predict(X_test))
plt.figure(figsize=(5, 5)); plt.scatter(true, pred_rf, s=8, alpha=.5)
lim = [10, true.max()]; plt.plot(lim, lim, "r--"); plt.xscale("log"); plt.yscale("log")
plt.xlabel("Harga aktual (USD)"); plt.ylabel("Prediksi (USD)"); plt.title("Random Forest: prediksi vs aktual"); plt.show()

# %%
# Fitur paling berpengaruh (Random Forest)
names = rf_pipe.named_steps["prep"].get_feature_names_out()
imp = pd.Series(rf_pipe.named_steps["m"].feature_importances_, index=names).sort_values(ascending=False)
imp.head(12)

# %%
# 6. MENYIMPAN MODEL DENGAN PICKLE (model terbaik diputuskan dari tabel evaluasi di atas)
final_name = "Random Forest"
final_pipe = candidates[final_name]
final_pipe.fit(X, y)                                  # latih ulang di seluruh data bersih

meta = {
    "model_name": final_name,
    "features": FEATURES,
    "categories": {c: sorted(df[c].unique().tolist()) for c in CAT},
    "speeds": {g: sorted(v for v, n in df.loc[df.ram_generation == g, "bus_speed_mhz"].astype(int).value_counts().items()
                         if v in STD_SPEED and n >= 8) for g in ["DDR4", "DDR5"]},
    "capacities": sorted(df["capacity_gb"].unique().astype(int).tolist()),
    "metrics_test": res.to_dict(orient="index"),
    "importance": imp.head(15).round(4).to_dict(),
    "n_rows": int(len(df)),
}
with open("ram_model.pkl", "wb") as f:
    pickle.dump({"pipeline": final_pipe, "meta": meta}, f)
json.dump(meta, open("meta.json", "w"), indent=1)
print("Tersimpan: ram_model.pkl, meta.json, ram_clean.csv")
