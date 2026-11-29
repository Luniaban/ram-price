<header class="sticky top-0 z-50 bg-rf-bgSec/90 backdrop-blur-md border-b border-rf-elevated shadow-cyber-card transition-all duration-200">
    <!-- Top Cyber Accent Line -->
    <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-rf-cyan/60 to-transparent"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Brand Logo & Title -->
            <a href="{{ route('home') }}" class="flex items-center gap-3.5 group focus:outline-none focus-visible:ring-2 focus-visible:ring-rf-cyan rounded-lg p-1.5 transition-all">
                <div class="relative w-11 h-11 rounded-lg bg-rf-surface flex items-center justify-center text-rf-cyan border border-rf-cyan/30 shadow-neon-cyan group-hover:border-rf-cyan transition-all">
                    <svg class="w-6 h-6 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                    </svg>
                    <!-- Corner Cyber Dot -->
                    <span class="absolute -top-1 -right-1 w-2 h-2 rounded-full bg-rf-cyan animate-pulse"></span>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-heading text-lg font-black tracking-wider text-white group-hover:text-rf-cyan transition-colors">
                            RAM<span class="text-rf-cyan">PRINCE</span>
                        </span>
                        <span class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-rf-elevated text-rf-cyan border border-rf-cyan/30">
                            v1.1
                        </span>
                    </div>
                    <span class="block text-[11px] font-mono text-rf-textSec tracking-wide mt-0.5">
                        RAM Price Intelligence
                    </span>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <nav class="hidden lg:flex items-center gap-1.5 p-1 rounded-xl bg-rf-surface/60 border border-white/5">
                <a href="{{ route('home') }}"
                   class="px-3.5 py-2 rounded-lg text-xs font-mono font-medium transition-all {{ ($activeNav ?? '') === 'home' ? 'text-rf-cyan bg-rf-elevated border border-rf-cyan/40 shadow-neon-cyan font-bold' : 'text-rf-textSec hover:text-white hover:bg-rf-elevated/50' }}">
                    // Home
                </a>
                <a href="{{ route('about') }}"
                   class="px-3.5 py-2 rounded-lg text-xs font-mono font-medium transition-all {{ ($activeNav ?? '') === 'about' ? 'text-rf-cyan bg-rf-elevated border border-rf-cyan/40 shadow-neon-cyan font-bold' : 'text-rf-textSec hover:text-white hover:bg-rf-elevated/50' }}">
                    // Tentang
                </a>
                <a href="{{ route('prediction') }}"
                   class="px-3.5 py-2 rounded-lg text-xs font-mono font-medium transition-all {{ ($activeNav ?? '') === 'prediction' ? 'text-rf-cyan bg-rf-elevated border border-rf-cyan/40 shadow-neon-cyan font-bold' : 'text-rf-textSec hover:text-white hover:bg-rf-elevated/50' }}">
                    // Kalkulator Prediksi
                </a>
                <a href="{{ route('analysis') }}"
                   class="px-3.5 py-2 rounded-lg text-xs font-mono font-medium transition-all {{ ($activeNav ?? '') === 'analysis' ? 'text-rf-cyan bg-rf-elevated border border-rf-cyan/40 shadow-neon-cyan font-bold' : 'text-rf-textSec hover:text-white hover:bg-rf-elevated/50' }}">
                    // Analisis Pasar
                </a>
                <a href="{{ route('dataset') }}"
                   class="px-3.5 py-2 rounded-lg text-xs font-mono font-medium transition-all {{ ($activeNav ?? '') === 'dataset' ? 'text-rf-cyan bg-rf-elevated border border-rf-cyan/40 shadow-neon-cyan font-bold' : 'text-rf-textSec hover:text-white hover:bg-rf-elevated/50' }}">
                    // Dataset
                </a>
                <a href="{{ route('model') }}"
                   class="px-3.5 py-2 rounded-lg text-xs font-mono font-medium transition-all {{ ($activeNav ?? '') === 'model' ? 'text-rf-cyan bg-rf-elevated border border-rf-cyan/40 shadow-neon-cyan font-bold' : 'text-rf-textSec hover:text-white hover:bg-rf-elevated/50' }}">
                    // Performa Model
                </a>
                <a href="{{ route('documentation') }}"
                   class="px-3.5 py-2 rounded-lg text-xs font-mono font-medium transition-all {{ ($activeNav ?? '') === 'documentation' ? 'text-rf-cyan bg-rf-elevated border border-rf-cyan/40 shadow-neon-cyan font-bold' : 'text-rf-textSec hover:text-white hover:bg-rf-elevated/50' }}">
                    // Dokumentasi
                </a>
            </nav>

            <!-- Retro-Futuristic CTA Button -->
            <div class="hidden sm:flex items-center gap-3">
                <a href="{{ route('prediction') }}"
                   class="relative group inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg text-xs font-heading font-bold text-rf-bg bg-rf-cyan hover:bg-white transition-all shadow-neon-cyan hover:shadow-neon-cyan-lg">
                    <svg class="w-4 h-4 text-rf-bg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                    <span>Estimasi Harga</span>
                </a>
            </div>

            <!-- Mobile Hamburger Button (Accessible 44px tap target) -->
            <div class="flex lg:hidden">
                <button type="button" id="mobile-menu-btn"
                        class="min-w-[44px] min-h-[44px] p-2.5 rounded-lg text-rf-cyan bg-rf-surface border border-rf-cyan/30 hover:bg-rf-elevated focus:outline-none focus-visible:ring-2 focus-visible:ring-rf-cyan transition-colors flex items-center justify-center"
                        aria-label="Toggle navigation menu"
                        aria-expanded="false">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Dropdown Menu -->
    <div id="mobile-menu" class="hidden lg:hidden border-t border-rf-elevated bg-rf-bgSec px-4 pt-4 pb-6 space-y-1.5 shadow-2xl">
        <a href="{{ route('home') }}"
           class="block px-4 py-3 rounded-lg text-sm font-mono min-h-[44px] flex items-center {{ ($activeNav ?? '') === 'home' ? 'text-rf-cyan bg-rf-elevated border border-rf-cyan/40 font-bold' : 'text-rf-textSec hover:text-white hover:bg-rf-surface' }}">
            // Home
        </a>
        <a href="{{ route('about') }}"
           class="block px-4 py-3 rounded-lg text-sm font-mono min-h-[44px] flex items-center {{ ($activeNav ?? '') === 'about' ? 'text-rf-cyan bg-rf-elevated border border-rf-cyan/40 font-bold' : 'text-rf-textSec hover:text-white hover:bg-rf-surface' }}">
            // Tentang Proyek
        </a>
        <a href="{{ route('prediction') }}"
           class="block px-4 py-3 rounded-lg text-sm font-mono min-h-[44px] flex items-center {{ ($activeNav ?? '') === 'prediction' ? 'text-rf-cyan bg-rf-elevated border border-rf-cyan/40 font-bold' : 'text-rf-textSec hover:text-white hover:bg-rf-surface' }}">
            // Kalkulator Prediksi
        </a>
        <a href="{{ route('analysis') }}"
           class="block px-4 py-3 rounded-lg text-sm font-mono min-h-[44px] flex items-center {{ ($activeNav ?? '') === 'analysis' ? 'text-rf-cyan bg-rf-elevated border border-rf-cyan/40 font-bold' : 'text-rf-textSec hover:text-white hover:bg-rf-surface' }}">
            // Analisis Pasar
        </a>
        <a href="{{ route('dataset') }}"
           class="block px-4 py-3 rounded-lg text-sm font-mono min-h-[44px] flex items-center {{ ($activeNav ?? '') === 'dataset' ? 'text-rf-cyan bg-rf-elevated border border-rf-cyan/40 font-bold' : 'text-rf-textSec hover:text-white hover:bg-rf-surface' }}">
            // Dataset & Cleaning
        </a>
        <a href="{{ route('model') }}"
           class="block px-4 py-3 rounded-lg text-sm font-mono min-h-[44px] flex items-center {{ ($activeNav ?? '') === 'model' ? 'text-rf-cyan bg-rf-elevated border border-rf-cyan/40 font-bold' : 'text-rf-textSec hover:text-white hover:bg-rf-surface' }}">
            // Performa Model ML
        </a>
        <a href="{{ route('documentation') }}"
           class="block px-4 py-3 rounded-lg text-sm font-mono min-h-[44px] flex items-center {{ ($activeNav ?? '') === 'documentation' ? 'text-rf-cyan bg-rf-elevated border border-rf-cyan/40 font-bold' : 'text-rf-textSec hover:text-white hover:bg-rf-surface' }}">
            // Dokumentasi Sistem
        </a>
        <div class="pt-3">
            <a href="{{ route('prediction') }}"
               class="block w-full text-center px-4 py-3 rounded-lg text-xs font-heading font-bold text-rf-bg bg-rf-cyan hover:bg-white shadow-neon-cyan min-h-[44px] flex items-center justify-center">
                Mulai Estimasi Harga
            </a>
        </div>
    </div>
</header>
