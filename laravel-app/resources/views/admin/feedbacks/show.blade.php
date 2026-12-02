@extends('admin.layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <a href="{{ route('admin.feedbacks.index') }}"
            class="inline-flex items-center gap-2 text-xs font-semibold text-ink-600 hover:text-ink-900">
            ← Kembali ke Daftar Feedback
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-gray-100">
            <div>
                <span class="text-xs font-mono text-ink-400">ID #{{ $feedback->id }} • {{ $feedback->type_label }}</span>
                <h2 class="text-xl font-bold text-ink-900 mt-1">{{ $feedback->name }}</h2>
                <p class="text-sm text-ink-500 font-mono">{{ $feedback->email ?? 'Tidak mencantumkan email' }}</p>
            </div>

            <div class="flex items-center gap-2">
                @if ($feedback->status === 'approved')
                <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Approved</span>
                @elseif ($feedback->status === 'rejected')
                <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200">Rejected</span>
                @else
                <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">Pending</span>
                @endif
            </div>
        </div>

        <div class="space-y-2">
            <span class="text-xs font-semibold text-ink-500 uppercase tracking-wider">Isi Pesan Lengkap</span>
            <div class="p-5 rounded-2xl bg-slate-50 border border-gray-200 text-sm text-ink-900 leading-relaxed whitespace-pre-line">
                {{ $feedback->message }}
            </div>
        </div>

        @if ($feedback->type === 'masukan')
        <div class="p-4 rounded-xl bg-brand/25 border border-ink-900/15 text-xs text-ink-800">
            <strong>Info Testimoni:</strong> Pesan ini bertipe <em>Beri Masukan</em>. Jika disetujui (<strong>Approved</strong>), pesan ini otomatis ditampilkan di section Testimoni beranda (tanpa menampilkan email pengirim).
        </div>
        @else
        <div class="p-4 rounded-xl bg-slate-100 border border-gray-200 text-xs text-ink-700">
            <strong>Info Pesan Sapaan:</strong> Pesan ini bertipe <em>Sapa Kami</em> dan disimpan sebagai pesan masuk biasa (tidak dipublikasikan ke carousel testimoni).
        </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 text-xs text-ink-500 border-t border-gray-100">
            <div>
                <span class="block font-semibold text-ink-700">Waktu Pengiriman</span>
                <span class="font-mono">{{ $feedback->created_at?->format('d M Y, H:i:s') }}</span>
            </div>
            <div>
                <span class="block font-semibold text-ink-700">Moderasi Terakhir</span>
                <span class="font-mono">
                    @if ($feedback->reviewed_at)
                        {{ $feedback->reviewed_at->format('d M Y, H:i') }} oleh {{ $feedback->reviewer?->name ?? 'Admin' }}
                    @else
                        Belum dimoderasi
                    @endif
                </span>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-gray-100">
            <div class="flex flex-wrap items-center gap-3">
                @if ($feedback->status !== 'approved')
                <form method="POST" action="{{ route('admin.feedbacks.approve', $feedback) }}"
                    data-confirm="Setujui masukan dari {{ $feedback->name }}?"
                    data-confirm-title="Setujui Masukan"
                    data-confirm-action="Setujui">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                        class="admin-btn px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700">
                        Approve
                    </button>
                </form>
                @endif

                @if ($feedback->status !== 'rejected')
                <form method="POST" action="{{ route('admin.feedbacks.reject', $feedback) }}"
                    data-confirm="Tolak masukan dari {{ $feedback->name }}?"
                    data-confirm-title="Tolak Masukan"
                    data-confirm-action="Tolak"
                    data-confirm-tone="danger">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                        class="admin-btn px-5 py-2.5 rounded-xl border border-red-200 bg-red-50 text-red-700 text-sm font-semibold hover:bg-red-600 hover:text-white">
                        Reject
                    </button>
                </form>
                @endif
            </div>

            <form method="POST" action="{{ route('admin.feedbacks.destroy', $feedback) }}"
                data-confirm="Hapus permanen masukan dari {{ $feedback->name }}? Tindakan ini tidak dapat dibatalkan."
                data-confirm-title="Hapus Masukan"
                data-confirm-action="Hapus Permanen"
                data-confirm-tone="danger">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="admin-btn px-4 py-2.5 rounded-xl text-xs font-semibold text-red-600 hover:bg-red-50">
                    Hapus Permanen
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
