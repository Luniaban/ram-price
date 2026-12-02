@php
$currentAdmin = auth('admin')->user();
@endphp

<header class="sticky top-0 z-30 h-16 bg-white/95 backdrop-blur border-b border-gray-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3 min-w-0">
        <!-- Mobile Sidebar Trigger -->
        <button type="button" id="admin-mobile-open"
            class="lg:hidden min-w-[40px] min-h-[40px] rounded-xl border border-gray-200 flex items-center justify-center text-ink-700 hover:bg-gray-50"
            aria-label="Buka sidebar">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <!-- Desktop Collapse Trigger -->
        <button type="button" id="admin-sidebar-collapse"
            class="hidden lg:flex min-w-[38px] min-h-[38px] rounded-xl border border-gray-200 items-center justify-center text-ink-600 hover:bg-gray-50"
            aria-label="Perkecil atau perlebar sidebar" aria-expanded="true">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h10M4 18h16" />
            </svg>
        </button>

        <div class="truncate">
            <span class="hidden sm:block text-[11px] font-mono text-ink-400 leading-none">RAM Price Intelligence</span>
            <h1 class="text-base sm:text-lg font-bold text-ink-900 truncate">{{ $pageTitle ?? 'Dashboard' }}</h1>
        </div>
    </div>

    <!-- Admin Profile Dropdown -->
    <div class="relative" id="admin-profile-wrapper">
        <button type="button" id="admin-profile-btn"
            class="flex items-center gap-2.5 rounded-xl border border-gray-200 bg-white px-3 py-1.5 hover:bg-gray-50 transition-colors"
            aria-haspopup="true" aria-expanded="false" aria-controls="admin-profile-menu">
            <span class="w-8 h-8 rounded-lg bg-ink-900 text-brand text-xs font-bold flex items-center justify-center shrink-0">
                {{ $currentAdmin?->initials ?? 'AD' }}
            </span>
            <div class="hidden sm:block text-left">
                <span class="block text-xs font-semibold text-ink-900 leading-tight">{{ $currentAdmin?->name ?? 'Administrator' }}</span>
                <span class="block text-[11px] text-ink-500 leading-tight">{{ $currentAdmin?->email ?? '' }}</span>
            </div>
            <svg class="w-4 h-4 text-ink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>

        <div id="admin-profile-menu" class="hidden absolute right-0 mt-2 w-56 rounded-2xl border border-gray-200 bg-white shadow-lg p-1.5 z-50">
            <div class="px-3 py-2 border-b border-gray-100 sm:hidden">
                <span class="block text-xs font-semibold text-ink-900">{{ $currentAdmin?->name }}</span>
                <span class="block text-[11px] text-ink-500 truncate">{{ $currentAdmin?->email }}</span>
            </div>
            <a href="{{ route('admin.profile') }}"
                class="block rounded-xl px-3 py-2 text-sm text-ink-700 hover:bg-gray-50 font-medium">
                Pengaturan Profil
            </a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit"
                    class="w-full text-left rounded-xl px-3 py-2 text-sm text-red-600 hover:bg-red-50 font-medium">
                    Logout
                </button>
            </form>
        </div>
    </div>
</header>
