@extends('layouts.public')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden bg-slate-950 text-white">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(14,165,233,0.18),_transparent_50%),radial-gradient(circle_at_bottom_left,_rgba(16,185,129,0.12),_transparent_45%)]"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
        <div class="grid items-center gap-12 lg:grid-cols-12">
            <div class="lg:col-span-7">
                @if ($setting->hero_badge)
                    <div class="inline-flex items-center gap-2 rounded-full border border-sky-500/30 bg-sky-500/10 px-3.5 py-1.5 text-xs font-semibold text-sky-300">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        {{ $setting->hero_badge }}
                    </div>
                @endif

                <h1 class="mt-5 text-3xl font-extrabold tracking-tight text-white sm:text-5xl lg:leading-[1.12]">
                    {{ $setting->hero_title }}
                </h1>

                @if ($setting->hero_subtitle)
                    <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-300 sm:text-lg">
                        {{ $setting->hero_subtitle }}
                    </p>
                @endif

                <div class="mt-8 flex flex-wrap gap-3.5">
                    <a href="{{ route('services.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-sky-500 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-sky-500/25 hover:bg-sky-400 transition">
                        Jelajahi Jasa Sistem
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                    </a>
                    <a href="{{ route('hardware.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-700 bg-slate-900/80 px-6 py-3.5 text-sm font-bold text-slate-100 hover:border-slate-500 hover:bg-slate-800 transition">
                        Lihat Katalog Hardware
                    </a>
                </div>

                <!-- Stats Strip -->
                <div class="mt-12 grid grid-cols-2 gap-6 border-t border-slate-800 pt-8 sm:grid-cols-4">
                    <div>
                        <div class="text-2xl font-extrabold text-white sm:text-3xl">{{ $setting->years_experience }}+</div>
                        <div class="mt-1 text-xs font-medium text-slate-400">Tahun Pengalaman</div>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-sky-400 sm:text-3xl">{{ $setting->projects_completed }}+</div>
                        <div class="mt-1 text-xs font-medium text-slate-400">Sistem Dirilis</div>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-emerald-400 sm:text-3xl">{{ number_format($setting->hardware_sold, 0, ',', '.') }}+</div>
                        <div class="mt-1 text-xs font-medium text-slate-400">Unit Hardware Terjual</div>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-white sm:text-3xl">{{ $setting->clients_count }}+</div>
                        <div class="mt-1 text-xs font-medium text-slate-400">Klien Perusahaan</div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5">
                @if ($setting->hero_image_path)
                    <div class="overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 shadow-2xl">
                        <img src="{{ asset('storage/' . $setting->hero_image_path) }}" alt="{{ $setting->company_name }}" class="h-full max-h-[440px] w-full object-cover">
                    </div>
                @else
                    <div class="rounded-2xl border border-slate-800 bg-slate-900/90 p-6 shadow-2xl">
                        <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 rounded-full bg-rose-500"></span>
                                <span class="h-3 w-3 rounded-full bg-amber-400"></span>
                                <span class="h-3 w-3 rounded-full bg-emerald-400"></span>
                            </div>
                            <span class="font-mono text-[11px] text-slate-400">nexacore-stack.sys</span>
                        </div>
                        <div class="mt-5 space-y-4">
                            <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold uppercase tracking-wider text-sky-400">01. Software &amp; System</span>
                                    <span class="rounded-md bg-sky-500/15 px-2 py-0.5 text-[11px] font-semibold text-sky-300">Custom Built</span>
                                </div>
                                <p class="mt-2 text-sm text-slate-300">ERP, Inventory, POS Multi-Outlet, HRIS, Web App &amp; Mobile App terintegrasi API.</p>
                            </div>
                            <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-400">02. Enterprise Hardware</span>
                                    <span class="rounded-md bg-emerald-500/15 px-2 py-0.5 text-[11px] font-semibold text-emerald-300">Garansi Resmi</span>
                                </div>
                                <p class="mt-2 text-sm text-slate-300">Rack Server, Router &amp; Firewall, Paket Mesin Kasir POS, NAS Storage &amp; Biometrik.</p>
                            </div>
                            <div class="flex items-center justify-between rounded-xl bg-gradient-to-r from-sky-600/20 to-emerald-600/20 border border-sky-500/20 px-4 py-3 text-xs">
                                <span class="text-slate-200 font-medium">Siap Konsultasi Kebutuhan IT?</span>
                                <a href="#kontak" class="font-bold text-sky-300 hover:underline">Minta Penawaran &rarr;</a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="bg-white py-16 sm:py-20 border-b border-slate-200">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid items-center gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                @if ($setting->about_image_path)
                    <img src="{{ asset('storage/' . $setting->about_image_path) }}" alt="Tentang {{ $setting->company_name }}" class="w-full rounded-2xl border border-slate-200 object-cover shadow-lg max-h-[420px]">
                @else
                    <div class="rounded-2xl bg-gradient-to-br from-slate-900 via-slate-800 to-sky-900 p-8 text-white shadow-xl">
                        <div class="text-xs font-bold uppercase tracking-widest text-sky-400">Tentang Kami</div>
                        <div class="mt-3 text-2xl font-bold leading-snug">{{ $setting->company_name }}</div>
                        <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                            Satu tim ahli untuk merancang alur sistem digital Anda sekaligus menyuplai dan mengonfigurasi perangkat kerasnya secara langsung.
                        </p>
                        <div class="mt-6 grid grid-cols-2 gap-3 text-xs">
                            <div class="rounded-xl bg-white/10 p-3.5">
                                <div class="font-bold text-white">End-to-End</div>
                                <div class="mt-1 text-slate-300">Analisis, coding, hingga instalasi fisik</div>
                            </div>
                            <div class="rounded-xl bg-white/10 p-3.5">
                                <div class="font-bold text-white">Dukungan SLA</div>
                                <div class="mt-1 text-slate-300">Support teknis cepat &amp; garansi resmi</div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="lg:col-span-7">
                <span class="text-xs font-bold uppercase tracking-widest text-sky-600">Profil Perusahaan</span>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                    {{ $setting->about_title }}
                </h2>
                <div class="mt-4 space-y-4 text-base leading-relaxed text-slate-600">
                    @foreach (preg_split('/\r\n|\r|\n/', $setting->about_description ?? '') as $paragraph)
                        @if (trim($paragraph) !== '')
                            <p>{{ $paragraph }}</p>
                        @endif
                    @endforeach
                </div>

                @if ($setting->vision || $setting->mission)
                    <div class="mt-8 grid gap-4 sm:grid-cols-2">
                        @if ($setting->vision)
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                                <div class="text-xs font-bold uppercase tracking-wider text-sky-600">Visi</div>
                                <p class="mt-2 text-sm leading-relaxed text-slate-700">{{ $setting->vision }}</p>
                            </div>
                        @endif
                        @if ($setting->mission)
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                                <div class="text-xs font-bold uppercase tracking-wider text-emerald-600">Misi</div>
                                <p class="mt-2 text-sm leading-relaxed text-slate-700">{{ $setting->mission }}</p>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Jasa Pembuatan Sistem Section -->
<section class="py-16 sm:py-20 bg-slate-50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-sky-600">Layanan Perangkat Lunak</span>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Jasa Pembuatan Sistem Kustom</h2>
                <p class="mt-2 max-w-2xl text-sm text-slate-600">Solusi perangkat lunak yang dirancang mengikuti proses bisnis unik perusahaan Anda.</p>
            </div>
            <a href="{{ route('services.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-sky-600 hover:text-sky-700">
                Semua Layanan &rarr;
            </a>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-2">
            @forelse ($featuredServices as $service)
                <article class="group flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:border-sky-300 hover:shadow-md transition">
                    <div>
                        @if ($service->image_path)
                            <div class="mb-5 overflow-hidden rounded-xl border border-slate-100 bg-slate-100 h-44">
                                <img src="{{ asset('storage/' . $service->image_path) }}" alt="{{ $service->title }}" class="h-full w-full object-cover group-hover:scale-[1.02] transition duration-300">
                            </div>
                        @endif
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center rounded-lg bg-sky-50 px-2.5 py-1 text-xs font-bold text-sky-700">{{ $service->category }}</span>
                            @if ($service->starting_price)
                                <span class="text-xs font-bold text-slate-700">{{ $service->starting_price }}</span>
                            @endif
                        </div>
                        <h3 class="mt-3 text-xl font-bold text-slate-900 group-hover:text-sky-600 transition">
                            <a href="{{ route('services.show', $service->slug) }}">{{ $service->title }}</a>
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $service->short_description }}</p>

                        @if (!empty($service->features))
                            <ul class="mt-4 space-y-1.5 text-xs text-slate-600">
                                @foreach (array_slice($service->features, 0, 3) as $feature)
                                    <li class="flex items-start gap-2">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4 text-xs">
                        <span class="text-slate-500">Estimasi: <strong class="text-slate-700">{{ $service->estimated_duration ?? 'Fleksibel' }}</strong></span>
                        <a href="{{ route('services.show', $service->slug) }}" class="font-bold text-sky-600 hover:text-sky-700">Detail Layanan &rarr;</a>
                    </div>
                </article>
            @empty
                <div class="col-span-2 rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
                    Belum ada layanan sistem yang dipublikasikan. Tambahkan melalui panel admin.
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Penjualan Hardware Section -->
<section class="py-16 sm:py-20 bg-white border-y border-slate-200">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-emerald-600">Pengadaan Perangkat Keras</span>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Katalog Hardware Resmi</h2>
                <p class="mt-2 max-w-2xl text-sm text-slate-600">Server, router enterprise, perangkat kasir POS, workstation, dan perangkat keamanan bergaransi resmi.</p>
            </div>
            <a href="{{ route('hardware.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-sky-600 hover:text-sky-700">
                Lihat Semua Produk &rarr;
            </a>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($featuredHardwares as $hw)
                <article class="group flex flex-col justify-between overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm hover:border-sky-300 hover:shadow-md transition">
                    <div>
                        <div class="relative h-48 bg-slate-100 overflow-hidden">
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

                            <span class="absolute top-3 left-3 rounded-lg bg-slate-900/85 px-2.5 py-1 text-[11px] font-semibold text-white backdrop-blur-sm">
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
                            <h3 class="mt-1.5 text-lg font-bold text-slate-900 group-hover:text-sky-600 transition line-clamp-2">
                                <a href="{{ route('hardware.show', $hw->slug) }}">{{ $hw->name }}</a>
                            </h3>
                            <p class="mt-2 text-xs leading-relaxed text-slate-600 line-clamp-2">{{ $hw->short_description }}</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between border-t border-slate-100 px-5 py-4 bg-slate-50/70">
                        <div>
                            <div class="text-[11px] text-slate-500">Harga Unit</div>
                            <div class="text-base font-extrabold text-slate-900">{{ $hw->formattedPrice() }}</div>
                        </div>
                        <a href="{{ route('hardware.show', $hw->slug) }}" class="rounded-xl bg-slate-900 px-3.5 py-2 text-xs font-bold text-white hover:bg-sky-600 transition">
                            Spesifikasi
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-3 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-10 text-center text-sm text-slate-500">
                    Belum ada produk hardware. Tambahkan melalui panel admin.
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Portfolio Section -->
@if ($featuredPortfolios->isNotEmpty())
<section class="py-16 sm:py-20 bg-slate-50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-sky-600">Studi Kasus</span>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Portofolio Proyek Terakhir</h2>
            </div>
            <a href="{{ route('portfolio.index') }}" class="text-sm font-bold text-sky-600 hover:text-sky-700">Semua Portofolio &rarr;</a>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-2">
            @foreach ($featuredPortfolios as $item)
                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm flex flex-col sm:flex-row">
                    @if ($item->image_path)
                        <div class="sm:w-44 shrink-0 bg-slate-100">
                            <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}" class="h-44 sm:h-full w-full object-cover">
                        </div>
                    @endif
                    <div class="p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="rounded-md bg-slate-900 px-2 py-0.5 font-semibold text-white">{{ $item->categoryLabel() }}</span>
                                @if ($item->completed_year)
                                    <span class="text-slate-500">{{ $item->completed_year }}</span>
                                @endif
                            </div>
                            <h3 class="mt-2.5 text-lg font-bold text-slate-900">{{ $item->title }}</h3>
                            @if ($item->client_name)
                                <div class="mt-1 text-xs font-semibold text-sky-700">Klien: {{ $item->client_name }}</div>
                            @endif
                            <p class="mt-2 text-xs leading-relaxed text-slate-600">{{ $item->summary }}</p>
                        </div>
                        @if ($item->tech_stack)
                            <div class="mt-4 pt-3 border-t border-slate-100 font-mono text-[11px] text-slate-500">
                                Stack: {{ $item->tech_stack }}
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Struktur Organisasi Section -->
@if ($orgRoots->isNotEmpty())
<section id="struktur-organisasi" class="py-16 sm:py-20 bg-white border-t border-slate-200">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end mb-12">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-sky-600">Tim &amp; Tata Kelola</span>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Struktur Organisasi</h2>
                <p class="mt-2 max-w-2xl text-sm text-slate-600">Susunan pimpinan dan divisi operasional yang mengelola pembuatan sistem serta penjualan &amp; dukungan hardware.</p>
            </div>
            <a href="{{ route('organization.index') }}" class="text-sm font-bold text-sky-600 hover:text-sky-700">Lihat Halaman Organisasi &rarr;</a>
        </div>

        @include('public.partials.org-chart', ['orgRoots' => $orgRoots])
    </div>
</section>
@endif

<!-- Contact & Quote Section -->
<section id="kontak" class="py-16 sm:py-20 bg-slate-900 text-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <span class="text-xs font-bold uppercase tracking-widest text-sky-400">Konsultasi &amp; Penawaran</span>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight">Diskusikan Proyek Sistem atau Kebutuhan Hardware Anda</h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-300">
                    Butuh estimasi biaya pembuatan sistem, demo aplikasi, atau penawaran harga pengadaan hardware perusahaan? Kirim pesan Anda dan tim kami akan merespons cepat.
                </p>

                <div class="mt-8 space-y-4 text-sm">
                    @if ($setting->phone)
                        <div class="flex items-start gap-3">
                            <span class="rounded-lg bg-slate-800 p-2 text-sky-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                            </span>
                            <div>
                                <div class="text-xs text-slate-400">Telepon Kantor</div>
                                <div class="font-semibold">{{ $setting->phone }}</div>
                            </div>
                        </div>
                    @endif
                    @if ($setting->email)
                        <div class="flex items-start gap-3">
                            <span class="rounded-lg bg-slate-800 p-2 text-sky-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                            </span>
                            <div>
                                <div class="text-xs text-slate-400">Email Resmi</div>
                                <div class="font-semibold">{{ $setting->email }}</div>
                            </div>
                        </div>
                    @endif
                    @if ($setting->address)
                        <div class="flex items-start gap-3">
                            <span class="rounded-lg bg-slate-800 p-2 text-sky-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            </span>
                            <div>
                                <div class="text-xs text-slate-400">Alamat Kantor</div>
                                <div class="font-semibold">{{ $setting->address }}</div>
                            </div>
                        </div>
                    @endif
                </div>

                @if ($setting->whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $setting->whatsapp) }}" target="_blank"
                        class="mt-8 inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-500/20 hover:bg-emerald-400 transition">
                        Chat Langsung via WhatsApp
                    </a>
                @endif
            </div>

            <div class="lg:col-span-7">
                <div class="rounded-2xl border border-slate-800 bg-slate-950/80 p-6 sm:p-8">
                    @if (session('inquiry_success'))
                        <div class="mb-6 rounded-xl border border-emerald-500/40 bg-emerald-500/15 px-4 py-3 text-sm font-medium text-emerald-300">
                            {{ session('inquiry_success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-6 rounded-xl border border-rose-500/40 bg-rose-500/15 px-4 py-3 text-xs text-rose-300">
                            <ul class="list-disc pl-4 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}#kontak" class="space-y-4">
                        @csrf
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Nama Lengkap *</label>
                                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama Anda"
                                    class="w-full rounded-xl border border-slate-700 bg-slate-900 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-sky-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Email *</label>
                                <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@perusahaan.com"
                                    class="w-full rounded-xl border border-slate-700 bg-slate-900 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-sky-500 focus:outline-none">
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1.5">No. WhatsApp / Telepon</label>
                                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="0812..."
                                    class="w-full rounded-xl border border-slate-700 bg-slate-900 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-sky-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Nama Perusahaan</label>
                                <input type="text" name="company_name" value="{{ old('company_name') }}" placeholder="PT / CV / Toko"
                                    class="w-full rounded-xl border border-slate-700 bg-slate-900 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-sky-500 focus:outline-none">
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Kebutuhan Utama *</label>
                                <select name="interest_type" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-4 py-2.5 text-sm text-white focus:border-sky-500 focus:outline-none">
                                    <option value="Jasa Pembuatan Sistem" @selected(old('interest_type') === 'Jasa Pembuatan Sistem')>Jasa Pembuatan Sistem</option>
                                    <option value="Pembelian Hardware" @selected(old('interest_type') === 'Pembelian Hardware')>Pembelian Hardware</option>
                                    <option value="Sistem + Hardware" @selected(old('interest_type') === 'Sistem + Hardware')>Paket Sistem + Hardware</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Subjek *</label>
                                <input type="text" name="subject" value="{{ old('subject') }}" required placeholder="Contoh: Penawaran Sistem ERP & POS"
                                    class="w-full rounded-xl border border-slate-700 bg-slate-900 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-sky-500 focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Detail Kebutuhan *</label>
                            <textarea name="message" rows="4" required placeholder="Ceritakan sistem yang ingin dibuat atau hardware yang ingin dibeli..."
                                class="w-full rounded-xl border border-slate-700 bg-slate-900 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-sky-500 focus:outline-none">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="w-full rounded-xl bg-sky-500 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-sky-500/20 hover:bg-sky-400 transition cursor-pointer">
                            Kirim Permintaan Penawaran
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
