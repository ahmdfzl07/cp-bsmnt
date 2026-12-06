@extends('layouts.admin')

@section('page-title', 'Kelola Katalog Hardware')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <p class="text-sm text-slate-600">Kelola produk hardware yang dijual (server, router, POS kasir, workstation, IoT) beserta foto &amp; harga.</p>
    <a href="{{ route('admin.hardwares.create') }}" class="rounded-xl bg-sky-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-sky-500 transition">
        + Tambah Produk Hardware
    </a>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-6 py-3.5">Produk</th>
                    <th class="px-6 py-3.5">Kategori &amp; Brand</th>
                    <th class="px-6 py-3.5">Harga</th>
                    <th class="px-6 py-3.5">Stok &amp; Status</th>
                    <th class="px-6 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($hardwares as $hw)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if ($hw->image_path)
                                    <img src="{{ asset('storage/' . $hw->image_path) }}" alt="{{ $hw->name }}" class="h-11 w-14 rounded-lg object-cover border border-slate-200">
                                @endif
                                <div>
                                    <div class="font-bold text-slate-900">{{ $hw->name }}</div>
                                    <div class="font-mono text-[11px] text-slate-500">{{ $hw->sku ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-xs">
                            <div class="font-semibold text-slate-800">{{ $hw->category }}</div>
                            <div class="text-slate-500">{{ $hw->brand ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 text-xs font-bold text-slate-900">{{ $hw->formattedPrice() }}</td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1.5">
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $hw->stock_status === 'in_stock' ? 'bg-emerald-100 text-emerald-700' : ($hw->stock_status === 'pre_order' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-700') }}">
                                    {{ $hw->stockLabel() }}
                                </span>
                                @if (! $hw->is_active)
                                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-500">Nonaktif</span>
                                @endif
                                @if ($hw->is_featured)
                                    <span class="rounded-full bg-sky-100 px-2.5 py-0.5 text-[11px] font-bold text-sky-700">Unggulan</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right space-x-3 whitespace-nowrap">
                            <a href="{{ route('admin.hardwares.edit', $hw) }}" class="text-xs font-bold text-sky-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.hardwares.destroy', $hw) }}" class="inline" onsubmit="return confirm('Hapus produk hardware ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-xs text-slate-500">Belum ada produk hardware.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $hardwares->links() }}
</div>
@endsection
