@extends('layouts.admin')

@section('page-title', 'Pesan & Permintaan Penawaran')

@section('content')
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-6 py-3.5">Pengirim</th>
                    <th class="px-6 py-3.5">Kebutuhan</th>
                    <th class="px-6 py-3.5">Subjek</th>
                    <th class="px-6 py-3.5">Waktu</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($inquiries as $inquiry)
                    <tr class="hover:bg-slate-50/70 {{ $inquiry->is_read ? '' : 'bg-sky-50/30' }}">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-900">{{ $inquiry->name }}</div>
                            <div class="text-xs text-slate-500">{{ $inquiry->email }} {{ $inquiry->phone ? '• ' . $inquiry->phone : '' }}</div>
                        </td>
                        <td class="px-6 py-4 text-xs font-semibold text-slate-700">{{ $inquiry->interest_type }}</td>
                        <td class="px-6 py-4 text-xs text-slate-700">{{ $inquiry->subject }}</td>
                        <td class="px-6 py-4 text-xs text-slate-500">{{ $inquiry->created_at->format('d M Y H:i') }}</td>
                        <td class="px-6 py-4">
                            @if ($inquiry->is_read)
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-600">Dibaca</span>
                            @else
                                <span class="rounded-full bg-rose-100 px-2.5 py-0.5 text-[11px] font-bold text-rose-700">Baru</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right space-x-3 whitespace-nowrap">
                            <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="text-xs font-bold text-sky-600 hover:underline">Detail</a>
                            <form method="POST" action="{{ route('admin.inquiries.destroy', $inquiry) }}" class="inline" onsubmit="return confirm('Hapus pesan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-xs text-slate-500">Belum ada pesan masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $inquiries->links() }}
</div>
@endsection
