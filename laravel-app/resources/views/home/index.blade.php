@extends('layouts.app')

@section('content')
{{-- Sprite bintang 4 titik --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <symbol id="star4" viewBox="-32 -32 64 64">
        <path d="M0-30C3-10 10-3 30 0 10 3 3 10 0 30-3 10-10 3-30 0-10-3-3-10 0-30Z" />
    </symbol>
</svg>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- ============ 1. HERO ============ --}}
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-6 items-center pt-6 lg:pt-10">
        <div class="space-y-7 order-2 lg:order-1">
            <h1 class="text-4xl sm:text-5xl lg:text-[60px] font-medium leading-[1.1] tracking-tight">
                Ketahui harga wajar RAM sebelum membeli
            </h1>
            <p class="text-lg lg:text-xl leading-relaxed max-w-xl">
                Estimasi harga memori DDR4 dan DDR5 dari model Random Forest yang dilatih pada 2.700 listing e-commerce. Hasilnya berupa harga titik beserta rentang P10–P90.
            </p>
            <a href="{{ route('prediction') }}"
                class="inline-flex items-center justify-center px-9 py-5 rounded-[14px] bg-ink-900 text-white text-lg hover:bg-ink-700 transition-colors">
                Coba kalkulator
            </a>
        </div>

        <div class="order-1 lg:order-2">
            <svg viewBox="0 0 560 460" class="float-slow w-full h-auto max-h-[460px]" role="img" aria-label="Modul RAM yang dikelilingi orbit data">
                <g fill="none" stroke="#191A23" stroke-width="2">
                    <ellipse cx="290" cy="240" rx="245" ry="112" transform="rotate(-24 290 240)" />
                    <ellipse cx="290" cy="240" rx="215" ry="84" transform="rotate(-24 290 240)" />
                </g>
                <g transform="rotate(-24 290 240)">
                    <rect x="130" y="176" width="320" height="128" rx="14" fill="#B9FF66" stroke="#191A23" stroke-width="4" />
                    <g fill="#191A23">
                        <rect x="158" y="198" width="60" height="58" rx="7" />
                        <rect x="232" y="198" width="60" height="58" rx="7" />
                        <rect x="306" y="198" width="60" height="58" rx="7" />
                        <rect x="380" y="198" width="46" height="58" rx="7" />
                    </g>
                    <g fill="#191A23">
                        @foreach (range(0, 15) as $i)
                        <rect x="{{ 142 + $i * 18.5 }}" y="282" width="10" height="22" />
                        @endforeach
                    </g>
                    <path d="M278 304a12 12 0 0 0 24 0Z" fill="#fff" stroke="#191A23" stroke-width="3" />
                </g>
                <circle cx="438" cy="62" r="27" fill="#191A23" />
                <path d="M428 62h20M438 52v20" stroke="#B9FF66" stroke-width="4" stroke-linecap="round" />
                <circle cx="508" cy="150" r="27" fill="#fff" stroke="#191A23" stroke-width="3" />
                <path d="M500 138l22 12-22 12z" fill="#191A23" />
                <circle cx="352" cy="404" r="25" fill="#B9FF66" stroke="#191A23" stroke-width="3" />
                <path d="M344 404l6 6 12-14" fill="none" stroke="#191A23" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
                <use href="#star4" x="36" y="300" width="92" height="92" fill="#191A23" />
                <use href="#star4" x="330" y="12" width="70" height="70" fill="#B9FF66" stroke="#191A23" stroke-width="2" />
            </svg>
        </div>
    </section>

    {{-- ============ 2. STRIP TEKNOLOGI (pengganti logo klien) ============ --}}
    <section class="mt-16 lg:mt-20" aria-label="Teknologi yang digunakan">
        <ul class="flex flex-wrap items-center justify-between gap-x-10 gap-y-6 text-2xl sm:text-[28px] text-ink-900/80">
            <li class="font-bold tracking-tight">Laravel</li>
            <li class="font-medium italic">Python</li>
            <li class="font-bold tracking-tighter">FastAPI</li>
            <li class="font-medium tracking-tight">scikit-learn</li>
            <li class="font-bold tracking-widest text-xl">TAILWIND</li>
            <li class="font-medium">Chart.js</li>
        </ul>
    </section>

    {{-- ============ 3. FITUR (Services) ============ --}}
    <section class="mt-24 lg:mt-32">
        <div class="flex flex-col md:flex-row md:items-center gap-5 md:gap-10">
            <h2 class="text-3xl sm:text-4xl"><span class="hl-lime">Fitur</span></h2>
            <p class="text-lg max-w-md">
                Semua yang dibutuhkan untuk memahami harga pasar RAM, dari kalkulator hingga bukti performa modelnya.
            </p>
        </div>

        @php
        $features = [
        ['Kalkulator estimasi harga', 'prediction', 'grey'],
        ['Analisis pasar', 'analysis', 'lime'],
        ['Dataset dan pembersihan', 'dataset', 'dark'],
        ['Performa model', 'model', 'grey'],
        ['Tentang proyek', 'about', 'lime'],
        ['Dokumentasi teknis', 'documentation', 'dark'],
        ];
        $skin = [
        'grey' => ['card' => 'bg-surface-subtle text-ink-900', 'chip' => 'bg-brand', 'dot' => 'bg-ink-900', 'arrow' => '#B9FF66'],
        'lime' => ['card' => 'bg-brand text-ink-900', 'chip' => 'bg-white', 'dot' => 'bg-ink-900', 'arrow' => '#B9FF66'],
        'dark' => ['card' => 'bg-ink-900 text-white shadow-glow', 'chip' => 'bg-white', 'dot' => 'bg-white', 'arrow' => '#191A23'],
        ];
        @endphp

        <div class="mt-10 lg:mt-16 grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-10">
            @foreach ($features as $i => [$fTitle, $routeName, $tone])
            @php $s = $skin[$tone]; @endphp
            <a href="{{ route($routeName) }}"
                class="stagger-item interactive-card group relative flex flex-col justify-between min-h-[250px] rounded-[45px] border border-ink-900 p-8 sm:p-10 overflow-hidden {{ $tone === 'dark' ? '' : 'shadow-soft' }} {{ $s['card'] }}">
                <h3 class="relative z-10 max-w-[62%] text-2xl sm:text-[30px] font-medium leading-tight">
                    <span class="box-decoration-clone px-2 rounded-[7px] text-ink-900 {{ $s['chip'] }}">{{ $fTitle }}</span>
                </h3>

                <span class="relative z-10 mt-8 inline-flex items-center gap-4 text-lg">
                    <span class="w-[41px] h-[41px] rounded-full {{ $s['dot'] }} flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="{{ $s['arrow'] }}" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M7 17L17 7M9 7h8v8" />
                        </svg>
                    </span>
                    <span class="group-hover:underline underline-offset-4">Pelajari</span>
                </span>

                <svg class="absolute right-6 top-1/2 -translate-y-1/2 w-[34%] max-w-[170px] h-auto" viewBox="0 0 160 140" fill="none" aria-hidden="true">
                    @switch($i)
                    @case(0)
                    <rect x="30" y="14" width="100" height="112" rx="12" fill="#fff" stroke="#191A23" stroke-width="3" />
                    <rect x="44" y="28" width="72" height="26" rx="6" fill="#B9FF66" stroke="#191A23" stroke-width="3" />
                    <g fill="#191A23">
                        <circle cx="54" cy="76" r="6" />
                        <circle cx="80" cy="76" r="6" />
                        <circle cx="106" cy="76" r="6" />
                        <circle cx="54" cy="100" r="6" />
                        <circle cx="80" cy="100" r="6" />
                        <circle cx="106" cy="100" r="6" />
                    </g>
                    @break
                    @case(1)
                    <rect x="14" y="16" width="132" height="104" rx="12" fill="#fff" stroke="#191A23" stroke-width="3" />
                    <rect x="36" y="74" width="20" height="32" fill="#191A23" />
                    <rect x="70" y="52" width="20" height="54" fill="#191A23" />
                    <rect x="104" y="32" width="20" height="74" fill="#191A23" />
                    <path d="M30 60l34-18 28 4 34-22" stroke="#191A23" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                    @break
                    @case(2)
                    <rect x="14" y="16" width="132" height="108" rx="12" fill="#fff" stroke="#191A23" stroke-width="3" />
                    <path d="M14 48h132M14 80h132M62 16v108M104 16v108" stroke="#191A23" stroke-width="3" />
                    <rect x="14" y="16" width="132" height="32" rx="12" fill="#B9FF66" stroke="#191A23" stroke-width="3" />
                    @break
                    @case(3)
                    <circle cx="80" cy="70" r="52" fill="#fff" stroke="#191A23" stroke-width="3" />
                    <circle cx="80" cy="70" r="30" fill="#B9FF66" stroke="#191A23" stroke-width="3" />
                    <circle cx="80" cy="70" r="8" fill="#191A23" />
                    <path d="M80 70l34-34" stroke="#191A23" stroke-width="4" stroke-linecap="round" />
                    @break
                    @case(4)
                    <circle cx="80" cy="70" r="52" fill="#fff" stroke="#191A23" stroke-width="3" />
                    <circle cx="80" cy="46" r="7" fill="#191A23" />
                    <rect x="73" y="62" width="14" height="42" rx="6" fill="#191A23" />
                    @break
                    @default
                    <path d="M36 12h64l24 24v92H36z" fill="#fff" stroke="#191A23" stroke-width="3" stroke-linejoin="round" />
                    <path d="M100 12v24h24" stroke="#191A23" stroke-width="3" stroke-linejoin="round" />
                    <path d="M52 62h56M52 82h56M52 102h36" stroke="#191A23" stroke-width="4" stroke-linecap="round" />
                    @endswitch
                </svg>
            </a>
            @endforeach
        </div>
    </section>

    {{-- ============ 4. KARTU AJAKAN ============ --}}
    <section class="reveal mt-24 lg:mt-32">
        <div class="relative overflow-hidden rounded-[45px] bg-surface-subtle px-8 sm:px-14 py-12 lg:py-16">
            <div class="relative z-10 max-w-lg space-y-5">
                <h2 class="text-2xl sm:text-3xl font-medium">Mari cek harga RAM Anda</h2>
                <p class="text-lg leading-relaxed">
                    Masukkan generasi, kapasitas, kecepatan bus, dan kondisi modul. Model menjawab dalam waktu kurang dari 200 milidetik.
                </p>
                <a href="{{ route('prediction') }}"
                    class="inline-flex items-center justify-center px-9 py-5 rounded-[14px] bg-ink-900 text-white text-lg hover:bg-ink-700 transition-colors">
                    Hitung estimasi harga
                </a>
            </div>
            <svg class="hidden md:block absolute right-8 lg:right-16 top-1/2 -translate-y-1/2 w-[300px] lg:w-[380px] h-auto" viewBox="0 0 380 300" fill="none" aria-hidden="true">
                <ellipse cx="200" cy="170" rx="170" ry="48" transform="rotate(-12 200 170)" stroke="#191A23" stroke-width="2" />
                <use href="#star4" x="214" y="2" width="130" height="130" fill="#D9D9D9" stroke="#191A23" stroke-width="1.5" />
                <circle cx="190" cy="140" r="54" fill="#191A23" />
                <circle cx="170" cy="130" r="8" fill="#fff" />
                <circle cx="210" cy="130" r="8" fill="#fff" />
                <path d="M164 156q26 22 52 0" stroke="#fff" stroke-width="5" stroke-linecap="round" />
                <use href="#star4" x="104" y="204" width="84" height="84" fill="#B9FF66" stroke="#191A23" stroke-width="2" />
            </svg>
        </div>
    </section>

    {{-- ============ 5. HASIL MODEL (Case Studies) ============ --}}
    <section class="reveal mt-24 lg:mt-32">
        <div class="flex flex-col md:flex-row md:items-center gap-5 md:gap-10">
            <h2 class="text-3xl sm:text-4xl"><span class="hl-lime">Hasil model</span></h2>
            <p class="text-lg max-w-md">Contoh nyata dari pengujian independen pada data uji yang tidak dipakai saat pelatihan.</p>
        </div>

        <div class="mt-10 lg:mt-16 rounded-[45px] bg-ink-900 text-white shadow-glow px-8 sm:px-12 lg:px-16 py-12 lg:py-14">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 md:gap-0 md:divide-x md:divide-white">
                <div class="md:pr-10 space-y-5">
                    <p class="text-[17px] leading-relaxed">Pada 540 sampel uji, separuh prediksi Random Forest meleset kurang dari 9,1% dari harga aktual (Median APE 9,096%).</p>
                    <a href="{{ route('model') }}" class="inline-flex items-center gap-2 text-brand hover:text-white text-lg">
                        Pelajari
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M7 17L17 7M9 7h8v8" />
                        </svg>
                    </a>
                </div>
                <div class="md:px-10 space-y-5">
                    <p class="text-[17px] leading-relaxed">Dibandingkan dengan 4 algoritma lain, ensemble 300 pohon mencapai R² skala log 0,897 dan MAE terendah, yaitu $53,29.</p>
                    <a href="{{ route('model') }}" class="inline-flex items-center gap-2 text-brand hover:text-white text-lg">
                        Pelajari
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M7 17L17 7M9 7h8v8" />
                        </svg>
                    </a>
                </div>
                <div class="md:pl-10 space-y-5">
                    <p class="text-[17px] leading-relaxed">Data latih berasal dari 2.899 listing mentah. Setelah 199 listing aksesoris dan barang rusak dibuang, tersisa 2.700 baris bersih tanpa nilai hilang.</p>
                    <a href="{{ route('dataset') }}" class="inline-flex items-center gap-2 text-brand hover:text-white text-lg">
                        Pelajari
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M7 17L17 7M9 7h8v8" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ 6. ALUR KERJA (Our Working Process) ============ --}}
    <section class="mt-24 lg:mt-32">
        <div class="flex flex-col md:flex-row md:items-center gap-5 md:gap-10">
            <h2 class="text-3xl sm:text-4xl"><span class="hl-lime">Alur kerja kami</span></h2>
            <p class="text-lg max-w-md">Panduan langkah demi langkah dari data mentah hingga estimasi harga.</p>
        </div>

        @php
        $steps = [
        ['Pengumpulan data', 'Dataset bersumber dari Kaggle (E-Commerce RAM Pricing Intelligence 2026) berisi 2.899 listing memori DDR4 dan DDR5 di pasar e-commerce Amerika Serikat, Maret–April 2026.'],
        ['Pembersihan data', 'Listing abnormal dibuang: heatsink, kotak kosong, barang for parts, unit bulk, dan DDR3. Hasilnya 2.700 baris bersih tanpa nilai hilang.'],
        ['Rekayasa fitur', 'Regular expression pada judul listing mengekstrak frekuensi bus MHz (termasuk konversi PC rate), tipe SODIMM atau RDIMM, dan penanda ECC.'],
        ['Transformasi target', 'Harga diubah ke log1p(price) untuk meredam kemiringan distribusi akibat kit server berkapasitas sangat besar.'],
        ['Pelatihan dan evaluasi', 'Lima algoritma regresi dilatih pada 80% data dan diuji pada 20% (540 sampel) dengan metrik MAE, RMSE, R², dan Median APE. Random Forest 300 pohon terpilih.'],
        ['Inferensi lewat API', 'Laravel memvalidasi input dan meneruskannya ke FastAPI. Model mengembalikan harga titik beserta batas P10 dan P90 dari sebaran 300 pohon.'],
        ];
        @endphp

        <div class="mt-10 lg:mt-16 space-y-6 lg:space-y-8" id="process-list">
            @foreach ($steps as $i => [$stepTitle, $stepBody])
            <details class="stagger-item process-item group rounded-[45px] border border-ink-900 shadow-soft bg-surface-subtle open:bg-brand px-6 sm:px-10 lg:px-[60px] py-7 lg:py-9" @if ($i===0) open @endif>
                <summary class="flex items-center justify-between gap-4 cursor-pointer">
                    <span class="flex items-center gap-4 sm:gap-6">
                        <span class="text-4xl sm:text-5xl lg:text-[60px] font-medium leading-none">{{ sprintf('%02d', $i + 1) }}</span>
                        <span class="text-xl sm:text-2xl lg:text-[30px] font-medium leading-tight">{{ $stepTitle }}</span>
                    </span>
                    <span class="w-[41px] h-[41px] sm:w-[58px] sm:h-[58px] shrink-0 rounded-full border border-ink-900 bg-white flex items-center justify-center">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" viewBox="0 0 24 24" fill="none" stroke="#191A23" stroke-width="3" stroke-linecap="round" aria-hidden="true">
                            <path d="M5 12h14" />
                            <path class="group-open:hidden" d="M12 5v14" />
                        </svg>
                    </span>
                </summary>
                <div class="mt-6 pt-6 border-t border-ink-900 text-[17px] lg:text-lg leading-relaxed max-w-4xl">
                    {{ $stepBody }}
                </div>
            </details>
            @endforeach
        </div>
    </section>

    {{-- ============ 7. TIM (Team) ============ --}}
    <section class="mt-24 lg:mt-32">
        <div class="flex flex-col md:flex-row md:items-center gap-5 md:gap-10">
            <h2 class="text-3xl sm:text-4xl"><span class="hl-lime">Tim</span></h2>
            <p class="text-lg max-w-md">Kenali orang-orang di balik proyek RAM Prince.</p>
        </div>

        @php
        // GANTI nama, peran, dan deskripsi dengan data tim yang sebenarnya.
        $team = [
        ['Sya ban Ainul Kirom', 'Ketua Proyek', 'Mengoordinasikan riset, pembagian tugas, dan penyusunan laporan akhir proyek.'],
        ['Sya ban Ainul Kirom', 'Data Scientist', 'Merancang pembersihan data, rekayasa fitur, dan evaluasi model regresi.'],
        ['Sya ban Ainul Kirom', 'ML Engineer', 'Melatih model Random Forest dan membangun layanan inferensi FastAPI.'],
        ['Sya ban Ainul Kirom', 'Backend Developer', 'Membangun layanan web Laravel, validasi input, dan integrasi ke API model.'],
        ['Sya ban Ainul Kirom', 'Frontend Developer', 'Menyusun antarmuka Blade, Tailwind CSS, dan visualisasi Chart.js.'],
        ['Sya ban Ainul Kirom', 'Data Analyst', 'Menganalisis pola harga pasar dan menulis temuan untuk halaman analisis.'],
        ];
        @endphp

        <div class="mt-10 lg:mt-16 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-10">
            @foreach ($team as $i => [$memberName, $memberRole, $memberBio])
            <article class="stagger-item relative rounded-[45px] border border-ink-900 shadow-soft bg-white px-8 py-9">
                <a href="#" aria-label="LinkedIn {{ $memberName }}"
                    class="absolute top-8 right-8 w-[26px] h-[26px] rounded-full bg-ink-900 flex items-center justify-center text-brand text-[11px] font-bold leading-none">in</a>
                <div class="flex items-end gap-4 pb-6 border-b border-ink-900">
                    <img src="{{ asset('images/team/avatar-' . ($i + 1) . '.svg') }}" alt="" width="68" height="68" class="w-[68px] h-[68px] rounded-full shrink-0">
                    <div>
                        <h3 class="text-xl font-medium">{{ $memberName }}</h3>
                        <p class="text-[16px] text-ink-700">{{ $memberRole }}</p>
                    </div>
                </div>
                <p class="pt-6 text-[16px] leading-relaxed">{{ $memberBio }}</p>
            </article>
            @endforeach
        </div>

        <div class="mt-10 flex justify-end">
            <a href="{{ route('about') }}"
                class="inline-flex items-center justify-center px-9 py-5 rounded-[14px] bg-ink-900 text-white text-lg hover:bg-ink-700 transition-colors">
                Lihat selengkapnya
            </a>
        </div>
    </section>

    {{-- ============ 8. TESTIMONI (Testimonials) ============ --}}
    <section class="reveal mt-24 lg:mt-32">
        <div class="flex flex-col md:flex-row md:items-center gap-5 md:gap-10">
            <h2 class="text-3xl sm:text-4xl"><span class="hl-lime">Testimoni</span></h2>
            <p class="text-lg max-w-md">Dengar langsung dari pengguna yang sudah mencoba kalkulator dan analisis kami.</p>
        </div>

        @php
        $approvedTestimonials = $testimonials ?? collect();
        @endphp

        <div class="mt-10 lg:mt-16 rounded-[45px] bg-ink-900 text-white shadow-glow py-14 lg:py-16 overflow-hidden">
            @if ($approvedTestimonials->isEmpty())
            <div class="px-8 sm:px-12 text-center space-y-3 py-6">
                <span class="inline-block px-3 py-1 rounded-full bg-brand text-ink-900 text-xs font-mono font-semibold">
                    Belum Ada Testimoni
                </span>
                <p class="text-lg text-white/90 max-w-xl mx-auto leading-relaxed">
                    Belum ada testimoni pengguna yang dipublikasikan. Bagikan pengalaman Anda melalui formulir <strong>Hubungi kami</strong> di bawah ini.
                </p>
            </div>
            @else
            <div id="t-viewport" class="relative">
                <div id="t-track" class="flex gap-6 lg:gap-10 transition-transform duration-500 ease-out will-change-transform">
                    @foreach ($approvedTestimonials as $item)
                    <figure class="t-slide shrink-0 w-[86%] md:w-[62%] lg:w-[54%] opacity-60 transition-opacity duration-500">
                        <blockquote class="relative rounded-[45px] border border-brand px-8 sm:px-12 py-10 text-[17px] leading-relaxed min-h-[210px]">
                            {{ $item->message }}
                            <span class="absolute -bottom-[14px] left-16 w-6 h-6 bg-ink-900 border-r border-b border-brand rotate-45" aria-hidden="true"></span>
                        </blockquote>
                        <figcaption class="mt-8 pl-16">
                            <span class="block text-brand text-xl font-medium">{{ $item->name }}</span>
                            <span class="block text-[17px] text-white/80">Pengguna RAM Prince</span>
                        </figcaption>
                    </figure>
                    @endforeach
                </div>
            </div>

            <div class="mt-10 flex items-center justify-center gap-8" role="group" aria-label="Kontrol testimoni">
                <button type="button" id="t-prev" aria-label="Testimoni sebelumnya"
                    class="w-10 h-10 flex items-center justify-center text-white hover:text-brand">
                    <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 12H5M11 5l-7 7 7 7" />
                    </svg>
                </button>
                <div class="flex items-center gap-3" id="t-dots">
                    @foreach ($approvedTestimonials as $ti => $_)
                    <button type="button" data-i="{{ $ti }}" aria-label="Testimoni {{ $ti + 1 }}"
                        class="t-dot w-3.5 h-3.5 rotate-45 bg-white/50"></button>
                    @endforeach
                </div>
                <button type="button" id="t-next" aria-label="Testimoni berikutnya"
                    class="w-10 h-10 flex items-center justify-center text-white hover:text-brand">
                    <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M13 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
            @endif
        </div>
    </section>

    {{-- ============ 9. KONTAK (Contact Us) ============ --}}
    <section class="reveal mt-24 lg:mt-32">
        <div class="flex flex-col md:flex-row md:items-center gap-5 md:gap-10">
            <h2 class="text-3xl sm:text-4xl"><span class="hl-lime">Hubungi kami</span></h2>
            <p class="text-lg max-w-md">Terhubung dengan kami: sampaikan pertanyaan atau masukan tentang RAM Prince.</p>
        </div>

        <div class="mt-10 lg:mt-16 relative overflow-hidden rounded-[45px] bg-surface-subtle px-6 sm:px-12 lg:px-[100px] py-12 lg:py-[70px]">
            <form id="contact-form" method="POST" action="{{ route('feedback.store') }}"
                data-feedback-url="{{ route('feedback.store') }}"
                data-csrf="{{ csrf_token() }}"
                class="relative z-10 w-full lg:max-w-[556px] space-y-6" novalidate>
                @csrf
                <fieldset class="flex items-center gap-8">
                    <legend class="sr-only">Jenis pesan</legend>
                    <label class="inline-flex items-center gap-3 text-[17px] cursor-pointer">
                        <input type="radio" name="topic" value="sapa" checked class="w-6 h-6 accent-[#191A23]">
                        Sapa kami
                    </label>
                    <label class="inline-flex items-center gap-3 text-[17px] cursor-pointer">
                        <input type="radio" name="topic" value="masukan" class="w-6 h-6 accent-[#191A23]">
                        Beri masukan
                    </label>
                </fieldset>

                <div class="space-y-2">
                    <label for="c-name" class="block text-[16px]">Nama</label>
                    <input id="c-name" name="name" type="text" placeholder="Nama"
                        class="w-full rounded-[14px] border border-ink-900 bg-white px-7 py-4 text-[17px] placeholder:text-ink-400">
                </div>
                <div class="space-y-2">
                    <label for="c-email" class="block text-[16px]">Email<span class="text-ink-700">*</span></label>
                    <input id="c-email" name="email" type="email" required placeholder="Email"
                        class="w-full rounded-[14px] border border-ink-900 bg-white px-7 py-4 text-[17px] placeholder:text-ink-400">
                </div>
                <div class="space-y-2">
                    <label for="c-message" class="block text-[16px]">Pesan<span class="text-ink-700">*</span></label>
                    <textarea id="c-message" name="message" rows="5" required placeholder="Pesan"
                        class="w-full rounded-[14px] border border-ink-900 bg-white px-7 py-4 text-[17px] placeholder:text-ink-400 resize-y"></textarea>
                </div>

                <p id="contact-status" role="status" class="hidden rounded-[14px] bg-brand border border-ink-900 px-5 py-3 text-[16px]"></p>

                <button type="submit" id="contact-submit-btn"
                    class="w-full rounded-[14px] bg-ink-900 text-white text-lg py-5 hover:bg-ink-700 disabled:opacity-60 transition-colors">
                    Kirim pesan
                </button>
            </form>

            <svg class="hidden lg:block absolute right-10 top-1/2 -translate-y-1/2 w-[420px] h-[420px]" viewBox="-210 -210 420 420" fill="none" aria-hidden="true">
                <g stroke="#191A23" stroke-width="2" stroke-linecap="round">
                    @foreach (range(0, 15) as $r)
                    @php $a = deg2rad($r * 22.5); @endphp
                    <line x1="{{ round(cos($a) * 100, 1) }}" y1="{{ round(sin($a) * 100, 1) }}" x2="{{ round(cos($a) * (150 + ($r % 3) * 22), 1) }}" y2="{{ round(sin($a) * (150 + ($r % 3) * 22), 1) }}" />
                    @endforeach
                </g>
                <use href="#star4" x="-110" y="-110" width="220" height="220" fill="#191A23" />
                <use href="#star4" x="-190" y="40" width="110" height="110" fill="#B9FF66" />
            </svg>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    // Akordeon alur kerja: membuka satu tahap menutup tahap lainnya
    document.querySelectorAll('#process-list details').forEach((d) => {
        d.addEventListener('toggle', () => {
            if (!d.open) return;
            document.querySelectorAll('#process-list details').forEach((o) => {
                if (o !== d) o.open = false;
            });
        });
    });

    // Karusel testimoni: kartu aktif berada di tengah
    (function() {
        const viewport = document.getElementById('t-viewport');
        const track = document.getElementById('t-track');
        if (!viewport || !track) return;
        const slides = Array.from(track.querySelectorAll('.t-slide'));
        const dots = Array.from(document.querySelectorAll('.t-dot'));
        if (slides.length === 0) return;
        let index = 0;

        function render() {
            const slide = slides[index];
            const offset = viewport.clientWidth / 2 - (slide.offsetLeft + slide.offsetWidth / 2);
            track.style.transform = 'translateX(' + offset + 'px)';
            slides.forEach((s, i) => {
                s.style.opacity = i === index ? '1' : '0.6';
            });
            dots.forEach((d, i) => {
                d.classList.toggle('bg-brand', i === index);
                d.classList.toggle('bg-white/50', i !== index);
                d.setAttribute('aria-current', i === index ? 'true' : 'false');
            });
        }
        const go = (i) => {
            index = (i + slides.length) % slides.length;
            render();
        };

        document.getElementById('t-prev').addEventListener('click', () => go(index - 1));
        document.getElementById('t-next').addEventListener('click', () => go(index + 1));
        dots.forEach((d) => d.addEventListener('click', () => go(Number(d.dataset.i))));
        window.addEventListener('resize', render);
        window.addEventListener('load', render);
        render();
    })();

    // Formulir Hubungi Kami: kirim ke database feedbacks via Laravel endpoint
    (function() {
        const form = document.getElementById('contact-form');
        const status = document.getElementById('contact-status');
        const submitBtn = document.getElementById('contact-submit-btn');
        if (!form || !status) return;

        let isSubmitting = false;

        function showStatus(msg, isError = false) {
            status.classList.remove('hidden', 'bg-brand', 'bg-red-50', 'text-red-800', 'border-red-300');
            if (isError) {
                status.classList.add('bg-red-50', 'text-red-800', 'border-red-300');
            } else {
                status.classList.add('bg-brand');
            }
            status.textContent = msg;
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (isSubmitting) return;

            const name = form.name.value.trim();
            const email = form.email.value.trim();
            const message = form.message.value.trim();
            const topicEl = form.querySelector('input[name="topic"]:checked');
            const topic = topicEl ? topicEl.value : 'sapa';

            if (!email || !/^\S+@\S+\.\S+$/.test(email)) {
                showStatus('Isi email dengan format yang benar, misalnya nama@contoh.com.', true);
                form.email.focus();
                return;
            }
            if (!message || message.length < 3) {
                showStatus('Tulis pesan Anda minimal 3 karakter sebelum mengirim.', true);
                form.message.focus();
                return;
            }

            isSubmitting = true;
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Mengirim...';
            }

            try {
                const res = await fetch(form.dataset.feedbackUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': form.dataset.csrf,
                    },
                    body: JSON.stringify({
                        name,
                        email,
                        topic,
                        message
                    }),
                });

                const data = await res.json();
                if (!res.ok || !data.success) {
                    const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                    showStatus(firstErr || data.message || 'Gagal mengirim pesan. Periksa kembali isian Anda.', true);
                    return;
                }

                showStatus(data.message || 'Pesan diterima. Terima kasih sudah menghubungi kami.', false);
                form.reset();
            } catch (err) {
                showStatus('Terjadi gangguan koneksi saat mengirim pesan. Silakan coba lagi.', true);
            } finally {
                isSubmitting = false;
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Kirim pesan';
                }
            }
        });
    })();
</script>
@endpush