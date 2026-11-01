<footer class="relative bg-brand-dark text-white border-t border-brand-teal/20 mt-20 transition-all overflow-hidden tech-grid-dark">
    <!-- Ambient glow in footer background -->
    <div class="absolute -bottom-24 left-1/2 -translate-x-1/2 w-96 h-96 bg-brand-teal/15 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <!-- Col 1: Brand Info & RAM-Bot Mascot Badge -->
            <div class="space-y-4">
                <div class="flex items-center gap-3.5">
                    <div class="relative w-11 h-11 rounded-xl bg-gradient-to-br from-brand-teal to-brand-dark flex items-center justify-center text-white border border-brand-teal/30 shadow-soft">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                        </svg>
                        <span class="absolute -top-1 -right-1 w-2.5 h-2.5 rounded-full bg-brand-cyan shadow-glow-cyan"></span>
                    </div>
                    <div>
                        <span class="block text-base font-extrabold text-white tracking-tight">RAM Price</span>
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-brand-lightTeal">Intelligence AI</span>
                    </div>
                </div>

                <p class="text-sm text-slate-300 leading-relaxed">
                    Platform Machine Learning berbasis AI Robotics untuk analisis pasar memori RAM dan estimasi harga perangkat keras empiris menggunakan Random Forest Regressor.
                </p>

                <div class="pt-2 flex flex-col gap-2">
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold bg-brand-teal/20 text-brand-cyan border border-brand-teal/40 w-fit">
                        <span class="w-2 h-2 rounded-full bg-brand-cyan animate-pulse"></span>
                        AI Robotics Identity • Akses Publik 100%
                    </span>
                </div>
            </div>

            <!-- Col 2: Navigation -->
            <div>
                <h4 class="text-xs font-bold uppercase tracking-widest text-brand-lightTeal mb-4">Navigasi Halaman</h4>
                <ul class="space-y-2.5 text-sm text-slate-300">
                    <li><a href="{{ route('home') }}" class="hover:text-brand-cyan transition-colors">Home</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-brand-cyan transition-colors">Tentang Proyek</a></li>
                    <li><a href="{{ route('prediction') }}" class="hover:text-brand-cyan transition-colors">Prediksi Harga RAM</a></li>
                    <li><a href="{{ route('analysis') }}" class="hover:text-brand-cyan transition-colors">Analisis Pasar</a></li>
                    <li><a href="{{ route('dataset') }}" class="hover:text-brand-cyan transition-colors">Dataset & Cleaning</a></li>
                    <li><a href="{{ route('model') }}" class="hover:text-brand-cyan transition-colors">Performa Model ML</a></li>
                    <li><a href="{{ route('documentation') }}" class="hover:text-brand-cyan transition-colors">Dokumentasi Sistem</a></li>
                </ul>
            </div>

            <!-- Col 3: Technology Stack -->
            <div>
                <h4 class="text-xs font-bold uppercase tracking-widest text-brand-lightTeal mb-4">Arsitektur Teknologi</h4>
                <ul class="space-y-2.5 text-sm text-slate-300 font-mono text-xs">
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand-cyan"></span>
                        <span>Frontend: <strong class="text-white">Laravel Blade + Tailwind</strong></span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand-cyan"></span>
                        <span>Backend: <strong class="text-white">Laravel 10 (PHP 8.1)</strong></span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand-cyan"></span>
                        <span>ML Engine: <strong class="text-white">FastAPI (Python 3.12)</strong></span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand-cyan"></span>
                        <span>Model: <strong class="text-white">Random Forest (300 Trees)</strong></span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand-cyan"></span>
                        <span>Charts: <strong class="text-white">Chart.js Visualizations</strong></span>
                    </li>
                </ul>
            </div>

            <!-- Col 4: Dataset & Disclaimer -->
            <div>
                <h4 class="text-xs font-bold uppercase tracking-widest text-brand-lightTeal mb-4">Integritas Data</h4>
                <p class="text-xs text-slate-300 leading-relaxed mb-3">
                    Dataset riset bersumber dari Kaggle: <em>E-Commerce RAM Pricing Intelligence 2026</em> (kanchana1990) dengan 2.700 catatan pasar riil yang telah dibersihkan.
                </p>
                <div class="p-3 rounded-xl bg-white/5 border border-white/10 text-xs text-slate-300 backdrop-blur-sm">
                    <strong class="text-brand-cyan block mb-1">Transparansi Model:</strong>
                    Estimasi mencerminkan harga pasar listing AS (USD). Nilai konversi IDR didasarkan pada kurs referensi transparan ($1 = Rp 17.900).
                </div>
            </div>
        </div>

        <!-- Bottom Divider & Copyright -->
        <div class="border-t border-white/10 mt-12 pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-300 gap-4">
            <p>© {{ date('Y') }} RAM Price Intelligence. Futuristic AI Technology Showcase.</p>
            <p class="text-slate-400">
                Dikembangkan untuk Presentasi Akademik & Portofolio Profesional Machine Learning.
            </p>
        </div>
    </div>
</footer>

