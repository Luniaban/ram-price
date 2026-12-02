@extends('admin.layouts.app')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">
    <!-- Header & Search -->
    <section class="bg-white rounded-2xl border border-gray-200 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-ink-900">Testimoni Terpublikasi</h2>
            <p class="text-xs text-ink-500 mt-0.5">Menampilkan masukan bertipe <strong>Beri Masukan</strong> yang telah disetujui dan tampil di beranda publik.</p>
        </div>

        <form method="GET" action="{{ route('admin.testimonials.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau isi testimoni..."
                class="w-full sm:w-64 rounded-xl border border-gray-300 px-3.5 py-2 text-sm focus:border-ink-900 focus:outline-none">
            <button type="submit" class="admin-btn rounded-xl bg-ink-900 text-white px-4 py-2 text-sm font-semibold hover:bg-gray-800">
                Cari
            </button>
        </form>
    </section>

    <!-- Testimonials Grid -->
    <section class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse ($testimonials as $item)
        <article class="admin-card bg-white rounded-2xl border border-gray-200 p-6 flex flex-col justify-between space-y-5">
            <div class="space-y-3">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold text-ink-900">{{ $item->name }}</h3>
                        <span class="text-[11px] font-mono text-ink-400">
                            Dipublikasikan {{ ($item->reviewed_at ?? $item->created_at)?->format('d M Y') }}
                        </span>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Live di Beranda
                    </span>
                </div>

                <blockquote class="text-sm text-ink-700 leading-relaxed bg-slate-50 rounded-xl p-4 border border-gray-100">
                    “{{ $item->message }}”
                </blockquote>
            </div>

            <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                <span class="text-[11px] text-ink-400">
                    Disetujui oleh: {{ $item->reviewer?->name ?? 'Admin' }}
                </span>

                <div class="flex items-center gap-2">
                    <form method="POST" action="{{ route('admin.testimonials.hide', $item) }}"
                        data-confirm="Sembunyikan testimoni dari {{ $item->name }} dari beranda publik? Data tetap tersimpan sebagai Rejected."
                        data-confirm-title="Sembunyikan Testimoni"
                        data-confirm-action="Sembunyikan">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            class="admin-btn px-3 py-1.5 rounded-lg border border-gray-200 text-xs font-semibold text-ink-700 hover:bg-amber-50 hover:text-amber-800 hover:border-amber-200">
                            Sembunyikan
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.testimonials.destroy', $item) }}"
                        data-confirm="Hapus permanen testimoni dari {{ $item->name }}?"
                        data-confirm-title="Hapus Testimoni"
                        data-confirm-action="Hapus"
                        data-confirm-tone="danger">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="admin-btn px-3 py-1.5 rounded-lg bg-red-50 text-red-700 border border-red-200 text-xs font-semibold hover:bg-red-600 hover:text-white">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </article>
        @empty
        <div class="md:col-span-2 bg-white rounded-2xl border border-gray-200 p-12 text-center space-y-2">
            <p class="text-sm font-semibold text-ink-900">Belum ada testimoni yang dipublikasikan.</p>
            <p class="text-xs text-ink-500">Setujui masukan bertipe <strong>Beri Masukan</strong> di menu Feedback untuk menampilkannya di beranda publik.</p>
        </div>
        @endforelse
    </section>

    @if ($testimonials->hasPages())
    <div>
        {{ $testimonials->links() }}
    </div>
    @endif
</div>
@endsection
