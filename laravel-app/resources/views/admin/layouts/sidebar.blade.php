@php
$navItems = [
    [
        'route' => 'admin.dashboard',
        'active' => request()->routeIs('admin.dashboard'),
        'label' => 'Dashboard',
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />',
    ],
    [
        'route' => 'admin.feedbacks.index',
        'active' => request()->routeIs('admin.feedbacks.*'),
        'label' => 'Feedback / Masukan',
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />',
    ],
    [
        'route' => 'admin.testimonials.index',
        'active' => request()->routeIs('admin.testimonials.*'),
        'label' => 'Testimoni',
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />',
    ],
    [
        'route' => 'admin.profile',
        'active' => request()->routeIs('admin.profile*'),
        'label' => 'Profile',
        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />',
    ],
];
@endphp

<aside id="admin-sidebar"
    class="fixed inset-y-0 left-0 z-50 w-64 bg-ink-900 text-white flex flex-col justify-between transition-all duration-200 -translate-x-full lg:translate-x-0 lg:static shrink-0">

    <div>
        <!-- Brand Header -->
        <div class="h-16 px-5 flex items-center justify-between border-b border-white/10">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 overflow-hidden">
                <span class="w-9 h-9 rounded-xl bg-brand text-ink-900 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="-32 -32 64 64" aria-hidden="true">
                        <path fill="currentColor" d="M0-30C3-10 10-3 30 0 10 3 3 10 0 30-3 10-10 3-30 0-10-3-3-10 0-30Z" />
                    </svg>
                </span>
                <div class="sidebar-brand-text truncate">
                    <span class="block text-sm font-bold tracking-tight text-white">RAM Prince</span>
                    <span class="block text-[11px] font-mono text-brand">Admin Console</span>
                </div>
            </a>

            <button type="button" id="admin-mobile-close" class="lg:hidden p-1.5 rounded-lg text-white/70 hover:text-white" aria-label="Tutup menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Navigation Links -->
        <nav class="p-3 space-y-1.5" aria-label="Navigasi Administrator">
            @foreach ($navItems as $item)
            <a href="{{ route($item['route']) }}" data-tooltip="{{ $item['label'] }}"
                class="sidebar-link relative flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-colors {{ $item['active'] ? 'bg-brand text-ink-900 font-semibold' : 'text-white/75 hover:text-white hover:bg-white/10' }}"
                @if ($item['active']) aria-current="page" @endif>
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    {!! $item['icon'] !!}
                </svg>
                <span class="sidebar-label truncate">{{ $item['label'] }}</span>
            </a>
            @endforeach
        </nav>
    </div>

    <!-- Bottom Actions -->
    <div class="p-3 border-t border-white/10 space-y-1.5">
        <a href="{{ route('home') }}" data-tooltip="Website Publik"
            class="sidebar-link relative flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-white/70 hover:text-white hover:bg-white/10 transition-colors">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
            </svg>
            <span class="sidebar-label truncate">Lihat Website Publik</span>
        </a>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" data-tooltip="Logout"
                class="sidebar-link relative w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-red-300 hover:text-white hover:bg-red-500/20 transition-colors">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span class="sidebar-label truncate">Logout</span>
            </button>
        </form>
    </div>
</aside>
