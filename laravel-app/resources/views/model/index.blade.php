@extends('layouts.app')

@section('content')
<!-- Top Gradient Banner -->
<section class="about-hero-gradient border-b border-gray-200/70 py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="max-w-3xl space-y-2.5">
                <span class="block text-xs sm:text-sm font-semibold text-ink-700">
                    Evaluasi &amp; Validasi Model
                </span>
                <h1 class="font-heading text-3xl sm:text-4xl font-medium text-ink-900 tracking-tight leading-tight">
                    Performa &amp; Evaluasi Model Machine Learning
                </h1>
                <p class="text-sm sm:text-base text-ink-700 leading-relaxed">
                    Hasil pengujian komparatif pada 540 sampel uji independen (20% stratified split) beserta analisis tingkat kesalahan prediksi dan bobot fitur.
                </p>
            </div>
            <div class="shrink-0">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold bg-white/90 border border-gray-200/90 text-ink-900 shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    Test Set: 540 Observasi
                </span>
            </div>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">

    <!-- 1. Ringkasan Metrik Evaluasi Utama -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="stagger-item p-6 rounded-2xl pill-active-gradient border shadow-card">
            <span class="text-xs font-semibold text-ink-700">Median APE (Kesalahan Umum)</span>
            <span class="block font-heading text-3xl font-medium text-ink-900 mt-1.5">9.096%</span>
            <span class="block text-xs text-ink-700 mt-1">Separuh prediksi meleset &lt; 9.1%</span>
        </div>

        <div class="stagger-item bg-white p-6 rounded-2xl border border-gray-200/90 shadow-card">
            <span class="text-xs font-medium text-ink-500">Mean Absolute Error (MAE)</span>
            <span class="block font-heading text-3xl font-medium text-ink-900 mt-1.5">$53.286</span>
            <span class="block text-xs text-ink-500 mt-1">Rata-rata selisih absolut USD</span>
        </div>

        <div class="stagger-item bg-white p-6 rounded-2xl border border-gray-200/90 shadow-card">
            <span class="text-xs font-medium text-ink-500">Koefisien Determinasi (R² Log)</span>
            <span class="block font-heading text-3xl font-medium text-ink-900 mt-1.5">0.897</span>
            <span class="block text-xs text-ink-500 mt-1">89.7% variansi harga terjelaskan</span>
        </div>

        <div class="stagger-item bg-white p-6 rounded-2xl border border-gray-200/90 shadow-card">
            <span class="text-xs font-medium text-ink-500">Arsitektur Ensemble</span>
            <span class="block font-heading text-3xl font-medium text-ink-900 mt-1.5">300 Trees</span>
            <span class="block text-xs text-ink-500 mt-1">Random Forest (min_samples_leaf = 2)</span>
        </div>
    </section>

    <!-- 2. Tabel Komparasi 5 Model -->
    <section class="bg-white rounded-3xl border border-gray-200/90 shadow-soft overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-gray-200/80">
            <h2 class="font-heading text-lg sm:text-xl font-bold text-ink-900">
                Komparasi 5 Model Regresi pada Data Uji (540 Sampel)
            </h2>
            <p class="text-xs sm:text-sm text-ink-500 mt-1">
                Semua model dilatih dengan skema transformasi target <code class="font-mono text-ink-900 bg-gray-100 px-1.5 py-0.5 rounded">log1p(price)</code> pada partisi latih yang sama (2.160 baris).
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-surface-subtle text-ink-500 font-semibold border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3.5">Algoritma Model</th>
                        <th class="px-6 py-3.5 text-right">MAE ($)</th>
                        <th class="px-6 py-3.5 text-right">RMSE ($)</th>
                        <th class="px-6 py-3.5 text-right">Median APE (%)</th>
                        <th class="px-6 py-3.5 text-right">R² (Skala Log)</th>
                        <th class="px-6 py-3.5 text-right">R² (Skala USD)</th>
                        <th class="px-6 py-3.5 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200/80 font-mono text-ink-700">
                    <tr class="hover:bg-gray-50/80">
                        <td class="px-6 py-3.5 font-sans font-medium text-ink-600">Baseline (Dummy Median)</td>
                        <td class="px-6 py-3.5 text-right">$131.694</td>
                        <td class="px-6 py-3.5 text-right">$335.420</td>
                        <td class="px-6 py-3.5 text-right">51.515%</td>
                        <td class="px-6 py-3.5 text-right">-0.008</td>
                        <td class="px-6 py-3.5 text-right">-0.059</td>
                        <td class="px-6 py-3.5 text-center font-sans text-ink-400">Pembanding</td>
                    </tr>
                    <tr class="hover:bg-gray-50/80">
                        <td class="px-6 py-3.5 font-sans font-medium text-ink-900">Ridge Regression</td>
                        <td class="px-6 py-3.5 text-right">$64.081</td>
                        <td class="px-6 py-3.5 text-right">$197.810</td>
                        <td class="px-6 py-3.5 text-right">15.921%</td>
                        <td class="px-6 py-3.5 text-right">0.858</td>
                        <td class="px-6 py-3.5 text-right">0.631</td>
                        <td class="px-6 py-3.5 text-center font-sans text-ink-400">Linier</td>
                    </tr>
                    <tr class="hover:bg-gray-50/80">
                        <td class="px-6 py-3.5 font-sans font-medium text-ink-900">Decision Tree Regressor</td>
                        <td class="px-6 py-3.5 text-right">$57.142</td>
                        <td class="px-6 py-3.5 text-right">$192.115</td>
                        <td class="px-6 py-3.5 text-right">9.418%</td>
                        <td class="px-6 py-3.5 text-right">0.884</td>
                        <td class="px-6 py-3.5 text-right">0.652</td>
                        <td class="px-6 py-3.5 text-center font-sans text-ink-400">Single Tree</td>
                    </tr>
                    <tr class="pill-active-gradient font-semibold text-ink-900">
                        <td class="px-6 py-4 font-sans font-bold text-ink-900">Random Forest Regressor</td>
                        <td class="px-6 py-4 text-right font-bold">$53.286</td>
                        <td class="px-6 py-4 text-right font-bold">$188.015</td>
                        <td class="px-6 py-4 text-right font-bold">9.096%</td>
                        <td class="px-6 py-4 text-right font-bold">0.897</td>
                        <td class="px-6 py-4 text-right font-bold">0.667</td>
                        <td class="px-6 py-4 text-center font-sans">
                            <span class="px-2.5 py-1 rounded-lg bg-ink-900 text-white text-[11px] font-semibold">
                                Model Terpilih
                            </span>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50/80">
                        <td class="px-6 py-3.5 font-sans font-medium text-ink-900">Gradient Boosting Regressor</td>
                        <td class="px-6 py-3.5 text-right">$55.410</td>
                        <td class="px-6 py-3.5 text-right">$189.640</td>
                        <td class="px-6 py-3.5 text-right">9.872%</td>
                        <td class="px-6 py-3.5 text-right">0.893</td>
                        <td class="px-6 py-3.5 text-right">0.661</td>
                        <td class="px-6 py-3.5 text-center font-sans text-ink-400">Boosting</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- 3. Interpretasi Metrik -->
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/90 shadow-soft space-y-2.5">
            <span class="inline-block px-2.5 py-0.5 rounded-md bg-ink-900 text-white text-[11px] font-semibold">
                Metrik Evaluasi
            </span>
            <h3 class="font-heading text-base sm:text-lg font-bold text-ink-900">
                Rasionalitas R² (USD) vs R² (Log)
            </h3>
            <p class="text-xs sm:text-sm text-ink-500 leading-relaxed">
                Pada data pasar perangkat keras dengan rentang harga $10 hingga $6.000, beberapa observasi kit server bernilai ribuan dolar memiliki pengaruh kuadratik besar terhadap metrik RMSE dan R² skala asli (0.667). Oleh karena itu, <strong class="text-ink-900">Median APE (9.096%)</strong> dan <strong class="text-ink-900">R² skala log (0.897)</strong> memberikan gambaran akurasi yang jauh lebih representatif untuk spesifikasi ritel sehari-hari.
            </p>
        </div>

        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/90 shadow-soft space-y-2.5">
            <span class="inline-block px-2.5 py-0.5 rounded-md bg-ink-900 text-white text-[11px] font-semibold">
                Kuantil P10–P90
            </span>
            <h3 class="font-heading text-base sm:text-lg font-bold text-ink-900">
                Estimasi Ketidakpastian dari 300 Pohon
            </h3>
            <p class="text-xs sm:text-sm text-ink-500 leading-relaxed">
                Selain menghasilkan prediksi titik paling akurat, arsitektur Random Forest memungkinkan ekstraksi distribusi estimasi dari seluruh 300 pohon keputusan untuk membentuk interval perkiraan wajar (<strong class="text-ink-900">kuantil ke-10 hingga ke-90</strong>) secara empiris tanpa asumsi distribusi normal.
            </p>
        </div>
    </section>

    <!-- 4. Grafik Diagnostik Model -->
    <section class="reveal space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/90 shadow-soft">
                <div class="mb-5">
                    <h3 class="font-heading text-base font-bold text-ink-900">Harga Aktual vs Harga Prediksi (Test Set)</h3>
                    <p class="text-xs text-ink-500 mt-0.5">Titik mendekati garis diagonal menunjukkan kesesuaian prediksi dengan harga aktual</p>
                </div>
                <div class="relative h-72 w-full">
                    <canvas id="chartActualVsPred" aria-label="Scatter plot harga aktual vs prediksi" role="img"></canvas>
                </div>
            </div>

            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/90 shadow-soft">
                <div class="mb-5">
                    <h3 class="font-heading text-base font-bold text-ink-900">Distribusi Tingkat Kesalahan Relatif (APE)</h3>
                    <p class="text-xs text-ink-500 mt-0.5">Persentase sampel uji berdasarkan selisih persentase prediksi</p>
                </div>
                <div class="relative h-72 w-full">
                    <canvas id="chartErrorDist" aria-label="Grafik distribusi kesalahan relatif APE" role="img"></canvas>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/90 shadow-soft">
            <div class="mb-5">
                <h3 class="font-heading text-base sm:text-lg font-bold text-ink-900">Peringkat Kepentingan Fitur (Gini Feature Importance)</h3>
                <p class="text-xs text-ink-500 mt-0.5">Kontribusi relatif setiap atribut spesifikasi terhadap penurunan variansi harga di dalam Random Forest</p>
            </div>
            <div class="relative h-72 w-full">
                <canvas id="chartImportance" aria-label="Grafik peringkat kepentingan fitur Random Forest" role="img"></canvas>
            </div>
        </div>
    </section>

</div>

<script id="model-eval-json" type="application/json">
    {!! json_encode([
            'importances' => $importances ?? [],
            'scatterPoints' => $scatterPoints ?? [],
            'errorTiers' => $errorTiers ?? [],
        ]) !!}
</script>
@endsection