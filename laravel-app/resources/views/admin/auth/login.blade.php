<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator — RAM Price Intelligence</title>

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
                        ink: { 900: '#191A23', 700: '#3B3C47', 600: '#4A4B56', 500: '#5B5C66', 400: '#6F707A' },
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

<body class="bg-slate-50 text-ink-900 min-h-screen flex items-center justify-center p-4 antialiased">
    <div class="w-full max-w-md space-y-6 admin-page-enter">
        <!-- Brand Header -->
        <div class="text-center space-y-2">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-ink-900 text-brand shadow-sm">
                <svg class="w-6 h-6" viewBox="-32 -32 64 64" aria-hidden="true">
                    <path fill="currentColor" d="M0-30C3-10 10-3 30 0 10 3 3 10 0 30-3 10-10 3-30 0-10-3-3-10 0-30Z" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-ink-900">RAM Prince Admin</h1>
            <p class="text-sm text-ink-500">Masuk ke konsol moderasi masukan &amp; testimoni</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-3xl border border-gray-200 shadow-sm p-6 sm:p-8 space-y-5">
            @if (session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-800">
                {{ session('status') }}
            </div>
            @endif

            @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-800">
                {{ session('error') }}
            </div>
            @endif

            @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-800 space-y-1">
                @foreach ($errors->all() as $error)
                <p class="font-medium">{{ $error }}</p>
                @endforeach
            </div>
            @endif

            <form id="admin-login-form" method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
                @csrf

                <div class="space-y-1.5">
                    <label for="admin-email" class="block text-xs font-semibold text-ink-700">Email Administrator</label>
                    <input id="admin-email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                        placeholder="admin@ramprince.local"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-ink-900 focus:border-ink-900 focus:outline-none">
                </div>

                <div class="space-y-1.5">
                    <label for="admin-password" class="block text-xs font-semibold text-ink-700">Password</label>
                    <div class="relative">
                        <input id="admin-password" type="password" name="password" required autocomplete="current-password"
                            placeholder="••••••••"
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 pr-11 text-sm text-ink-900 focus:border-ink-900 focus:outline-none">
                        <button type="button" id="toggle-password-btn" aria-label="Tampilkan password"
                            class="absolute inset-y-0 right-0 px-3.5 flex items-center text-ink-400 hover:text-ink-900">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="inline-flex items-center gap-2 text-xs text-ink-600 cursor-pointer select-none">
                        <input type="checkbox" name="remember" value="1" class="rounded border-gray-300 accent-[#191A23]">
                        <span>Ingat sesi saya</span>
                    </label>
                </div>

                <button type="submit" id="admin-login-btn"
                    class="admin-btn w-full inline-flex items-center justify-center gap-2 rounded-xl bg-ink-900 text-white py-3.5 text-sm font-semibold hover:bg-gray-800 disabled:opacity-60">
                    <span>Masuk ke Dashboard</span>
                    <svg id="admin-login-spinner" class="hidden animate-spin h-4 w-4 text-brand" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                </button>
            </form>
        </div>

        <div class="text-center">
            <a href="{{ route('home') }}" class="text-xs font-medium text-ink-500 hover:text-ink-900 underline underline-offset-4">
                ← Kembali ke Website Publik
            </a>
        </div>
    </div>
</body>

</html>
