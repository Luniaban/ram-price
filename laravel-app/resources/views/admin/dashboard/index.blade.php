@extends('admin.layouts.app')

@section('content')
<div class="space-y-8 max-w-7xl mx-auto">
    <!-- 1. Dynamic Database Statistics -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="admin-card bg-white rounded-2xl border border-gray-200 p-5">
            <span class="text-xs font-medium text-ink-500">Total Feedback</span>
            <span class="block text-3xl font-bold text-ink-900 mt-1.5 font-mono">{{ $stats['total'] }}</span>
            <span class="block text-[11px] text-ink-400 mt-1">Semua masukan tersimpan</span>
        </div>

        <div class="admin-card bg-amber-50/70 rounded-2xl border border-amber-200 p-5">
            <span class="text-xs font-semibold text-amber-800">Pending Review</span>
            <span class="block text-3xl font-bold text-amber-900 mt-1.5 font-mono">{{ $stats['pending'] }}</span>
            <span class="block text-[11px] text-amber-700 mt-1">Menunggu moderasi admin</span>
        </div>

        <div class="admin-card bg-white rounded-2xl border border-gray-200 p-5">
            <span class="text-xs font-medium text-ink-500">Approved</span>
            <span class="block text-3xl font-bold text-emerald-700 mt-1.5 font-mono">{{ $stats['approved'] }}</span>
            <span class="block text-[11px] text-ink-400 mt-1">Total pesan disetujui</span>
        </div>

        <div class="admin-card bg-white rounded-2xl border border-gray-200 p-5">
            <span class="text-xs font-medium text-ink-500">Rejected</span>
            <span class="block text-3xl font-bold text-red-600 mt-1.5 font-mono">{{ $stats['rejected'] }}</span>
            <span class="block text-[11px] text-ink-400 mt-1">Disembunyikan / ditolak</span>
        </div>

        <div class="admin-card bg-ink-900 text-white rounded-2xl border border-ink-900 p-5">
            <span class="text-xs font-medium text-brand">Published Testimonials</span>
            <span class="block text-3xl font-bold text-white mt-1.5 font-mono">{{ $stats['published_testimonials'] }}</span>
            <span class="block text-[11px] text-white/70 mt-1">Aktif tampil di beranda</span>
        </div>
    </section>

    <!-- 2. Recent Feedback & Moderation Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Recent Feedback Table -->
        <section class="lg:col-span-8 bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-ink-900">Masukan Terbaru</h2>
                    <p class="text-xs text-ink-500 mt-0.5">Daftar pesan pengunjung dari formulir Hubungi Kami.</p>
                </div>
                <a href="{{ route('admin.feedbacks.index') }}"
                    class="text-xs font-semibold text-ink-900 bg-brand px-3.5 py-2 rounded-xl hover:opacity-90 transition-opacity shrink-0">
                    Lihat Semua
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-ink-500 font-semibold border-b border-gray-200">
                        <tr>
                            <th class="px-5 py-3">Pengirim</th>
                            <th class="px-5 py-3">Jenis</th>
                            <th class="px-5 py-3">Ringkasan Pesan</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($recentFeedbacks as $fb)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-3.5">
                                <span class="font-semibold text-ink-900 block">{{ $fb->name }}</span>
                                <span class="text-[11px] text-ink-400">{{ $fb->email }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-medium {{ $fb->type === 'masukan' ? 'bg-slate-100 text-ink-900' : 'bg-gray-100 text-ink-600' }}">
                                    {{ $fb->type_label }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 max-w-[220px] truncate text-ink-600">
                                {{ \Illuminate\Support\Str::limit($fb->message, 55) }}
                            </td>
                            <td class="px-5 py-3.5">
                                @if ($fb->status === 'approved')
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Approved</span>
                                @elseif ($fb->status === 'rejected')
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-red-50 text-red-700 border border-red-200">Rejected</span>
                                @else
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">Pending</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 font-mono text-[11px] text-ink-500 whitespace-nowrap">
                                {{ $fb->created_at?->format('d M Y') }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('admin.feedbacks.show', $fb) }}"
                                    class="inline-flex items-center px-3 py-1.5 rounded-lg border border-gray-200 text-ink-700 hover:bg-ink-900 hover:text-white font-medium transition-colors">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-ink-500">
                                Belum ada masukan pengguna yang tercatat di database.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Recent Moderation Activity -->
        <section class="lg:col-span-4 bg-white rounded-2xl border border-gray-200 p-6 space-y-5">
            <div>
                <h2 class="text-base font-bold text-ink-900">Aktivitas Moderasi</h2>
                <p class="text-xs text-ink-500 mt-0.5">Riwayat tindakan terbaru administrator.</p>
            </div>

            <div class="space-y-4">
                @forelse ($recentActivities as $act)
                <div class="flex items-start gap-3 pb-4 border-b border-gray-100 last:border-b-0 last:pb-0">
                    <span class="w-2.5 h-2.5 rounded-full mt-1.5 shrink-0 {{ $act->status === 'approved' ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs text-ink-800 leading-relaxed">
                            <strong class="font-semibold">{{ $act->reviewer?->name ?? 'Admin' }}</strong>
                            {{ $act->status === 'approved' ? 'menyetujui' : 'menolak' }} pesan dari
                            <strong class="font-semibold">{{ $act->name }}</strong>.
                        </p>
                        <span class="block text-[11px] font-mono text-ink-400 mt-1">
                            {{ $act->reviewed_at?->diffForHumans() }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="py-8 text-center text-xs text-ink-400">
                    Belum ada aktivitas moderasi yang tercatat.
                </div>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
