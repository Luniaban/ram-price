@php
$isHome = request()->routeIs('home') || ($activeNav ?? '') === 'home';
$isActive = fn ($key) => ($activeNav ?? '') === $key || request()->routeIs($key . '*');

// Isi dropdown "Dataset" & deteksi label aktif dinamis berdasarkan route Laravel
$datasetMenu = [
    ['key' => 'dataset', 'label' => 'Dataset', 'hint' => 'Sumber data dan pembersihan'],
    ['key' => 'analysis', 'label' => 'Analisis Pasar', 'hint' => 'Pola harga per kapasitas dan merek'],
    ['key' => 'model', 'label' => 'Performa Model', 'hint' => 'Evaluasi 5 algoritma regresi'],
    ['key' => 'documentation', 'label' => 'Dokumentasi', 'hint' => 'Arsitektur dan REST API'],
];
$activeDropdownItem = collect($datasetMenu)->first(fn ($m) => $isActive($m['key']));
$datasetActive = $activeDropdownItem !== null;
$dropdownLabel = $activeDropdownItem['label'] ?? 'Dataset';

$linkClass = fn ($active) => $active
    ? 'bg-brand px-3 rounded-md font-medium transition-colors duration-200'
    : 'px-3 hover:underline underline-offset-4 decoration-2 transition-colors duration-200';
@endphp

<header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-transparent transition-shadow duration-200" id="site-navbar">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between py-5">

            <!-- Logo dan nama -->
            <a href="{{ route('home') }}" class="group flex items-center gap-2.5 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-ink-900">
                <svg class="w-8 h-8 transition-transform duration-300 group-hover:rotate-45" viewBox="-32 -32 64 64" aria-hidden="true">
                    <path fill="#191A23" d="M0-30C3-10 10-3 30 0 10 3 3 10 0 30-3 10-10 3-30 0-10-3-3-10 0-30Z" />
                </svg>
                <span class="text-2xl font-medium tracking-tight text-ink-900">RAM Prince</span>
            </a>

            <!-- Menu desktop -->
            <nav class="hidden lg:flex items-center gap-4 text-[17px]" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" class="py-1 {{ $linkClass($isHome) }}" @if ($isHome) aria-current="page" @endif>Beranda</a>
                <a href="{{ route('about') }}" class="py-1 {{ $linkClass($isActive('about')) }}" @if ($isActive('about')) aria-current="page" @endif>Tentang</a>
                <a href="{{ route('prediction') }}" class="py-1 {{ $linkClass($isActive('prediction')) }}" @if ($isActive('prediction')) aria-current="page" @endif>Prediksi</a>

                <!-- Dropdown Dinamis (Dataset / Analisis Pasar / Performa Model / Dokumentasi) -->
                <div class="relative" id="dataset-dropdown-wrapper">
                    <button type="button" id="dataset-dropdown-btn"
                        class="inline-flex items-center gap-1.5 py-1 cursor-pointer {{ $linkClass($datasetActive) }}"
                        aria-haspopup="true" aria-expanded="false" aria-controls="dataset-dropdown-menu"
                        @if ($datasetActive) aria-current="page" @endif>
                        <span id="dataset-dropdown-label">{{ $dropdownLabel }}</span>
                        <svg id="dataset-chevron" class="w-4 h-4 transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 9l6 6 6-6" />
                        </svg>
                    </button>

                    <div id="dataset-dropdown-menu" role="menu" aria-labelledby="dataset-dropdown-btn"
                        class="hidden dropdown-panel is-closing absolute right-0 mt-3 w-72 rounded-[24px] border border-ink-900 bg-white shadow-soft p-2 z-50">
                        @foreach ($datasetMenu as $item)
                        <a href="{{ route($item['key']) }}" role="menuitem"
                            class="block rounded-[18px] px-4 py-3 transition-colors duration-150 {{ $isActive($item['key']) ? 'bg-brand font-medium' : 'hover:bg-surface-subtle' }}"
                            @if ($isActive($item['key'])) aria-current="page" @endif>
                            <span class="flex items-center justify-between text-[16px] font-medium text-ink-900">
                                <span>{{ $item['label'] }}</span>
                                @if ($isActive($item['key']))
                                <span class="w-2 h-2 rounded-full bg-ink-900" aria-hidden="true"></span>
                                @endif
                            </span>
                            <span class="block text-[13px] text-ink-600">{{ $item['hint'] }}</span>
                        </a>
                        @endforeach
                    </div>
                </div>
            </nav>

            <!-- Tombol aksi -->
            <div class="hidden lg:block">
                <a href="{{ route('prediction') }}"
                    class="inline-flex items-center px-9 py-4 rounded-[14px] border border-ink-900 text-[17px] hover:bg-ink-900 hover:text-white transition-colors">
                    Estimasi harga
                </a>
            </div>

            <!-- Hamburger mobile -->
            <button type="button" id="mobile-menu-btn"
                class="lg:hidden min-w-[44px] min-h-[44px] rounded-xl border border-ink-900 flex items-center justify-center focus:outline-none focus-visible:ring-2 focus-visible:ring-ink-900"
                aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>

        <!-- Menu mobile -->
        <div id="mobile-menu" class="hidden lg:hidden pb-6">
            <div class="rounded-2xl border border-ink-900 shadow-soft bg-white p-3 space-y-1">
                <a href="{{ route('home') }}" class="flex items-center min-h-[44px] px-4 rounded-xl text-base {{ $isHome ? 'bg-brand font-medium' : 'hover:bg-surface-subtle' }}">Beranda</a>
                <a href="{{ route('about') }}" class="flex items-center min-h-[44px] px-4 rounded-xl text-base {{ $isActive('about') ? 'bg-brand font-medium' : 'hover:bg-surface-subtle' }}">Tentang</a>
                <a href="{{ route('prediction') }}" class="flex items-center min-h-[44px] px-4 rounded-xl text-base {{ $isActive('prediction') ? 'bg-brand font-medium' : 'hover:bg-surface-subtle' }}">Prediksi</a>

                <button type="button" id="mobile-dataset-btn"
                    class="w-full flex items-center justify-between min-h-[44px] px-4 rounded-xl text-base text-left {{ $datasetActive ? 'bg-brand font-medium' : 'hover:bg-surface-subtle' }}"
                    aria-expanded="{{ $datasetActive ? 'true' : 'false' }}"
                    aria-controls="mobile-dataset-submenu">
                    <span>{{ $dropdownLabel }}</span>
                    <svg id="mobile-dataset-chevron" class="w-4 h-4 transition-transform duration-200 {{ $datasetActive ? 'rotate-180' : '' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 9l6 6 6-6" />
                    </svg>
                </button>
                <div id="mobile-dataset-submenu" class="{{ $datasetActive ? '' : 'hidden' }} ml-4 pl-3 border-l-2 border-ink-900 space-y-1">
                    @foreach ($datasetMenu as $item)
                    <a href="{{ route($item['key']) }}"
                        class="flex items-center min-h-[44px] px-4 rounded-xl text-[15px] {{ $isActive($item['key']) ? 'bg-brand font-medium' : 'hover:bg-surface-subtle' }}">
                        {{ $item['label'] }}
                    </a>
                    @endforeach
                </div>

                <a href="{{ route('prediction') }}"
                    class="flex items-center justify-center min-h-[48px] mt-2 rounded-xl bg-ink-900 text-white font-medium">
                    Estimasi harga
                </a>
            </div>
        </div>
    </div>
</header>