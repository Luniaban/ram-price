<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'RAM Prince — Estimasi Harga RAM Berbasis Data' }}</title>
    <meta name="description" content="Platform Machine Learning untuk analisis pasar RAM komputer dan estimasi harga perangkat keras berbasis Random Forest Regressor.">

    <!-- Google Fonts: Space Grotesk (utama, seperti desain Positivus) & JetBrains Mono (angka tabel) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        // Palet Positivus: hitam #191A23, lime #B9FF66, abu #F3F3F3
                        brand: '#B9FF66',
                        ink: {
                            900: '#191A23',
                            700: '#3B3C47',
                            600: '#4A4B56',
                            500: '#5B5C66',
                            400: '#6F707A',
                        },
                        surface: {
                            base: '#FFFFFF',
                            subtle: '#F3F3F3',
                            muted: '#E9E9E9',
                            border: '#191A23',
                        },
                    },
                    fontFamily: {
                        heading: ['"Space Grotesk"', 'system-ui', 'sans-serif'],
                        sans: ['"Space Grotesk"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    borderRadius: {
                        '2xl': '30px',
                        '3xl': '45px',
                    },
                    // Bayangan "keras" khas Positivus: offset bawah tanpa blur
                    boxShadow: {
                        'xs': '0 2px 0 0 #191A23',
                        'soft': '0 5px 0 0 #191A23',
                        'card': '0 5px 0 0 #191A23',
                        'pill': '0 3px 0 0 #191A23',
                        // Bayangan hijau: tepi keras hitam + cahaya lime di bawah kartu
                        'glow': '0 5px 0 0 #191A23, 0 18px 36px -12px rgba(120, 200, 20, 0.6)',
                    }
                }
            }
        }
    </script>

    <!-- Vite Bundled CSS & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="bg-white text-ink-900 min-h-screen flex flex-col antialiased selection:bg-brand selection:text-ink-900">

    <!-- Navigasi -->
    @include('layouts.navbar')

    <!-- Konten Utama -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('layouts.footer')

    @stack('scripts')
</body>

</html>