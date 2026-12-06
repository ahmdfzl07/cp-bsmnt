@extends('layouts.public')

@section('title', $service->title . ' — ' . $setting->company_name)

@section('content')
<section class="bg-slate-950 py-12 text-white">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <a href="{{ route('services.index') }}" class="text-xs font-semibold text-sky-400 hover:underline">&larr; Semua Jasa Pembuatan Sistem</a>
        <div class="mt-4 flex flex-wrap items-center gap-3">
            <span class="rounded-lg bg-sky-500/20 px-3 py-1 text-xs font-bold text-sky-300">{{ $service->category }}</span>
            @if ($service->estimated_duration)
                <span class="text-xs text-slate-400">Estimasi Pengerjaan: {{ $service->estimated_duration }}</span>
            @endif
        </div>
        <h1 class="mt-3 text-3xl font-extrabold sm:text-4xl">{{ $service->title }}</h1>
        <p class="mt-3 text-base text-slate-300">{{ $service->short_description }}</p>
    </div>
</section>

<section class="py-12">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-12">
            <div class="lg:col-span-8 space-y-8">
                @if ($service->image_path)
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <img src="{{ asset('storage/' . $service->image_path) }}" alt="{{ $service->title }}" class="max-h-[420px] w-full object-cover">
                    </div>
                @endif

                <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
                    <h2 class="text-lg font-bold text-slate-900">Deskripsi Layanan</h2>
                    <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-600">
                        @foreach (preg_split('/\r\n|\r|\n/', $service->description ?: $service->short_description) as $para)
                            @if (trim($para) !== '')
                                <p>{{ $para }}</p>
                            @endif
                        @endforeach
                    </div>

                    @if (!empty($service->features))
                        <h3 class="mt-8 text-base font-bold text-slate-900">Fitur &amp; Cakupan Utama</h3>
                        <ul class="mt-4 grid gap-3 sm:grid-cols-2">
                            @foreach ($service->features as $feature)
                                <li class="flex items-start gap-2.5 rounded-xl border border-slate-100 bg-slate-50 p-3 text-xs font-medium text-slate-700">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-4 space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Estimasi Investasi</div>
                    <div class="mt-1 text-2xl font-extrabold text-slate-900">{{ $service->starting_price ?? 'Hubungi Kami' }}</div>
                    @if ($service->estimated_duration)
                        <div class="mt-2 text-xs text-slate-500">Durasi: {{ $service->estimated_duration }}</div>
                    @endif

                    <div class="mt-6 space-y-3">
                        <a href="{{ route('home') }}#kontak" class="block w-full rounded-xl bg-sky-600 px-4 py-3 text-center text-sm font-bold text-white hover:bg-sky-500 transition">
                            Konsultasi &amp; Minta Proposal
                        </a>
                        @if ($setting->whatsapp)
                            <a href="https://wa.me/{{ preg_replace('/\D/', '', $setting->whatsapp) }}?text={{ urlencode('Halo, saya tertarik konsultasi layanan: ' . $service->title) }}" target="_blank"
                                class="block w-full rounded-xl bg-emerald-500 px-4 py-3 text-center text-sm font-bold text-white hover:bg-emerald-400 transition">
                                Tanya via WhatsApp
                            </a>
                        @endif
                    </div>
                </div>

                @if ($otherServices->isNotEmpty())
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="text-sm font-bold text-slate-900">Layanan Lainnya</h3>
                        <div class="mt-4 space-y-3">
                            @foreach ($otherServices as $other)
                                <a href="{{ route('services.show', $other->slug) }}" class="block rounded-xl border border-slate-100 p-3 hover:border-sky-300 transition">
                                    <div class="text-xs font-bold text-sky-600">{{ $other->category }}</div>
                                    <div class="mt-0.5 text-sm font-semibold text-slate-900">{{ $other->title }}</div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
