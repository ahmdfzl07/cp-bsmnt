@extends('layouts.public')

@section('title', 'Struktur Organisasi — ' . $setting->company_name)

@section('content')
<section class="bg-slate-950 py-14 text-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold uppercase tracking-widest text-sky-400">Tim &amp; Tata Kelola</span>
        <h1 class="mt-2 text-3xl font-extrabold sm:text-4xl">Struktur Organisasi Perusahaan</h1>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-300">
            Sinergi kepemimpinan, keuangan, SDM, rekayasa perangkat lunak, dukungan hardware, dan infrastruktur jaringan untuk melayani kebutuhan teknologi bisnis Anda.
        </p>
    </div>
</section>

<section class="py-14 bg-slate-50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @include('public.partials.org-chart', ['orgRoots' => $orgRoots])
    </div>
</section>
@endsection
