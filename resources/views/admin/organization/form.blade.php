@extends('layouts.admin')

@section('page-title', $member->exists ? 'Edit Jabatan Struktur Organisasi' : 'Tambah Jabatan Struktur Organisasi')

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('admin.organization.index') }}" class="text-xs font-semibold text-sky-600 hover:underline">&larr; Kembali ke Struktur Organisasi</a>

    <form method="POST"
          action="{{ $member->exists ? route('admin.organization.update', $member) : route('admin.organization.store') }}"
          enctype="multipart/form-data"
          class="mt-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-5">
        @csrf
        @if ($member->exists)
            @method('PUT')
        @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Jabatan *</label>
                <input type="text" name="position_title" value="{{ old('position_title', $member->position_title) }}" required
                    placeholder="Contoh: Komisaris / Direktur / Programmer"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Pejabat / PIC *</label>
                <input type="text" name="person_name" value="{{ old('person_name', $member->person_name) }}" required
                    placeholder="Nama Lengkap & Gelar"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-3">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Atasan Langsung (Parent)</label>
                <select name="parent_id" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
                    <option value="">-- Puncak Organisasi (Tidak ada) --</option>
                    @foreach ($parents as $parentOption)
                        <option value="{{ $parentOption->id }}" @selected((string) old('parent_id', $member->parent_id) === (string) $parentOption->id)>
                            {{ $parentOption->position_title }} ({{ $parentOption->person_name }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Divisi / Departemen</label>
                <input type="text" name="division" value="{{ old('division', $member->division) }}"
                    placeholder="Contoh: Divisi Pembuatan Sistem"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Urutan Tampil</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $member->sort_order ?? 0) }}" min="0"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tugas &amp; Tanggung Jawab Singkat</label>
            <textarea name="description" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">{{ old('description', $member->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Upload Foto Profil (maks 2MB)</label>
            <img id="orgPhotoPreview" src="{{ $member->photo_path ? asset('storage/' . $member->photo_path) : '' }}"
                 alt="Preview Foto" class="mb-3 h-24 w-24 rounded-full border border-slate-200 object-cover {{ $member->photo_path ? '' : 'hidden' }}">
            <input type="file" name="photo" accept="image/*" data-preview-target="orgPhotoPreview"
                class="block text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-sky-50 file:px-4 file:py-2 file:text-xs file:font-bold file:text-sky-700 hover:file:bg-sky-100">
            @if ($member->photo_path)
                <label class="mt-2 inline-flex items-center gap-1.5 text-xs text-rose-600 cursor-pointer">
                    <input type="checkbox" name="remove_photo" value="1" class="rounded border-slate-300">
                    Hapus foto saat ini
                </label>
            @endif
        </div>

        <div class="pt-2">
            <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $member->is_active ?? true)) class="rounded border-slate-300 text-sky-600">
                Aktif (Tampilkan di Bagan Struktur Organisasi)
            </label>
        </div>

        <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
            <a href="{{ route('admin.organization.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="submit" class="rounded-xl bg-sky-600 px-6 py-2.5 text-sm font-bold text-white hover:bg-sky-500 transition cursor-pointer">
                {{ $member->exists ? 'Simpan Perubahan' : 'Simpan Jabatan' }}
            </button>
        </div>
    </form>
</div>
@endsection
