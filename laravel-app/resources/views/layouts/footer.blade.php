<footer class="bg-rf-bg text-rf-textSec border-t border-rf-elevated mt-20 transition-all relative">
    <!-- Top Cyber Accent Line -->
    <div class="h-[1px] w-full bg-gradient-to-r from-transparent via-rf-cyan/40 to-transparent"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <!-- Col 1: Brand Info -->
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-rf-surface border border-rf-cyan/40 flex items-center justify-center text-rf-cyan shadow-neon-cyan">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                        </svg>
                    </div>
                    <div>
                        <span class="block font-heading text-base font-black text-white tracking-wider">
                            RAM<span class="text-rf-cyan">PRINCE</span>
                        </span>
                        <span class="block text-[11px] font-mono text-rf-cyan">
                            RAM Price Intelligence
                        </span>
                    </div>
                </div>

                <p class="text-xs text-rf-textSec leading-relaxed">
                    Platform Machine Learning untuk analisis pasar RAM komputer dan estimasi harga perangkat keras berbasis Random Forest Regressor 300 estimators dengan antarmuka Retro-Futurism modern.
                </p>

                <div class="pt-1">
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md text-xs font-mono bg-rf-surface text-rf-cyan border border-rf-cyan/30 shadow-neon-cyan">
                        <span class="w-1.5 h-1.5 rounded-full bg-rf-cyan animate-pulse"></span>
                        Akses Publik Terbuka (Tanpa Login)
                    </span>
                </div>
            </div>

            <!-- Col 2: Navigation -->
            <div>
                <h4 class="font-heading text-xs font-bold uppercase tracking-widest text-white mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 rounded bg-rf-cyan"></span>
                    Navigasi Halaman
                </h4>
                <ul class="space-y-2 text-xs font-mono text-rf-textSec">
                    <li><a href="{{ route('home') }}" class="hover:text-rf-cyan hover:translate-x-1 inline-block transition-all">// Home</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-rf-cyan hover:translate-x-1 inline-block transition-all">// Tentang Proyek</a></li>
                    <li><a href="{{ route('prediction') }}" class="hover:text-rf-cyan hover:translate-x-1 inline-block transition-all">// Kalkulator Prediksi</a></li>
                    <li><a href="{{ route('analysis') }}" class="hover:text-rf-cyan hover:translate-x-1 inline-block transition-all">// Analisis Pasar</a></li>
                    <li><a href="{{ route('dataset') }}" class="hover:text-rf-cyan hover:translate-x-1 inline-block transition-all">// Dataset & Pembersihan</a></li>
                    <li><a href="{{ route('model') }}" class="hover:text-rf-cyan hover:translate-x-1 inline-block transition-all">// Performa Model ML</a></li>
                    <li><a href="{{ route('documentation') }}" class="hover:text-rf-cyan hover:translate-x-1 inline-block transition-all">// Dokumentasi Teknis</a></li>
                </ul>
            </div>

            <!-- Col 3: Technology Stack -->
            <div>
                <h4 class="font-heading text-xs font-bold uppercase tracking-widest text-white mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 rounded bg-rf-blue"></span>
                    Arsitektur Sistem
                </h4>
                <ul class="space-y-2.5 text-xs text-rf-textSec font-mono">
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-rf-cyan"></span>
                        <span>Frontend: <strong class="text-white">Laravel 10 + Tailwind CSS</strong></span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-rf-blue"></span>
                        <span>Web Server: <strong class="text-white">PHP 8.1 / 8.4 (Port 8001)</strong></span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-rf-purple"></span>
                        <span>ML Microservice: <strong class="text-white">FastAPI Python (Port 8000)</strong></span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-rf-cyan"></span>
                        <span>Algoritma: <strong class="text-white">Random Forest (300 Trees)</strong></span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-rf-magenta"></span>
                        <span>Visualisasi: <strong class="text-white">Chart.js (Cyber Theme)</strong></span>
                    </li>
                </ul>
            </div>

            <!-- Col 4: Dataset & Disclaimer -->
            <div>
                <h4 class="font-heading text-xs font-bold uppercase tracking-widest text-white mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 rounded bg-rf-purple"></span>
                    Integritas Data
                </h4>
                <p class="text-xs text-rf-textSec leading-relaxed mb-3">
                    Dataset riset bersumber dari Kaggle (<em>E-Commerce RAM Pricing Intelligence 2026</em> oleh kanchana1990) dengan 2.700 data observasi pasar e-commerce yang telah dibersihkan.
                </p>
                <div class="p-3.5 rounded-lg bg-rf-surface border border-rf-elevated text-xs text-rf-textSec">
                    <strong class="text-rf-cyan font-mono block mb-1">Catatan Kurs Konversi:</strong>
                    Estimasi model berbasis dollar AS (USD). Konversi IDR menggunakan kurs acuan transparan ($1 = Rp 17.900) yang dapat disesuaikan pada kalkulator.
                </div>
            </div>
        </div>

        <!-- Bottom Divider & Copyright -->
        <div class="border-t border-rf-elevated mt-14 pt-8 flex flex-col sm:flex-row items-center justify-between text-xs font-mono text-rf-muted gap-4">
            <p>© {{ date('Y') }} RAM Prince V1.1 — Retro-Futuristic Hardware Valuation Intelligence.</p>
            <p class="text-rf-muted">
                Dikembangkan untuk Presentasi Akademik & Portofolio Profesional Machine Learning.
            </p>
        </div>
    </div>
</footer>
