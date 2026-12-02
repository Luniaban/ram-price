@extends('admin.layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <section class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 space-y-6">
        <div class="flex items-center gap-4 pb-5 border-b border-gray-100">
            <div class="w-14 h-14 rounded-2xl bg-ink-900 text-brand text-lg font-bold flex items-center justify-center shrink-0">
                {{ $admin->initials }}
            </div>
            <div>
                <h2 class="text-lg font-bold text-ink-900">{{ $admin->name }}</h2>
                <p class="text-xs font-mono text-ink-500">{{ $admin->email }}</p>
            </div>
        </div>

        @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-800 space-y-1">
            @foreach ($errors->all() as $error)
            <p class="font-medium">{{ $error }}</p>
            @endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-4">
            @csrf
            @method('PATCH')

            <div class="space-y-1.5">
                <label for="p-name" class="block text-xs font-semibold text-ink-700">Nama Lengkap</label>
                <input id="p-name" type="text" name="name" value="{{ old('name', $admin->name) }}" required
                    class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:border-ink-900 focus:outline-none">
            </div>

            <div class="space-y-1.5">
                <label for="p-email" class="block text-xs font-semibold text-ink-700">Email Administrator</label>
                <input id="p-email" type="email" name="email" value="{{ old('email', $admin->email) }}" required
                    class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:border-ink-900 focus:outline-none">
            </div>

            <div class="pt-4 border-t border-gray-100 space-y-4">
                <span class="block text-xs font-bold text-ink-900 uppercase tracking-wider">Ubah Password (Opsional)</span>

                <div class="space-y-1.5">
                    <label for="p-current" class="block text-xs font-semibold text-ink-700">Password Saat Ini</label>
                    <input id="p-current" type="password" name="current_password" autocomplete="current-password"
                        class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:border-ink-900 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="p-new" class="block text-xs font-semibold text-ink-700">Password Baru</label>
                        <input id="p-new" type="password" name="new_password" autocomplete="new-password"
                            class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:border-ink-900 focus:outline-none">
                    </div>
                    <div class="space-y-1.5">
                        <label for="p-confirm" class="block text-xs font-semibold text-ink-700">Konfirmasi Password Baru</label>
                        <input id="p-confirm" type="password" name="new_password_confirmation" autocomplete="new-password"
                            class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:border-ink-900 focus:outline-none">
                    </div>
                </div>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit"
                    class="admin-btn rounded-xl bg-ink-900 text-white px-6 py-3 text-sm font-semibold hover:bg-gray-800">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </section>
</div>
@endsection
