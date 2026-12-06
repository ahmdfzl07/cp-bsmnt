@extends('layouts.admin')

@section('page-title', 'Kelola Portofolio Proyek')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <p class="text-sm text-slate-600">Dokumentasikan proyek sistem, instalasi hardware, atau proyek gabungan yang telah diselesaikan.</p>
    <a href="{{ route('admin.portfolios.create') }}" class="rounded-xl bg-sky-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-sky-500 transition">
        + Tambah Portofolio
    </a>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-6 py-3.5">Proyek</th>
                    <th class="px-6 py-3.5">Klien &amp; Tahun</th>
                    <th class="px-6 py-3.5">Tipe</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($portfolios as $portfolio)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if ($portfolio->image_path)
                                    <img src="{{ asset('storage/' . $portfolio->image_path) }}" alt="{{ $portfolio->title }}" class="h-11 w-14 rounded-lg object-cover border border-slate-200">
                                @endif
                                <div>
                                    <div class="font-bold text-slate-900">{{ $portfolio->title }}</div>
                                    <div class="text-xs text-slate-500 line-clamp-1 max-w-md">{{ $portfolio->summary }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-xs">
                            <div class="font-semibold text-slate-800">{{ $portfolio->client_name ?: '-' }}</div>
                            <div class="text-slate-500">{{ $portfolio->completed_year ?: '-' }}</div>
                        </td>
                        <td class="px-6 py-4 text-xs font-semibold text-slate-700">{{ $portfolio->categoryLabel() }}</td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1.5">
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $portfolio->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $portfolio->is_active ? 'Aktif' : 'Draft' }}
                                </span>
                                @if ($portfolio->is_featured)
                                    <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-800">Unggulan</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right space-x-3 whitespace-nowrap">
                            <a href="{{ route('admin.portfolios.edit', $portfolio) }}" class="text-xs font-bold text-sky-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.portfolios.destroy', $portfolio) }}" class="inline" onsubmit="return confirm('Hapus portofolio ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-xs text-slate-500">Belum ada data portofolio.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $portfolios->links() }}
</div>
@endsection
