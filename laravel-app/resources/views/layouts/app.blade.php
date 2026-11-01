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

    <!-- Tailwind CSS (CDN Configured for PRD Futuristic AI Theme) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            dark: '#062A2C',         // Primary Dark Petrol Teal
                            darkGlass: 'rgba(6, 42, 44, 0.85)',
                            teal: '#257D7D',         // Secondary Teal
                            lightTeal: '#3EA8A8',    // Interactive Teal Highlight
                            cyan: '#38BDF8',         // Futuristic AI Cyan Glow
                            emerald: '#10B981',      // Positive / Accuracy State
                            amber: '#F59E0B',        // Warning / High-Cap State
                            bg: '#F3F6F6',           // Clean Surface Base
                            surface: '#FFFFFF',      // Card Surface
                            text: '#182B2C',         // High-contrast Text
                            muted: '#64748B',        // Subdued Technical Text
                            border: '#E2E8F0',       // Crisp Neutral Borders
                            borderDark: 'rgba(255, 255, 255, 0.12)',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    boxShadow: {
                        'soft': '0 4px 20px -2px rgba(6, 42, 44, 0.06)',
                        'card': '0 10px 30px -4px rgba(6, 42, 44, 0.08)',
                        'glow': '0 0 35px -5px rgba(37, 125, 125, 0.35)',
                        'glow-cyan': '0 0 30px -4px rgba(56, 189, 248, 0.45)',
                        'glass': '0 8px 32px 0 rgba(6, 42, 44, 0.15)',
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'float-slow': 'float 9s ease-in-out infinite',
                        'pulse-glow': 'pulseGlow 3s ease-in-out infinite',
                        'scanline': 'scanline 2s linear infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-12px)' },
                        },
                        pulseGlow: {
                            '0%, 100%': { opacity: '0.6', transform: 'scale(1)' },
                            '50%': { opacity: '1', transform: 'scale(1.04)' },
                        },
                        scanline: {
                            '0%': { transform: 'translateY(-100%)' },
                            '100%': { transform: 'translateY(1000%)' },
                        }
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
            overflow-x: hidden;
        }

        /* Futuristic Glassmorphism Utilities */
        .glass-dark {
            background: rgba(6, 42, 44, 0.88);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.10);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(226, 232, 240, 0.9);
        }

        .glass-teal {
            background: rgba(37, 125, 125, 0.08);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(37, 125, 125, 0.20);
        }

        /* Subtle Technological Grid Pattern */
        .tech-grid-dark {
            background-size: 40px 40px;
            background-image: 
                linear-gradient(to right, rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
        }

        .tech-grid-light {
            background-size: 32px 32px;
            background-image: 
                linear-gradient(to right, rgba(6, 42, 44, 0.03) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(6, 42, 44, 0.03) 1px, transparent 1px);
        }

        /* Holographic laser scanline for AI prediction */
        .ai-scanner-beam {
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, transparent, #38BDF8, #257D7D, transparent);
            box-shadow: 0 0 15px #38BDF8, 0 0 30px #257D7D;
            animation: scanline 2.2s ease-in-out infinite alternate;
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

        /* Respect accessibility reduced motion */
        @media (prefers-reduced-motion: reduce) {
            .animate-float,
            .animate-float-slow,
            .animate-pulse-glow,
            .ai-scanner-beam {
                animation: none !important;
                transform: none !important;
            }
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

