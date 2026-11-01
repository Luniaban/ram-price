# Jalankan dengan: streamlit run webRAM.py
import pandas as pd
import streamlit as st
from ram_utils import format_rupiah, load_bundle, predict_price

st.set_page_config(
    page_title="Prediksi Harga RAM",
    page_icon=":material/memory:",
    layout="wide",
)


@st.cache_resource
def get_bundle():
    return load_bundle("ram_model.pkl")


@st.cache_data
def get_data():
    return pd.read_csv("ram_clean.csv")


bundle = get_bundle()
meta = bundle["meta"]
cats = meta["categories"]

with st.sidebar:
    st.markdown("### :material/memory: RAM Price")
    st.caption("Estimasi harga memori")
    menu = ["Prediksi Harga", "Eksplorasi Data", "Performa Model", "Tentang"]
    choice = st.selectbox("Navigasi", menu)
    kurs = st.number_input(
        "Kurs USD → IDR",
        min_value=1000,
        value=17900,
        step=50,
        help="Nilai awal mengikuti kurs rujukan awal Oktober 2026. Ubah sesuai kurs hari ini.",
    )

if choice == "Prediksi Harga":
    st.title("Prediksi harga RAM", icon=":material/memory:")
    st.caption(
        "Estimasi berbasis Random Forest Regressor dan 2.700 listing RAM DDR4/DDR5 "
        "dari Maret–April 2026."
    )

    with st.container(border=True):
        st.subheader("Spesifikasi RAM", icon=":material/tune:")
        col1, col2, col3 = st.columns(3)
        with col1:
            gen = st.selectbox("Generasi", ["DDR5", "DDR4"])
            form = st.selectbox("Tipe perangkat", cats["form_factor"])
            caps = [
                c
                for c in meta["capacities"]
                if c in (4, 8, 12, 16, 24, 32, 48, 64, 96, 128, 192, 256, 384, 512)
            ]
            cap = st.selectbox(
                "Kapasitas total (GB)",
                caps,
                index=caps.index(16),
            )
        with col2:
            speed = st.selectbox(
                "Kecepatan bus (MHz)",
                meta["speeds"][gen],
                index=min(
                    len(meta["speeds"][gen]) // 2,
                    len(meta["speeds"][gen]) - 1,
                ),
            )
            unit = st.selectbox("Konfigurasi", cats["unit_type"])
            ecc = st.checkbox(
                "Memiliki ECC",
                value=(form == "Server (RDIMM)"),
                help="Error-correcting code, umumnya digunakan pada server/workstation.",
            )
        with col3:
            brand = st.selectbox("Merek", cats["brand_group"])
            cond = st.selectbox("Kondisi", cats["condition_group"])

        submitted = st.button(
            "Hitung estimasi harga",
            type="primary",
            width="stretch",
            icon=":material/calculate:",
        )

    if submitted:
        spec = {
            "ram_generation": gen,
            "brand_group": brand,
            "condition_group": cond,
            "capacity_gb": float(cap),
            "bus_speed_mhz": float(speed),
            "unit_type": unit,
            "form_factor": form,
            "is_ecc": int(ecc),
        }
        est, lo, hi = predict_price(bundle, spec)

        with st.container(border=True):
            st.success(
                f"Estimasi harga: **${est:,.0f}** ≈ **{format_rupiah(est * kurs)}**",
                icon=":material/check_circle:",
            )
            m1, m2, m3 = st.columns(3)
            m1.metric(
                "Perkiraan bawah (P10)",
                f"${lo:,.0f}",
                format_rupiah(lo * kurs),
                delta_color="off",
            )
            m2.metric(
                "Estimasi (Random Forest)",
                f"${est:,.0f}",
                format_rupiah(est * kurs),
                delta_color="off",
            )
            m3.metric(
                "Perkiraan atas (P90)",
                f"${hi:,.0f}",
                format_rupiah(hi * kurs),
                delta_color="off",
            )

        if cap >= 128:
            st.warning(
                "Kapasitas ≥128 GB jarang di data latih (kit server). "
                "Estimasi di rentang ini kurang andal.",
                icon=":material/warning:",
            )
        st.info(
            "Ini harga **listing pasar AS (USD)**, bukan harga toko di Indonesia. "
            "Gunakan sebagai pembanding relatif; perhitungan rupiah belum memasukkan "
            "ongkir, pajak impor, atau margin penjual lokal.",
            icon=":material/info:",
        )

elif choice == "Eksplorasi Data":
    st.title("Eksplorasi data", icon=":material/monitoring:")
    df = get_data()
    st.metric("Baris data bersih", f"{len(df):,}")

    with st.container(border=True):
        st.subheader("Pratinjau data", icon=":material/table_view:")
        st.dataframe(
            df.drop(columns=["title"]).head(50),
            hide_index=True,
            alt="Pratinjau hingga 50 baris data RAM yang sudah dibersihkan",
        )

    c1, c2 = st.columns(2)
    with c1:
        with st.container(border=True):
            st.subheader("Median harga per kapasitas")
            st.caption("Harga dalam USD")
            st.bar_chart(
                df.groupby("capacity_gb")["price"].median(),
                alt="Median harga listing RAM dalam USD untuk setiap kapasitas",
            )
    with c2:
        with st.container(border=True):
            st.subheader("Median harga per generasi dan kondisi")
            st.caption("Harga dalam USD")
            st.bar_chart(
                df.pivot_table(
                    index="condition_group",
                    columns="ram_generation",
                    values="price",
                    aggfunc="median",
                ),
                alt="Median harga RAM berdasarkan kondisi dan generasi",
            )

    with st.container(border=True):
        st.subheader("Median harga per merek")
        st.caption("Harga dalam USD")
        st.bar_chart(
            df.groupby("brand_group")["price"].median().sort_values(),
            alt="Median harga listing RAM dalam USD untuk setiap merek",
        )

elif choice == "Performa Model":
    st.title("Performa model", icon=":material/query_stats:")
    st.write(
        "Evaluasi pada 20% data uji. MAE/RMSE dalam USD. "
        "**Median APE** adalah median persentase kesalahan."
    )
    res = pd.DataFrame(meta["metrics_test"]).T
    with st.container(border=True):
        st.subheader("Metrik evaluasi")
        st.dataframe(
            res.style.format("{:.3f}"),
            alt="Perbandingan metrik evaluasi model pada data uji",
        )
    st.caption(
        "R² (USD) rendah pada model pohon karena beberapa kit server >USD 1.000 "
        "mendominasi error; pada listing umum, median kesalahan ±9%. "
        "Lihat penjelasan di bagian Tentang."
    )
    with st.container(border=True):
        st.subheader("Fitur paling berpengaruh")
        st.caption("Berdasarkan Random Forest")
        imp = pd.Series(meta["importance"]).sort_values()
        st.bar_chart(
            imp,
            alt="Urutan tingkat pengaruh fitur pada prediksi Random Forest",
        )

else:
    st.title("Tentang aplikasi", icon=":material/info:")
    with st.container(border=True):
        st.write(
            "Aplikasi ini mengikuti alur buku *Implementasi Algoritma Machine "
            "Learning Berbasis Web dengan Framework Streamlit* (Abu Tholib, 2023): "
            "data → pembersihan → split → model → evaluasi → pickle → Streamlit."
        )
        st.markdown("""
**Dataset:** E-Commerce RAM Pricing Intelligence 2026 (Kaggle, kanchana1990), 2.899 listing awal → 2.700 setelah pembersihan
(lot/bulk, barang rusak, dan DDR3 dibuang).

**Fitur:** generasi, merek, kondisi, kapasitas, kecepatan, konfigurasi, tipe perangkat (diekstrak dari judul), ECC.
Kolom `sold`, `available`, `wasPrice` **tidak dipakai** karena bukan spesifikasi RAM.

**Keterbatasan:**
- Harga dalam USD dari pasar AS pada Maret–April 2026; harga RAM sedang bergejolak.
- Kecepatan kosong pada ±21% data diisi median per generasi.
- Model pohon tidak bisa mengekstrapolasi di luar kapasitas yang pernah dilihat.
""")
