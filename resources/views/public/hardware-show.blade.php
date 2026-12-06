@extends('layouts.public')

@section('title', $hardware->name . ' — ' . $setting->company_name)

@section('content')
<section class="bg-slate-950 py-10 text-white">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <a href="{{ route('hardware.index') }}" class="text-xs font-semibold text-sky-400 hover:underline">&larr; Kembali ke Katalog Hardware</a>
    </div>
</section>

<section class="py-12">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    @if ($hardware->image_path)
                        <img src="{{ asset('storage/' . $hardware->image_path) }}" alt="{{ $hardware->name }}" class="h-80 w-full object-cover sm:h-96">
                    @else
                        <div class="flex h-80 flex-col items-center justify-center bg-slate-100 text-slate-400">
                            <svg class="h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" />
                            </svg>
                            <span class="mt-2 text-xs font-semibold uppercase text-slate-500">{{ $hardware->category }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="flex flex-wrap items-center gap-2.5 text-xs">
                    <span class="rounded-lg bg-sky-50 px-3 py-1 font-bold text-sky-700">{{ $hardware->category }}</span>
                    @if ($hardware->brand)
                        <span class="rounded-lg bg-slate-100 px-3 py-1 font-semibold text-slate-700">{{ $hardware->brand }}</span>
                    @endif
                    @if ($hardware->sku)
                        <span class="font-mono text-slate-500">SKU: {{ $hardware->sku }}</span>
                    @endif
                    <span class="rounded-lg px-2.5 py-1 font-bold {{ $hardware->stock_status === 'in_stock' ? 'bg-emerald-100 text-emerald-700' : ($hardware->stock_status === 'pre_order' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-700') }}">
                        {{ $hardware->stockLabel() }}
                    </span>
                </div>

                <h1 class="mt-3 text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ $hardware->name }}</h1>
                <div class="mt-4 text-3xl font-extrabold text-sky-600">{{ $hardware->formattedPrice() }}</div>

                @if ($hardware->warranty)
                    <div class="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                        {{ $hardware->warranty }}
                    </div>
                @endif

                <p class="mt-5 text-sm leading-relaxed text-slate-600">
                    {{ $hardware->description ?: $hardware->short_description }}
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    @if ($setting->whatsapp)
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $setting->whatsapp) }}?text={{ urlencode('Halo, saya ingin memesan / menanyakan penawaran produk hardware: ' . $hardware->name . ' (' . ($hardware->sku ?? '-') . ')') }}"
                           target="_blank"
                           class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-6 py-3.5 text-sm font-bold text-white shadow-sm hover:bg-emerald-400 transition">
                            Pesan / Minta Penawaran via WhatsApp
                        </a>
                    @endif
                    <a href="{{ route('home') }}#kontak" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-6 py-3.5 text-sm font-bold text-white hover:bg-sky-600 transition">
                        Minta Penawaran Resmi (Email)
                    </a>
                </div>

                @if (!empty($hardware->specifications))
                    <div class="mt-10">
                        <h2 class="text-base font-bold text-slate-900">Spesifikasi Teknis</h2>
                        <div class="mt-3 overflow-hidden rounded-2xl border border-slate-200 bg-white">
                            <dl class="divide-y divide-slate-100 text-sm">
                                @foreach ($hardware->specifications as $specKey => $specVal)
                                    <div class="grid grid-cols-3 gap-4 px-5 py-3.5">
                                        <dt class="font-semibold text-slate-600">{{ $specKey }}</dt>
                                        <dd class="col-span-2 text-slate-900">{{ $specVal }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        @if ($relatedHardwares->isNotEmpty())
            <div class="mt-16 border-t border-slate-200 pt-12">
                <h2 class="text-xl font-bold text-slate-900">Produk Hardware Terkait</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-3">
                    @foreach ($relatedHardwares as $rel)
                        <a href="{{ route('hardware.show', $rel->slug) }}" class="rounded-2xl border border-slate-200 bg-white p-5 hover:border-sky-300 transition">
                            <div class="text-xs font-semibold text-sky-600">{{ $rel->brand ?? $rel->category }}</div>
                            <div class="mt-1 font-bold text-slate-900">{{ $rel->name }}</div>
                            <div class="mt-2 text-sm font-extrabold text-slate-800">{{ $rel->formattedPrice() }}</div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
