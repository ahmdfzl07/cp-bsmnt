@extends('layouts.admin')

@section('page-title', 'Detail Pesan Masuk')

@section('content')
<div class="max-w-3xl space-y-5">
    <a href="{{ route('admin.inquiries.index') }}" class="text-xs font-semibold text-sky-600 hover:underline">&larr; Kembali ke Pesan Masuk</a>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-5">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
                <span class="rounded-lg bg-sky-50 px-2.5 py-1 text-xs font-bold text-sky-700">{{ $inquiry->interest_type }}</span>
                <h2 class="mt-2 text-xl font-bold text-slate-900">{{ $inquiry->subject }}</h2>
                <div class="mt-1 text-xs text-slate-500">Dikirim pada {{ $inquiry->created_at->format('d M Y, H:i') }}</div>
            </div>
            <form method="POST" action="{{ route('admin.inquiries.toggle-read', $inquiry) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">
                    Tandai sebagai {{ $inquiry->is_read ? 'Belum Dibaca' : 'Sudah Dibaca' }}
                </button>
            </form>
        </div>

        <dl class="grid gap-4 sm:grid-cols-2 text-sm">
            <div>
                <dt class="text-xs text-slate-500">Nama Pengirim</dt>
                <dd class="font-semibold text-slate-900">{{ $inquiry->name }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Perusahaan</dt>
                <dd class="font-semibold text-slate-900">{{ $inquiry->company_name ?: '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Email</dt>
                <dd class="font-semibold text-sky-600"><a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a></dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Telepon / WhatsApp</dt>
                <dd class="font-semibold text-slate-900">{{ $inquiry->phone ?: '-' }}</dd>
            </div>
        </dl>

        <div class="rounded-xl bg-slate-50 p-5 text-sm leading-relaxed text-slate-700 whitespace-pre-line">
            {{ $inquiry->message }}
        </div>

        <div class="flex items-center justify-between pt-2">
            @if ($inquiry->phone)
                <a href="https://wa.me/{{ preg_replace('/\D/', '', $inquiry->phone) }}" target="_blank" class="rounded-xl bg-emerald-500 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-400 transition">
                    Balas via WhatsApp
                </a>
            @else
                <span></span>
            @endif

            <form method="POST" action="{{ route('admin.inquiries.destroy', $inquiry) }}" onsubmit="return confirm('Hapus pesan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-xl bg-rose-50 px-4 py-2 text-xs font-bold text-rose-700 hover:bg-rose-100 cursor-pointer">
                    Hapus Pesan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
