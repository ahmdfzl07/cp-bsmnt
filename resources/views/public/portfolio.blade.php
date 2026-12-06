@extends('layouts.public')

@section('title', 'Portofolio Proyek — ' . $setting->company_name)

@section('content')
<section class="bg-slate-950 py-14 text-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold uppercase tracking-widest text-sky-400">Rekam Jejak Klien</span>
        <h1 class="mt-2 text-3xl font-extrabold sm:text-4xl">Portofolio Proyek Sistem &amp; Hardware</h1>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-300">
            Implementasi nyata pengembangan perangkat lunak, pengadaan infrastruktur hardware, serta proyek integrasi keduanya.
        </p>

        <div class="mt-7 flex flex-wrap gap-2">
            <a href="{{ route('portfolio.index') }}" class="rounded-xl px-4 py-2 text-xs font-semibold {{ $selectedCategory === '' ? 'bg-sky-500 text-white' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }} transition">Semua</a>
            <a href="{{ route('portfolio.index', ['category' => 'system']) }}" class="rounded-xl px-4 py-2 text-xs font-semibold {{ $selectedCategory === 'system' ? 'bg-sky-500 text-white' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }} transition">Pembuatan Sistem</a>
            <a href="{{ route('portfolio.index', ['category' => 'hardware']) }}" class="rounded-xl px-4 py-2 text-xs font-semibold {{ $selectedCategory === 'hardware' ? 'bg-sky-500 text-white' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }} transition">Pengadaan Hardware</a>
            <a href="{{ route('portfolio.index', ['category' => 'hybrid']) }}" class="rounded-xl px-4 py-2 text-xs font-semibold {{ $selectedCategory === 'hybrid' ? 'bg-sky-500 text-white' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }} transition">Sistem + Hardware</a>
        </div>
    </div>
</section>

<section class="py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-8 md:grid-cols-2">
            @forelse ($portfolios as $item)
                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm flex flex-col">
                    @if ($item->image_path)
                        <div class="h-56 bg-slate-100 overflow-hidden">
                            <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}" class="h-full w-full object-cover">
                        </div>
                    @endif
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="rounded-lg bg-slate-900 px-2.5 py-1 font-semibold text-white">{{ $item->categoryLabel() }}</span>
                                @if ($item->completed_year)
                                    <span class="font-semibold text-slate-500">Tahun {{ $item->completed_year }}</span>
                                @endif
                            </div>
                            <h2 class="mt-3 text-xl font-bold text-slate-900">{{ $item->title }}</h2>
                            @if ($item->client_name)
                                <div class="mt-1 text-xs font-semibold text-sky-600">Klien: {{ $item->client_name }}</div>
                            @endif
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $item->description ?: $item->summary }}</p>
                        </div>

                        @if ($item->tech_stack)
                            <div class="mt-5 border-t border-slate-100 pt-4 font-mono text-xs text-slate-500">
                                Stack / Perangkat: {{ $item->tech_stack }}
                            </div>
                        @endif
                    </div>
                </article>
            @empty
                <div class="col-span-2 rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center text-sm text-slate-500">
                    Belum ada portofolio pada kategori ini.
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
