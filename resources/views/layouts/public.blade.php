<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $setting->company_name . ' — ' . ($setting->tagline ?? 'Solusi Sistem & Hardware'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-sky-500 selection:text-white">
    <!-- Top Navbar -->
    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/90 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                @if ($setting->logo_path)
                    <img src="{{ asset('storage/' . $setting->logo_path) }}" alt="{{ $setting->company_name }}" class="h-10 w-10 rounded-xl object-contain border border-slate-200 bg-white p-1">
                @else
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-900 text-sky-400 shadow-sm group-hover:bg-sky-600 group-hover:text-white transition">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                        </svg>
                    </div>
                @endif
                <div>
                    <div class="text-base font-bold tracking-tight text-slate-900 leading-tight">{{ $setting->company_name }}</div>
                    @if ($setting->tagline)
                        <div class="text-[11px] font-medium text-slate-500 hidden sm:block">{{ $setting->tagline }}</div>
                    @endif
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-600">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-sky-600' : 'hover:text-slate-900' }} transition">Beranda</a>
                <a href="{{ route('services.index') }}" class="{{ request()->routeIs('services.*') ? 'text-sky-600' : 'hover:text-slate-900' }} transition">Jasa Sistem</a>
                <a href="{{ route('hardware.index') }}" class="{{ request()->routeIs('hardware.*') ? 'text-sky-600' : 'hover:text-slate-900' }} transition">Katalog Hardware</a>
                <a href="{{ route('portfolio.index') }}" class="{{ request()->routeIs('portfolio.*') ? 'text-sky-600' : 'hover:text-slate-900' }} transition">Portofolio</a>
                <a href="{{ route('organization.index') }}" class="{{ request()->routeIs('organization.*') ? 'text-sky-600' : 'hover:text-slate-900' }} transition">Organisasi</a>
                <a href="{{ route('home') }}#kontak" class="hover:text-slate-900 transition">Kontak</a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}#kontak" class="hidden sm:inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-sky-600 transition">
                    Konsultasi Gratis
                </a>
                <a href="{{ route('admin.dashboard') }}" title="Panel Admin" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 hover:border-slate-300 hover:text-slate-900 transition">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    Admin
                </a>
                <button type="button" id="mobileMenuBtn" class="md:hidden inline-flex items-center justify-center rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-100" aria-label="Toggle Menu">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden border-t border-slate-200 bg-white px-4 py-3 md:hidden">
            <div class="flex flex-col space-y-2 text-sm font-semibold text-slate-700">
                <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 hover:bg-slate-50">Beranda</a>
                <a href="{{ route('services.index') }}" class="rounded-lg px-3 py-2 hover:bg-slate-50">Jasa Sistem</a>
                <a href="{{ route('hardware.index') }}" class="rounded-lg px-3 py-2 hover:bg-slate-50">Katalog Hardware</a>
                <a href="{{ route('portfolio.index') }}" class="rounded-lg px-3 py-2 hover:bg-slate-50">Portofolio</a>
                <a href="{{ route('organization.index') }}" class="rounded-lg px-3 py-2 hover:bg-slate-50">Struktur Organisasi</a>
                <a href="{{ route('home') }}#kontak" class="rounded-lg px-3 py-2 hover:bg-slate-50">Kontak & Penawaran</a>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-800 bg-slate-950 text-slate-300">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="grid gap-10 md:grid-cols-4">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3">
                        @if ($setting->logo_path)
                            <img src="{{ asset('storage/' . $setting->logo_path) }}" alt="{{ $setting->company_name }}" class="h-10 w-10 rounded-xl object-contain bg-white p-1">
                        @else
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-500/20 text-sky-400">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                                </svg>
                            </div>
                        @endif
                        <div>
                            <div class="text-lg font-bold text-white">{{ $setting->company_name }}</div>
                            <div class="text-xs text-slate-400">{{ $setting->tagline }}</div>
                        </div>
                    </div>
                    <p class="mt-4 max-w-md text-sm leading-relaxed text-slate-400">
                        {{ $setting->footer_text ?? $setting->hero_subtitle }}
                    </p>
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Navigasi</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-sky-400 transition">Beranda</a></li>
                        <li><a href="{{ route('services.index') }}" class="hover:text-sky-400 transition">Jasa Pembuatan Sistem</a></li>
                        <li><a href="{{ route('hardware.index') }}" class="hover:text-sky-400 transition">Katalog Hardware</a></li>
                        <li><a href="{{ route('portfolio.index') }}" class="hover:text-sky-400 transition">Portofolio Proyek</a></li>
                        <li><a href="{{ route('organization.index') }}" class="hover:text-sky-400 transition">Struktur Organisasi</a></li>
                        <li><a href="{{ route('admin.login') }}" class="hover:text-sky-400 transition">Login Admin</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Hubungi Kami</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-slate-400">
                        @if ($setting->phone)
                            <li>Telp: <span class="text-slate-200">{{ $setting->phone }}</span></li>
                        @endif
                        @if ($setting->email)
                            <li>Email: <a href="mailto:{{ $setting->email }}" class="text-slate-200 hover:text-sky-400">{{ $setting->email }}</a></li>
                        @endif
                        @if ($setting->address)
                            <li class="leading-relaxed">{{ $setting->address }}</li>
                        @endif
                        @if ($setting->business_hours)
                            <li class="text-xs text-slate-500">{{ $setting->business_hours }}</li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-slate-800/80 pt-6 text-xs text-slate-500 sm:flex-row">
                <p>&copy; {{ date('Y') }} {{ $setting->company_name }}. All rights reserved.</p>
                <p>System Engineering &amp; Enterprise Hardware Solutions</p>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobileMenuBtn')?.addEventListener('click', () => {
            document.getElementById('mobileMenu')?.classList.toggle('hidden');
        });
    </script>
</body>
</html>
