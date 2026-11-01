# Prediksi Harga RAM (Random Forest + Streamlit)

Urutan menjalankan (terminal di folder ini):

    python -m venv env && env\Scripts\activate      # Windows  (Linux/Mac: source env/bin/activate)
    pip install -r requirements.txt
    python train_model.py                           # melatih model -> ram_model.pkl, ram_clean.csv, meta.json
    streamlit run webRAM.py                         # membuka aplikasi web

Atau buka `ram_price_model.ipynb` untuk versi langkah-demi-langkah ala buku (sel dijalankan berurutan).

File:
- ram_pricing_intelligence_2026.csv : dataset asli (Kaggle, kanchana1990)
- train_model.py / ram_price_model.ipynb : pembersihan, training, evaluasi, simpan pickle
- ram_utils.py : logika prediksi (estimasi + rentang P10-P90)
- webRAM.py : aplikasi Streamlit
- ram_model.pkl : model Random Forest tersimpan (dilatih dengan scikit-learn 1.8.0; pakai versi sama saat memuat)
