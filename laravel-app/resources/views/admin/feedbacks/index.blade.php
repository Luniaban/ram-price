@extends('admin.layouts.app')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">
    <!-- Filter & Search Bar -->
    <section class="bg-white rounded-2xl border border-gray-200 p-5">
        <form method="GET" action="{{ route('admin.feedbacks.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
            <div class="lg:col-span-4 space-y-1">
                <label for="f-search" class="block text-xs font-semibold text-ink-600">Cari Pengirim / Pesan</label>
                <input id="f-search" type="text" name="search" value="{{ $filters['search'] }}"
                    placeholder="Nama, email, atau kata kunci..."
                    class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-ink-900 focus:outline-none">
            </div>

            <div class="lg:col-span-2 space-y-1">
                <label for="f-status" class="block text-xs font-semibold text-ink-600">Status</label>
                <select id="f-status" name="status"
                    class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm bg-white focus:border-ink-900 focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ $filters['status'] === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ $filters['status'] === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ $filters['status'] === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>

            <div class="lg:col-span-2 space-y-1">
                <label for="f-type" class="block text-xs font-semibold text-ink-600">Jenis Pesan</label>
                <select id="f-type" name="type"
                    class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm bg-white focus:border-ink-900 focus:outline-none">
                    <option value="">Semua Jenis</option>
                    <option value="masukan" {{ $filters['type'] === 'masukan' ? 'selected' : '' }}>Beri Masukan</option>
                    <option value="sapa" {{ $filters['type'] === 'sapa' ? 'selected' : '' }}>Sapa Kami</option>
                </select>
            </div>

            <div class="lg:col-span-2 space-y-1">
                <label for="f-sort" class="block text-xs font-semibold text-ink-600">Urutkan</label>
                <select id="f-sort" name="sort"
                    class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm bg-white focus:border-ink-900 focus:outline-none">
                    <option value="desc" {{ $filters['sort'] === 'desc' ? 'selected' : '' }}>Terbaru</option>
                    <option value="asc" {{ $filters['sort'] === 'asc' ? 'selected' : '' }}>Terlama</option>
                </select>
            </div>

            <div class="lg:col-span-2 flex items-center gap-2">
                <button type="submit"
                    class="admin-btn flex-1 rounded-xl bg-ink-900 text-white px-4 py-2.5 text-sm font-semibold hover:bg-gray-800">
                    Filter
                </button>
                <a href="{{ route('admin.feedbacks.index') }}"
                    class="admin-btn rounded-xl border border-gray-200 px-3 py-2.5 text-sm text-ink-600 hover:bg-gray-50">
                    Reset
                </a>
            </div>
        </form>
    </section>

    <!-- Feedbacks Table -->
    <section class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-ink-500 font-semibold border-b border-gray-200">
                    <tr>
                        <th class="px-5 py-3.5">Nama</th>
                        <th class="px-5 py-3.5">Email</th>
                        <th class="px-5 py-3.5">Jenis Pesan</th>
                        <th class="px-5 py-3.5">Pesan</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($feedbacks as $fb)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-5 py-4 font-semibold text-ink-900 whitespace-nowrap">{{ $fb->name }}</td>
                        <td class="px-5 py-4 text-ink-600 font-mono text-[11px]">{{ $fb->email ?? '-' }}</td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-medium {{ $fb->type === 'masukan' ? 'bg-brand/40 text-ink-900' : 'bg-gray-100 text-ink-600' }}">
                                {{ $fb->type_label }}
                            </span>
                        </td>
                        <td class="px-5 py-4 max-w-xs truncate text-ink-700">
                            {{ \Illuminate\Support\Str::limit($fb->message, 65) }}
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            @if ($fb->status === 'approved')
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Approved</span>
                            @elseif ($fb->status === 'rejected')
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-red-50 text-red-700 border border-red-200">Rejected</span>
                            @else
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">Pending</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 font-mono text-[11px] text-ink-500 whitespace-nowrap">
                            {{ $fb->created_at?->format('d M Y H:i') }}
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.feedbacks.show', $fb) }}"
                                    class="px-2.5 py-1.5 rounded-lg border border-gray-200 text-ink-700 hover:bg-ink-900 hover:text-white font-medium transition-colors">
                                    Detail
                                </a>
                                @if ($fb->status !== 'approved')
                                <form method="POST" action="{{ route('admin.feedbacks.approve', $fb) }}"
                                    data-confirm="Setujui masukan dari {{ $fb->name }}?"
                                    data-confirm-title="Setujui Masukan"
                                    data-confirm-action="Setujui">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="px-2.5 py-1.5 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 font-medium transition-colors">
                                        Approve
                                    </button>
                                </form>
                                @endif
                                @if ($fb->status !== 'rejected')
                                <form method="POST" action="{{ route('admin.feedbacks.reject', $fb) }}"
                                    data-confirm="Tolak masukan dari {{ $fb->name }}? Pesan ini tidak akan ditampilkan di website publik."
                                    data-confirm-title="Tolak Masukan"
                                    data-confirm-action="Tolak"
                                    data-confirm-tone="danger">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="px-2.5 py-1.5 rounded-lg bg-red-50 text-red-700 border border-red-200 hover:bg-red-600 hover:text-white font-medium transition-colors">
                                        Reject
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-ink-500">
                            Tidak ada masukan yang sesuai dengan filter saat ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($feedbacks->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $feedbacks->links() }}
        </div>
        @endif
    </section>
</div>
@endsection
