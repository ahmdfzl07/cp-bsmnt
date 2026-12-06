@extends('layouts.public')

@section('title', 'Jasa Pembuatan Sistem — ' . $setting->company_name)

@section('content')
<section class="bg-slate-950 py-14 text-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold uppercase tracking-widest text-sky-400">Software Engineering</span>
        <h1 class="mt-2 text-3xl font-extrabold sm:text-4xl">Jasa Pembuatan Sistem &amp; Aplikasi</h1>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-300">
            Kami membangun perangkat lunak kustom yang efisien, aman, dan siap diintegrasikan dengan perangkat keras operasional Anda.
        </p>

        @if ($categories->isNotEmpty())
            <div class="mt-7 flex flex-wrap gap-2">
                <a href="{{ route('services.index') }}" class="rounded-xl px-4 py-2 text-xs font-semibold {{ $selectedCategory === '' ? 'bg-sky-500 text-white' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }} transition">
                    Semua Kategori
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('services.index', ['category' => $cat]) }}" class="rounded-xl px-4 py-2 text-xs font-semibold {{ $selectedCategory === $cat ? 'bg-sky-500 text-white' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }} transition">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-8 md:grid-cols-2">
            @forelse ($services as $service)
                <article class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:border-sky-300 transition">
                    <div>
                        @if ($service->image_path)
                            <div class="mb-5 h-52 overflow-hidden rounded-xl bg-slate-100">
                                <img src="{{ asset('storage/' . $service->image_path) }}" alt="{{ $service->title }}" class="h-full w-full object-cover">
                            </div>
                        @endif
                        <div class="flex items-center justify-between gap-3">
                            <span class="rounded-lg bg-sky-50 px-3 py-1 text-xs font-bold text-sky-700">{{ $service->category }}</span>
                            @if ($service->starting_price)
                                <span class="text-xs font-bold text-slate-800">{{ $service->starting_price }}</span>
                            @endif
                        </div>
                        <h2 class="mt-3 text-xl font-bold text-slate-900">
                            <a href="{{ route('services.show', $service->slug) }}" class="hover:text-sky-600 transition">{{ $service->title }}</a>
                        </h2>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $service->short_description }}</p>

                        @if (!empty($service->features))
                            <ul class="mt-4 space-y-2 text-xs text-slate-600">
                                @foreach ($service->features as $feature)
                                    <li class="flex items-start gap-2">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4 text-xs">
                        <span class="text-slate-500">Estimasi: <strong class="text-slate-700">{{ $service->estimated_duration ?? 'Menyesuaikan' }}</strong></span>
                        <a href="{{ route('services.show', $service->slug) }}" class="rounded-xl bg-slate-900 px-4 py-2 font-bold text-white hover:bg-sky-600 transition">
                            Lihat Detail &rarr;
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-2 rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center text-sm text-slate-500">
                    Tidak ada layanan pada kategori ini.
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
