<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'RAM Price Intelligence | Machine Learning Portfolio' }}</title>
    <meta name="description" content="Platform Machine Learning portofolio interaktif untuk analisis pasar RAM dan estimasi harga perangkat keras berbasis Random Forest Regressor.">

    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Chart.js for Data Visualizations -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Tailwind CSS (CDN Configured for PRD Theme) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            dark: '#062A2C',      // Primary Dark Teal
                            teal: '#257D7D',      // Secondary Teal
                            lightTeal: '#3EA8A8', // Accent Teal
                            bg: '#F3F6F6',        // Clean Background
                            surface: '#FFFFFF',   // Card Surface
                            text: '#182B2C',      // High-contrast Text
                            muted: '#718181',     // Subdued Text
                            border: '#E2E8F0',    // Subtle Borders
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    boxShadow: {
                        'soft': '0 4px 20px -2px rgba(6, 42, 44, 0.06)',
                        'card': '0 10px 30px -4px rgba(6, 42, 44, 0.08)',
                        'glow': '0 0 25px rgba(37, 125, 125, 0.25)',
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F3F6F6;
            color: #182B2C;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #F3F6F6;
        }
        ::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #257D7D;
        }
    </style>

    @stack('styles')
</head>
<body class="bg-brand-bg text-brand-text min-h-screen flex flex-col antialiased selection:bg-brand-teal selection:text-white">

    <!-- Global Navigation Bar -->
    @include('layouts.navbar')

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Global Footer -->
    @include('layouts.footer')

    <!-- Global Scripts -->
    <script>
        // Mobile navigation toggle
        document.addEventListener('DOMContentLoaded', function () {
            const mobileBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            if (mobileBtn && mobileMenu) {
                mobileBtn.addEventListener('click', function () {
                    mobileMenu.classList.toggle('hidden');
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>

