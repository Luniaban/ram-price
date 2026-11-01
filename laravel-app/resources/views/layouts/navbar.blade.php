<header class="sticky top-0 z-50 bg-white/80 backdrop-blur-xl border-b border-brand-border/80 shadow-soft transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Brand Logo & Title with AI Indicator -->
            <a href="{{ route('home') }}" class="flex items-center gap-3.5 group">
                <div class="relative w-11 h-11 rounded-xl bg-gradient-to-br from-brand-dark to-brand-teal flex items-center justify-center text-white shadow-soft group-hover:shadow-glow transition-all duration-300 border border-brand-teal/30">
                    <svg class="w-6 h-6 transform group-hover:scale-105 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                    </svg>
                    <!-- Glowing Cyan Hardware Sensor Dot -->
                    <span class="absolute -top-1 -right-1 w-3 h-3 rounded-full bg-brand-cyan border-2 border-white shadow-glow-cyan animate-pulse"></span>
                </div>
                <div>
                    <div class="flex items-center gap-1.5">
                        <span class="block text-lg font-extrabold text-brand-dark tracking-tight leading-none group-hover:text-brand-teal transition-colors">
                            RAM Price
                        </span>
                        <span class="px-1.5 py-0.5 rounded text-[10px] font-mono font-bold bg-brand-teal/10 text-brand-teal border border-brand-teal/20">AI</span>
                    </div>
                    <span class="block text-[11px] font-semibold uppercase tracking-widest text-brand-teal mt-1">
                        Intelligence System
                    </span>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <nav class="hidden lg:flex items-center gap-1 xl:gap-1.5">
                <a href="{{ route('home') }}"
                   class="px-3 py-2 rounded-xl text-sm font-medium transition-all duration-200 {{ ($activeNav ?? '') === 'home' ? 'text-brand-teal bg-brand-teal/10 border border-brand-teal/20 font-bold shadow-sm' : 'text-brand-text/80 hover:text-brand-teal hover:bg-slate-100/70' }}">
                    Home
                </a>
                <a href="{{ route('about') }}"
                   class="px-3 py-2 rounded-xl text-sm font-medium transition-all duration-200 {{ ($activeNav ?? '') === 'about' ? 'text-brand-teal bg-brand-teal/10 border border-brand-teal/20 font-bold shadow-sm' : 'text-brand-text/80 hover:text-brand-teal hover:bg-slate-100/70' }}">
                    Tentang
                </a>
                <a href="{{ route('prediction') }}"
                   class="px-3 py-2 rounded-xl text-sm font-medium transition-all duration-200 {{ ($activeNav ?? '') === 'prediction' ? 'text-brand-teal bg-brand-teal/10 border border-brand-teal/20 font-bold shadow-sm' : 'text-brand-text/80 hover:text-brand-teal hover:bg-slate-100/70' }}">
                    Prediksi
                </a>
                <a href="{{ route('analysis') }}"
                   class="px-3 py-2 rounded-xl text-sm font-medium transition-all duration-200 {{ ($activeNav ?? '') === 'analysis' ? 'text-brand-teal bg-brand-teal/10 border border-brand-teal/20 font-bold shadow-sm' : 'text-brand-text/80 hover:text-brand-teal hover:bg-slate-100/70' }}">
                    Analisis Pasar
                </a>
                <a href="{{ route('dataset') }}"
                   class="px-3 py-2 rounded-xl text-sm font-medium transition-all duration-200 {{ ($activeNav ?? '') === 'dataset' ? 'text-brand-teal bg-brand-teal/10 border border-brand-teal/20 font-bold shadow-sm' : 'text-brand-text/80 hover:text-brand-teal hover:bg-slate-100/70' }}">
                    Dataset
                </a>
                <a href="{{ route('model') }}"
                   class="px-3 py-2 rounded-xl text-sm font-medium transition-all duration-200 {{ ($activeNav ?? '') === 'model' ? 'text-brand-teal bg-brand-teal/10 border border-brand-teal/20 font-bold shadow-sm' : 'text-brand-text/80 hover:text-brand-teal hover:bg-slate-100/70' }}">
                    Performa Model
                </a>
                <a href="{{ route('documentation') }}"
                   class="px-3 py-2 rounded-xl text-sm font-medium transition-all duration-200 {{ ($activeNav ?? '') === 'documentation' ? 'text-brand-teal bg-brand-teal/10 border border-brand-teal/20 font-bold shadow-sm' : 'text-brand-text/80 hover:text-brand-teal hover:bg-slate-100/70' }}">
                    Dokumentasi
                </a>
            </nav>

            <!-- Prominent Try Prediction CTA with Futuristic Lighting -->
            <div class="hidden sm:flex items-center gap-3">
                <a href="{{ route('prediction') }}"
                   class="relative inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-brand-dark to-brand-teal hover:from-brand-teal hover:to-brand-dark border border-brand-teal/40 shadow-soft hover:shadow-glow transition-all duration-300 hover:-translate-y-0.5">
                    <svg class="w-4 h-4 text-brand-cyan" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    <span>Coba Prediksi</span>
                </a>
            </div>

            <!-- Mobile Hamburger Button -->
            <div class="flex lg:hidden">
                <button type="button" id="mobile-menu-btn"
                        class="p-2.5 rounded-xl text-brand-dark bg-slate-100 hover:bg-slate-200 focus:outline-none transition-colors"
                        aria-label="Toggle navigation">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Dropdown Menu -->
    <div id="mobile-menu" class="hidden lg:hidden border-t border-brand-border bg-white/95 backdrop-blur-xl px-4 pt-4 pb-6 space-y-1.5 shadow-card">
        <a href="{{ route('home') }}"
           class="block px-3.5 py-2.5 rounded-xl text-base font-medium {{ ($activeNav ?? '') === 'home' ? 'text-brand-teal bg-brand-teal/10 font-bold' : 'text-brand-text hover:bg-slate-100' }}">
            Home
        </a>
        <a href="{{ route('about') }}"
           class="block px-3.5 py-2.5 rounded-xl text-base font-medium {{ ($activeNav ?? '') === 'about' ? 'text-brand-teal bg-brand-teal/10 font-bold' : 'text-brand-text hover:bg-slate-100' }}">
            Tentang Proyek
        </a>
        <a href="{{ route('prediction') }}"
           class="block px-3.5 py-2.5 rounded-xl text-base font-medium {{ ($activeNav ?? '') === 'prediction' ? 'text-brand-teal bg-brand-teal/10 font-bold' : 'text-brand-text hover:bg-slate-100' }}">
            Prediksi Harga RAM
        </a>
        <a href="{{ route('analysis') }}"
           class="block px-3.5 py-2.5 rounded-xl text-base font-medium {{ ($activeNav ?? '') === 'analysis' ? 'text-brand-teal bg-brand-teal/10 font-bold' : 'text-brand-text hover:bg-slate-100' }}">
            Analisis Pasar
        </a>
        <a href="{{ route('dataset') }}"
           class="block px-3.5 py-2.5 rounded-xl text-base font-medium {{ ($activeNav ?? '') === 'dataset' ? 'text-brand-teal bg-brand-teal/10 font-bold' : 'text-brand-text hover:bg-slate-100' }}">
            Dataset & Cleaning
        </a>
        <a href="{{ route('model') }}"
           class="block px-3.5 py-2.5 rounded-xl text-base font-medium {{ ($activeNav ?? '') === 'model' ? 'text-brand-teal bg-brand-teal/10 font-bold' : 'text-brand-text hover:bg-slate-100' }}">
            Performa Model ML
        </a>
        <a href="{{ route('documentation') }}"
           class="block px-3.5 py-2.5 rounded-xl text-base font-medium {{ ($activeNav ?? '') === 'documentation' ? 'text-brand-teal bg-brand-teal/10 font-bold' : 'text-brand-text hover:bg-slate-100' }}">
            Dokumentasi Sistem
        </a>
        <div class="pt-3">
            <a href="{{ route('prediction') }}"
               class="block w-full text-center px-4 py-3 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-brand-dark to-brand-teal shadow-soft">
                Mulai Prediksi Sekarang
            </a>
        </div>
    </div>
</header>

