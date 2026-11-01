<header class="sticky top-0 z-50 bg-brand-surface/90 backdrop-blur-md border-b border-brand-border shadow-sm transition-all duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Brand Logo & Title -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-11 h-11 rounded-xl bg-brand-dark flex items-center justify-center text-white shadow-sm group-hover:bg-brand-teal transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                    </svg>
                </div>
                <div>
                    <span class="block text-lg font-bold text-brand-dark tracking-tight leading-none group-hover:text-brand-teal transition-colors">
                        RAM Price
                    </span>
                    <span class="block text-xs font-semibold uppercase tracking-wider text-brand-teal mt-0.5">
                        Intelligence
                    </span>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <nav class="hidden lg:flex items-center gap-1 xl:gap-2">
                <a href="{{ route('home') }}"
                   class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ ($activeNav ?? '') === 'home' ? 'text-brand-teal bg-brand-teal/10 font-semibold' : 'text-brand-text/80 hover:text-brand-teal hover:bg-slate-100' }}">
                    Home
                </a>
                <a href="{{ route('about') }}"
                   class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ ($activeNav ?? '') === 'about' ? 'text-brand-teal bg-brand-teal/10 font-semibold' : 'text-brand-text/80 hover:text-brand-teal hover:bg-slate-100' }}">
                    Tentang
                </a>
                <a href="{{ route('prediction') }}"
                   class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ ($activeNav ?? '') === 'prediction' ? 'text-brand-teal bg-brand-teal/10 font-semibold' : 'text-brand-text/80 hover:text-brand-teal hover:bg-slate-100' }}">
                    Prediksi
                </a>
                <a href="{{ route('analysis') }}"
                   class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ ($activeNav ?? '') === 'analysis' ? 'text-brand-teal bg-brand-teal/10 font-semibold' : 'text-brand-text/80 hover:text-brand-teal hover:bg-slate-100' }}">
                    Analisis Pasar
                </a>
                <a href="{{ route('dataset') }}"
                   class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ ($activeNav ?? '') === 'dataset' ? 'text-brand-teal bg-brand-teal/10 font-semibold' : 'text-brand-text/80 hover:text-brand-teal hover:bg-slate-100' }}">
                    Dataset
                </a>
                <a href="{{ route('model') }}"
                   class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ ($activeNav ?? '') === 'model' ? 'text-brand-teal bg-brand-teal/10 font-semibold' : 'text-brand-text/80 hover:text-brand-teal hover:bg-slate-100' }}">
                    Performa Model
                </a>
                <a href="{{ route('documentation') }}"
                   class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ ($activeNav ?? '') === 'documentation' ? 'text-brand-teal bg-brand-teal/10 font-semibold' : 'text-brand-text/80 hover:text-brand-teal hover:bg-slate-100' }}">
                    Dokumentasi
                </a>
            </nav>

            <!-- Prominent Try Prediction CTA -->
            <div class="hidden sm:flex items-center gap-3">
                <a href="{{ route('prediction') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-brand-teal hover:bg-brand-dark transition-all duration-200 shadow-sm hover:shadow hover:-translate-y-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    <span>Coba Prediksi</span>
                </a>
            </div>

            <!-- Mobile Hamburger Button -->
            <div class="flex lg:hidden">
                <button type="button" id="mobile-menu-btn"
                        class="p-2 rounded-lg text-brand-dark hover:bg-slate-100 focus:outline-none"
                        aria-label="Toggle navigation">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Dropdown Menu -->
    <div id="mobile-menu" class="hidden lg:hidden border-t border-brand-border bg-brand-surface px-4 pt-3 pb-6 space-y-1">
        <a href="{{ route('home') }}"
           class="block px-3 py-2.5 rounded-lg text-base font-medium {{ ($activeNav ?? '') === 'home' ? 'text-brand-teal bg-brand-teal/10 font-bold' : 'text-brand-text hover:bg-slate-100' }}">
            Home
        </a>
        <a href="{{ route('about') }}"
           class="block px-3 py-2.5 rounded-lg text-base font-medium {{ ($activeNav ?? '') === 'about' ? 'text-brand-teal bg-brand-teal/10 font-bold' : 'text-brand-text hover:bg-slate-100' }}">
            Tentang Proyek
        </a>
        <a href="{{ route('prediction') }}"
           class="block px-3 py-2.5 rounded-lg text-base font-medium {{ ($activeNav ?? '') === 'prediction' ? 'text-brand-teal bg-brand-teal/10 font-bold' : 'text-brand-text hover:bg-slate-100' }}">
            Prediksi Harga RAM
        </a>
        <a href="{{ route('analysis') }}"
           class="block px-3 py-2.5 rounded-lg text-base font-medium {{ ($activeNav ?? '') === 'analysis' ? 'text-brand-teal bg-brand-teal/10 font-bold' : 'text-brand-text hover:bg-slate-100' }}">
            Analisis Pasar
        </a>
        <a href="{{ route('dataset') }}"
           class="block px-3 py-2.5 rounded-lg text-base font-medium {{ ($activeNav ?? '') === 'dataset' ? 'text-brand-teal bg-brand-teal/10 font-bold' : 'text-brand-text hover:bg-slate-100' }}">
            Dataset & Cleaning
        </a>
        <a href="{{ route('model') }}"
           class="block px-3 py-2.5 rounded-lg text-base font-medium {{ ($activeNav ?? '') === 'model' ? 'text-brand-teal bg-brand-teal/10 font-bold' : 'text-brand-text hover:bg-slate-100' }}">
            Performa Model ML
        </a>
        <a href="{{ route('documentation') }}"
           class="block px-3 py-2.5 rounded-lg text-base font-medium {{ ($activeNav ?? '') === 'documentation' ? 'text-brand-teal bg-brand-teal/10 font-bold' : 'text-brand-text hover:bg-slate-100' }}">
            Dokumentasi Sistem
        </a>
        <div class="pt-4">
            <a href="{{ route('prediction') }}"
               class="block w-full text-center px-4 py-3 rounded-xl text-sm font-semibold text-white bg-brand-teal hover:bg-brand-dark transition-colors">
                Mulai Prediksi Sekarang
            </a>
        </div>
    </div>
</header>

