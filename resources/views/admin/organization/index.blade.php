@extends('layouts.admin')

@section('page-title', 'Struktur Organisasi')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <p class="text-sm text-slate-600">Kelola bagan struktur organisasi perusahaan (Komisaris, Direktur, Akuntansi, HR, Programmer, IT Support, Jaringan, dll.).</p>
    <a href="{{ route('admin.organization.create') }}" class="rounded-xl bg-sky-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-sky-500 transition">
        + Tambah Jabatan / Anggota
    </a>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-6 py-3.5">Jabatan &amp; Nama</th>
                    <th class="px-6 py-3.5">Divisi</th>
                    <th class="px-6 py-3.5">Melapor Ke (Atasan)</th>
                    <th class="px-6 py-3.5">Urutan &amp; Status</th>
                    <th class="px-6 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($members as $member)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if ($member->photo_path)
                                    <img src="{{ asset('storage/' . $member->photo_path) }}" alt="{{ $member->person_name }}" class="h-10 w-10 rounded-full object-cover border border-slate-200">
                                @else
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-sky-400">
                                        {{ $member->initials() }}
                                    </div>
                                @endif
                                <div>
                                    <div class="font-bold text-slate-900">{{ $member->position_title }}</div>
                                    <div class="text-xs text-slate-600">{{ $member->person_name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-xs font-semibold text-slate-700">{{ $member->division ?: '-' }}</td>
                        <td class="px-6 py-4 text-xs text-slate-600">
                            @if ($member->parent)
                                <span class="rounded-lg bg-slate-100 px-2.5 py-1 font-semibold text-slate-700">{{ $member->parent->position_title }}</span>
                            @else
                                <span class="rounded-lg bg-amber-50 px-2.5 py-1 font-semibold text-amber-800">Puncak (Top Level)</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-xs text-slate-500">#{{ $member->sort_order }}</span>
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $member->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $member->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right space-x-3 whitespace-nowrap">
                            <a href="{{ route('admin.organization.edit', $member) }}" class="text-xs font-bold text-sky-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.organization.destroy', $member) }}" class="inline" onsubmit="return confirm('Hapus posisi ini dari struktur organisasi?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-xs text-slate-500">Belum ada data struktur organisasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $members->links() }}
</div>
@endsection
