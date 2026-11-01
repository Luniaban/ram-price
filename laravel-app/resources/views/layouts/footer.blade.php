<footer class="bg-brand-dark text-white border-t border-brand-dark/20 mt-20 transition-all">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <!-- Col 1: Brand Info -->
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-brand-teal flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                        </svg>
                    </div>
                    <div>
                        <span class="block text-base font-bold text-white tracking-tight">RAM Price</span>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-brand-lightTeal">Intelligence</span>
                    </div>
                </div>
                <p class="text-sm text-slate-300 leading-relaxed">
                    Sistem Machine Learning interaktif untuk analisis tren harga pasar RAM dan estimasi berbasis spesifikasi perangkat keras (Random Forest Regressor).
                </p>
                <div class="pt-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Akses Publik Terbuka • Tanpa Login
                    </span>
                </div>
            </div>

            <!-- Col 2: Navigation -->
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-wider text-brand-lightTeal mb-4">Navigasi Halaman</h4>
                <ul class="space-y-2.5 text-sm text-slate-300">
                    <li><a href="{{ route('home') }}" class="hover:text-white hover:underline transition-colors">Home</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-white hover:underline transition-colors">Tentang Proyek</a></li>
                    <li><a href="{{ route('prediction') }}" class="hover:text-white hover:underline transition-colors">Prediksi Harga</a></li>
                    <li><a href="{{ route('analysis') }}" class="hover:text-white hover:underline transition-colors">Analisis Pasar</a></li>
                    <li><a href="{{ route('dataset') }}" class="hover:text-white hover:underline transition-colors">Dataset</a></li>
                    <li><a href="{{ route('model') }}" class="hover:text-white hover:underline transition-colors">Performa Model</a></li>
                    <li><a href="{{ route('documentation') }}" class="hover:text-white hover:underline transition-colors">Dokumentasi</a></li>
                </ul>
            </div>

            <!-- Col 3: Technology Stack -->
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-wider text-brand-lightTeal mb-4">Teknologi</h4>
                <ul class="space-y-2.5 text-sm text-slate-300">
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand-lightTeal"></span>
                        <span>Backend: <strong>Laravel 10 (PHP 8.1)</strong></span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand-lightTeal"></span>
                        <span>ML Engine: <strong>Python 3.12 + FastAPI</strong></span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand-lightTeal"></span>
                        <span>Model: <strong>RandomForest (300 Trees)</strong></span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand-lightTeal"></span>
                        <span>Frontend: <strong>Blade + Tailwind CSS</strong></span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand-lightTeal"></span>
                        <span>Analytics: <strong>Chart.js Visualizations</strong></span>
                    </li>
                </ul>
            </div>

            <!-- Col 4: Dataset & Disclaimer -->
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-wider text-brand-lightTeal mb-4">Informasi Sumber Data</h4>
                <p class="text-xs text-slate-300 leading-relaxed mb-3">
                    Dataset penelitian bersumber dari Kaggle: <em>E-Commerce RAM Pricing Intelligence 2026</em> (kanchana1990), mencakup 2.700 data listing RAM DDR4 & DDR5.
                </p>
                <div class="p-3 rounded-lg bg-white/5 border border-white/10 text-xs text-slate-300">
                    <strong class="text-white block mb-1">Catatan Prediksi:</strong>
                    Estimasi model mencerminkan harga pasar listing AS (USD). Nilai konversi IDR merupakan rujukan estimasi kurs.
                </div>
            </div>
        </div>

        <!-- Bottom Divider & Copyright -->
        <div class="border-t border-white/10 mt-12 pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-300 gap-4">
            <p>© {{ date('Y') }} RAM Price Intelligence. Portofolio Machine Learning Interaktif.</p>
            <p class="text-slate-300">
                Dikembangkan untuk Evaluasi Akademik & Portofolio Teknologi.
            </p>
        </div>
    </div>
</footer>

