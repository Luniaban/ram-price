<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle ?? 'Admin Dashboard' }} — RAM Price Intelligence</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: '#B9FF66',
                        ink: {
                            900: '#191A23',
                            700: '#3B3C47',
                            600: '#4A4B56',
                            500: '#5B5C66',
                            400: '#6F707A',
                        },
                    },
                    fontFamily: {
                        sans: ['"Space Grotesk"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                },
            },
        };
    </script>

    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>

<body class="bg-slate-50 text-ink-900 min-h-screen flex antialiased">
    <!-- Mobile Backdrop -->
    <div id="admin-sidebar-backdrop" class="hidden fixed inset-0 bg-ink-900/40 backdrop-blur-xs z-40 lg:hidden"></div>

    <!-- Sidebar -->
    @include('admin.layouts.sidebar')

    <!-- Main Workspace -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen">
        @include('admin.layouts.navbar')

        <main class="flex-1 p-4 sm:p-6 lg:p-8 admin-page-enter">
            @if (session('success'))
            <div id="admin-toast" role="status"
                class="mb-6 flex items-center justify-between gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm text-emerald-900 shadow-sm transition-all duration-200">
                <div class="flex items-center gap-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
                <button type="button" id="admin-toast-close" aria-label="Tutup notifikasi"
                    class="text-emerald-700 hover:text-emerald-950 font-bold px-2">&times;</button>
            </div>
            @endif

            @if (session('error'))
            <div id="admin-toast" role="alert"
                class="mb-6 flex items-center justify-between gap-4 rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm text-red-900 shadow-sm transition-all duration-200">
                <div class="flex items-center gap-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-red-500 shrink-0"></span>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
                <button type="button" id="admin-toast-close" aria-label="Tutup notifikasi"
                    class="text-red-700 hover:text-red-950 font-bold px-2">&times;</button>
            </div>
            @endif

            @yield('content')
        </main>

        @include('admin.layouts.footer')
    </div>

    <!-- Shared Confirmation Modal -->
    <div id="admin-confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-ink-900/50 backdrop-blur-xs p-4" role="dialog" aria-modal="true" aria-labelledby="confirm-modal-title">
        <div class="w-full max-w-md rounded-2xl bg-white border border-gray-200 shadow-2xl p-6 space-y-4">
            <h3 id="confirm-modal-title" class="text-lg font-bold text-ink-900">Konfirmasi Tindakan</h3>
            <p id="confirm-modal-message" class="text-sm text-ink-600 leading-relaxed"></p>
            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" id="confirm-modal-cancel"
                    class="admin-btn px-4 py-2.5 rounded-xl text-sm font-medium border border-gray-200 text-ink-700 hover:bg-gray-50">
                    Batal
                </button>
                <button type="button" id="confirm-modal-submit"
                    class="admin-btn px-4 py-2.5 rounded-xl text-sm font-semibold bg-ink-900 text-white hover:bg-gray-800">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>
</body>

</html>
