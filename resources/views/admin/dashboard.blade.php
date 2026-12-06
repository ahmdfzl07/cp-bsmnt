@extends('layouts.admin')

@section('page-title', 'Dashboard Admin')

@section('content')
<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Jasa Sistem</div>
        <div class="mt-2 flex items-baseline justify-between">
            <div class="text-3xl font-extrabold text-slate-900">{{ $stats['services'] }}</div>
            <span class="text-xs font-semibold text-emerald-600">{{ $stats['active_services'] }} aktif</span>
        </div>
        <a href="{{ route('admin.services.index') }}" class="mt-4 inline-block text-xs font-bold text-sky-600 hover:underline">Kelola Layanan &rarr;</a>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Produk Hardware</div>
        <div class="mt-2 flex items-baseline justify-between">
            <div class="text-3xl font-extrabold text-slate-900">{{ $stats['hardwares'] }}</div>
            <span class="text-xs font-semibold text-emerald-600">{{ $stats['active_hardwares'] }} aktif</span>
        </div>
        <a href="{{ route('admin.hardwares.index') }}" class="mt-4 inline-block text-xs font-bold text-sky-600 hover:underline">Kelola Hardware &rarr;</a>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Portofolio Proyek</div>
        <div class="mt-2 flex items-baseline justify-between">
            <div class="text-3xl font-extrabold text-slate-900">{{ $stats['portfolios'] }}</div>
            <span class="text-xs font-semibold text-slate-500">Studi kasus</span>
        </div>
        <a href="{{ route('admin.portfolios.index') }}" class="mt-4 inline-block text-xs font-bold text-sky-600 hover:underline">Kelola Portofolio &rarr;</a>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pesan Masuk</div>
        <div class="mt-2 flex items-baseline justify-between">
            <div class="text-3xl font-extrabold text-slate-900">{{ $stats['total_inquiries'] }}</div>
            <span class="text-xs font-bold {{ $stats['unread_inquiries'] > 0 ? 'text-rose-600' : 'text-slate-400' }}">
                {{ $stats['unread_inquiries'] }} belum dibaca
            </span>
        </div>
        <a href="{{ route('admin.inquiries.index') }}" class="mt-4 inline-block text-xs font-bold text-sky-600 hover:underline">Lihat Pesan &rarr;</a>
    </div>
</div>

<!-- Quick Actions -->
<div class="mt-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
    <h2 class="text-base font-bold text-slate-900">Aksi Cepat Upload &amp; Kelola Konten</h2>
    <p class="mt-1 text-xs text-slate-500">Tambah konten baru atau perbarui banner &amp; profil perusahaan secara instan.</p>

    <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <a href="{{ route('admin.settings.edit') }}" class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs font-bold text-slate-800 hover:border-sky-400 hover:bg-sky-50 transition">
            <span>Edit Profil &amp; Upload Banner</span>
            <span class="text-sky-600">&rarr;</span>
        </a>
        <a href="{{ route('admin.services.create') }}" class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs font-bold text-slate-800 hover:border-sky-400 hover:bg-sky-50 transition">
            <span>+ Tambah Jasa Sistem</span>
            <span class="text-sky-600">&rarr;</span>
        </a>
        <a href="{{ route('admin.hardwares.create') }}" class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs font-bold text-slate-800 hover:border-sky-400 hover:bg-sky-50 transition">
            <span>+ Tambah Produk Hardware</span>
            <span class="text-sky-600">&rarr;</span>
        </a>
        <a href="{{ route('admin.portfolios.create') }}" class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs font-bold text-slate-800 hover:border-sky-400 hover:bg-sky-50 transition">
            <span>+ Upload Portofolio Baru</span>
            <span class="text-sky-600">&rarr;</span>
        </a>
    </div>
</div>

<!-- Recent Inquiries -->
<div class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
        <h2 class="text-base font-bold text-slate-900">Permintaan Penawaran Terbaru</h2>
        <a href="{{ route('admin.inquiries.index') }}" class="text-xs font-bold text-sky-600 hover:underline">Semua Pesan</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-6 py-3">Pengirim</th>
                    <th class="px-6 py-3">Kebutuhan</th>
                    <th class="px-6 py-3">Subjek</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($recentInquiries as $inquiry)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-6 py-3.5">
                            <div class="font-semibold text-slate-900">{{ $inquiry->name }}</div>
                            <div class="text-xs text-slate-500">{{ $inquiry->company_name ?: $inquiry->email }}</div>
                        </td>
                        <td class="px-6 py-3.5 text-xs font-semibold text-slate-700">{{ $inquiry->interest_type }}</td>
                        <td class="px-6 py-3.5 text-xs text-slate-600">{{ $inquiry->subject }}</td>
                        <td class="px-6 py-3.5">
                            @if ($inquiry->is_read)
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-600">Dibaca</span>
                            @else
                                <span class="rounded-full bg-rose-100 px-2.5 py-0.5 text-[11px] font-bold text-rose-700">Baru</span>
                            @endif
                        </td>
                        <td class="px-6 py-3.5 text-right">
                            <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="text-xs font-bold text-sky-600 hover:underline">Buka</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-xs text-slate-500">Belum ada pesan masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
