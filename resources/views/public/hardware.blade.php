@extends('layouts.public')

@section('title', 'Katalog Hardware — ' . $setting->company_name)

@section('content')
<section class="bg-slate-950 py-14 text-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold uppercase tracking-widest text-emerald-400">Enterprise &amp; Commercial Hardware</span>
        <h1 class="mt-2 text-3xl font-extrabold sm:text-4xl">Katalog Penjualan Hardware</h1>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-300">
            Perangkat keras original bergaransi resmi dengan opsi layanan instalasi, konfigurasi, dan integrasi langsung ke sistem Anda.
        </p>

        <form method="GET" action="{{ route('hardware.index') }}" class="mt-7 flex flex-col gap-3 sm:flex-row sm:items-center">
            @if ($selectedCategory !== '')
                <input type="hidden" name="category" value="{{ $selectedCategory }}">
            @endif
            <div class="relative flex-1 max-w-md">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari server, router, kasir POS, brand, atau SKU..."
                    class="w-full rounded-xl border border-slate-700 bg-slate-900 px-4 py-2.5 text-sm text-white placeholder-slate-400 focus:border-sky-500 focus:outline-none">
            </div>
            <button type="submit" class="rounded-xl bg-sky-500 px-5 py-2.5 text-sm font-bold text-white hover:bg-sky-400 transition cursor-pointer">
                Cari Produk
            </button>
            @if ($search !== '' || $selectedCategory !== '')
                <a href="{{ route('hardware.index') }}" class="text-xs font-semibold text-slate-300 hover:text-white">Reset Filter</a>
            @endif
        </form>

        @if ($categories->isNotEmpty())
            <div class="mt-5 flex flex-wrap gap-2">
                <a href="{{ route('hardware.index', array_filter(['q' => $search])) }}" class="rounded-xl px-4 py-2 text-xs font-semibold {{ $selectedCategory === '' ? 'bg-emerald-500 text-white' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }} transition">
                    Semua Kategori
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('hardware.index', array_filter(['category' => $cat, 'q' => $search])) }}" class="rounded-xl px-4 py-2 text-xs font-semibold {{ $selectedCategory === $cat ? 'bg-emerald-500 text-white' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }} transition">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($hardwares as $hw)
                <article class="group flex flex-col justify-between overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm hover:border-sky-300 hover:shadow-md transition">
                    <div>
                        <div class="relative h-52 bg-slate-100 overflow-hidden">
                            @if ($hw->image_path)
                                <img src="{{ asset('storage/' . $hw->image_path) }}" alt="{{ $hw->name }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <div class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400">
                                    <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" />
                                    </svg>
                                    <span class="mt-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">{{ $hw->category }}</span>
                                </div>
                            @endif
                            <span class="absolute top-3 left-3 rounded-lg bg-slate-900/85 px-2.5 py-1 text-[11px] font-semibold text-white">
                                {{ $hw->category }}
                            </span>
                            <span class="absolute top-3 right-3 rounded-lg px-2.5 py-1 text-[11px] font-bold {{ $hw->stock_status === 'in_stock' ? 'bg-emerald-500 text-white' : ($hw->stock_status === 'pre_order' ? 'bg-amber-400 text-slate-900' : 'bg-rose-500 text-white') }}">
                                {{ $hw->stockLabel() }}
                            </span>
                        </div>

                        <div class="p-5">
                            <div class="flex items-center justify-between text-xs text-slate-500">
                                <span class="font-semibold text-slate-700">{{ $hw->brand ?? 'Original' }}</span>
                                @if ($hw->sku)
                                    <span class="font-mono text-[11px]">{{ $hw->sku }}</span>
                                @endif
                            </div>
                            <h2 class="mt-1.5 text-lg font-bold text-slate-900 group-hover:text-sky-600 transition">
                                <a href="{{ route('hardware.show', $hw->slug) }}">{{ $hw->name }}</a>
                            </h2>
                            <p class="mt-2 text-xs leading-relaxed text-slate-600 line-clamp-3">{{ $hw->short_description }}</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50/70 px-5 py-4">
                        <div>
                            <div class="text-[11px] text-slate-500">Harga</div>
                            <div class="text-base font-extrabold text-slate-900">{{ $hw->formattedPrice() }}</div>
                        </div>
                        <a href="{{ route('hardware.show', $hw->slug) }}" class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-bold text-white hover:bg-sky-600 transition">
                            Lihat Detail
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-3 rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center text-sm text-slate-500">
                    Produk hardware tidak ditemukan.
                </div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $hardwares->links() }}
        </div>
    </div>
</section>
@endsection
