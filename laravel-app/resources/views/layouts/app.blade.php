<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'RAM Prince V1.1 | Retro-Futuristic RAM Price Intelligence' }}</title>
    <meta name="description" content="Platform Machine Learning untuk analisis pasar RAM komputer dan estimasi harga perangkat keras berbasis Random Forest Regressor 300 estimators dengan antarmuka Retro-Futurism modern.">

    <!-- Google Fonts: Orbitron, Space Grotesk, Inter, & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&family=Orbitron:wght@500;600;700;800;900&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Chart.js for Data Visualizations -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Tailwind CSS (Configured for Premium Retro-Futurism) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        // Official Retro-Futurism Palette
                        rf: {
                            bg: '#080B18',          // Primary Dark Space Background
                            bgSec: '#0D1426',       // Secondary Dark Deep Navy
                            surface: '#111B31',     // Standard Surface
                            elevated: '#17233B',    // Elevated Card Surface
                            cyan: '#00E5FF',        // Core Neon Cyan Brand
                            blue: '#3478FF',        // Electric Blue Accent
                            purple: '#A855F7',      // Neon Purple Accent
                            magenta: '#FF3CAC',     // Neon Magenta Highlight
                            text: '#F4F7FF',        // Primary High-Contrast Text
                            textSec: '#9BA8C7',     // Secondary Informative Text
                            muted: '#64748B',       // Muted Meta Text
                            success: '#22C55E',     // Empirical Success
                            warning: '#F59E0B',     // Domain Warning
                            error: '#EF4444',       // System / Validation Error
                        },
                        // Backward compatibility mappings
                        brand: {
                            dark: '#080B18',
                            teal: '#00E5FF',
                            lightTeal: '#3478FF',
                            accent: '#3478FF',
                            bg: '#080B18',
                            surface: '#111B31',
                            text: '#F4F7FF',
                            muted: '#9BA8C7',
                            border: '#17233B',
                        }
                    },
                    fontFamily: {
                        heading: ['"Orbitron"', '"Space Grotesk"', 'sans-serif'],
                        space: ['"Space Grotesk"', 'sans-serif'],
                        sans: ['"Inter"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    boxShadow: {
                        'neon-cyan': '0 0 15px rgba(0, 229, 255, 0.35), 0 0 3px rgba(0, 229, 255, 0.5)',
                        'neon-cyan-lg': '0 0 25px rgba(0, 229, 255, 0.45), 0 0 5px rgba(0, 229, 255, 0.7)',
                        'neon-blue': '0 0 15px rgba(52, 120, 255, 0.35), 0 0 3px rgba(52, 120, 255, 0.5)',
                        'neon-purple': '0 0 15px rgba(168, 85, 247, 0.35), 0 0 3px rgba(168, 85, 247, 0.5)',
                        'cyber-card': '0 8px 24px -4px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.06)',
                        'cyber-glow': '0 8px 30px -4px rgba(0, 229, 255, 0.15), 0 0 0 1px rgba(0, 229, 255, 0.35)',
                    }
                }
            }
        }
    </script>

    <style>
        :root {
            --rf-bg: #080B18;
            --rf-bg-sec: #0D1426;
            --rf-surface: #111B31;
            --rf-elevated: #17233B;
            --rf-cyan: #00E5FF;
            --rf-blue: #3478FF;
            --rf-purple: #A855F7;
            --rf-magenta: #FF3CAC;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #080B18;
            color: #F4F7FF;
            overflow-x: hidden;
        }

        /* Subtle Retro-Futuristic Digital Grid Background */
        .cyber-grid {
            background-image: 
                linear-gradient(to right, rgba(0, 229, 255, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(0, 229, 255, 0.04) 1px, transparent 1px);
            background-size: 36px 36px;
        }

        /* Scanline Overlay Effect (Controlled & Non-intrusive) */
        .scanlines {
            position: relative;
        }
        .scanlines::before {
            content: " ";
            display: block;
            position: absolute;
            top: 0; left: 0; bottom: 0; right: 0;
            background: linear-gradient(rgba(18, 16, 16, 0) 50%, rgba(0, 0, 0, 0.25) 50%);
            background-size: 100% 4px;
            z-index: 1;
            pointer-events: none;
            opacity: 0.35;
        }

        /* Subtle Glow Typography */
        .glow-cyan {
            text-shadow: 0 0 12px rgba(0, 229, 255, 0.6);
        }
        .glow-blue {
            text-shadow: 0 0 12px rgba(52, 120, 255, 0.6);
        }

        /* Chrome & Metallic Accents */
        .chrome-text {
            background: linear-gradient(180deg, #FFFFFF 0%, #E2E8F0 45%, #94A3B8 55%, #CBD5E1 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .cyber-border {
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: linear-gradient(135deg, rgba(17, 27, 49, 0.85) 0%, rgba(13, 20, 38, 0.95) 100%);
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.5), inset 0 0 0 1px rgba(255, 255, 255, 0.04);
        }

        .cyber-border:hover {
            border-color: rgba(0, 229, 255, 0.35);
            box-shadow: 0 8px 30px -4px rgba(0, 229, 255, 0.15), inset 0 0 0 1px rgba(0, 229, 255, 0.2);
        }

        /* Interactive Focus Outlines (WCAG AA Compliant) */
        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible {
            outline: 2px solid #00E5FF;
            outline-offset: 2px;
        }

        /* Retro-Futuristic Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #080B18;
            border-left: 1px solid #111B31;
        }
        ::-webkit-scrollbar-thumb {
            background: #17233B;
            border: 1px solid rgba(0, 229, 255, 0.2);
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #00E5FF;
            box-shadow: 0 0 8px rgba(0, 229, 255, 0.8);
        }

        /* Respect Accessibility Reduced Motion */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>

    @stack('styles')
</head>
<body class="bg-rf-bg text-rf-text min-h-screen flex flex-col antialiased selection:bg-rf-cyan selection:text-rf-bg cyber-grid relative">

    <!-- Ambient Retro-Futuristic Glow Gradients (Subtle & Restrained) -->
    <div class="fixed top-0 left-1/4 -z-10 w-96 h-96 bg-rf-cyan/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="fixed top-1/3 right-10 -z-10 w-96 h-96 bg-rf-blue/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="fixed bottom-10 left-1/3 -z-10 w-96 h-96 bg-rf-purple/5 rounded-full blur-3xl pointer-events-none"></div>

    <!-- Global Navigation Bar -->
    @include('layouts.navbar')

    <!-- Main Content Area -->
    <main class="flex-grow relative z-10">
        @yield('content')
    </main>

    <!-- Global Footer -->
    @include('layouts.footer')

    <!-- Global Chart.js Retro-Futurism Defaults -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.Chart) {
                Chart.defaults.color = '#9BA8C7';
                Chart.defaults.borderColor = 'rgba(23, 35, 59, 0.7)';
                Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
                Chart.defaults.plugins.tooltip.backgroundColor = 'rgba(13, 20, 38, 0.95)';
                Chart.defaults.plugins.tooltip.titleColor = '#00E5FF';
                Chart.defaults.plugins.tooltip.bodyColor = '#F4F7FF';
                Chart.defaults.plugins.tooltip.borderColor = 'rgba(0, 229, 255, 0.3)';
                Chart.defaults.plugins.tooltip.borderWidth = 1;
                Chart.defaults.plugins.tooltip.padding = 10;
                Chart.defaults.plugins.tooltip.cornerRadius = 6;
            }

            // Mobile menu toggle
            const mobileBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            if (mobileBtn && mobileMenu) {
                mobileBtn.addEventListener('click', function () {
                    const isExpanded = mobileBtn.getAttribute('aria-expanded') === 'true';
                    mobileBtn.setAttribute('aria-expanded', !isExpanded);
                    mobileMenu.classList.toggle('hidden');
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
