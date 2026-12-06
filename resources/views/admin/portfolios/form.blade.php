@extends('layouts.admin')

@section('page-title', $portfolio->exists ? 'Edit Portofolio' : 'Tambah Portofolio')

@section('content')
<div class="max-w-4xl">
    <a href="{{ route('admin.portfolios.index') }}" class="text-xs font-semibold text-sky-600 hover:underline">&larr; Kembali ke Portofolio</a>

    <form method="POST"
          action="{{ $portfolio->exists ? route('admin.portfolios.update', $portfolio) : route('admin.portfolios.store') }}"
          enctype="multipart/form-data"
          class="mt-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-5">
        @csrf
        @if ($portfolio->exists)
            @method('PUT')
        @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Judul Proyek *</label>
                <input type="text" name="title" value="{{ old('title', $portfolio->title) }}" required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Klien</label>
                <input type="text" name="client_name" value="{{ old('client_name', $portfolio->client_name) }}"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-3">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kategori Proyek *</label>
                <select name="category" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
                    <option value="system" @selected(old('category', $portfolio->category) === 'system')>Pembuatan Sistem</option>
                    <option value="hardware" @selected(old('category', $portfolio->category) === 'hardware')>Pengadaan Hardware</option>
                    <option value="hybrid" @selected(old('category', $portfolio->category) === 'hybrid')>Sistem + Hardware</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tahun Selesai</label>
                <input type="text" name="completed_year" value="{{ old('completed_year', $portfolio->completed_year) }}" placeholder="2026"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Teknologi / Hardware</label>
                <input type="text" name="tech_stack" value="{{ old('tech_stack', $portfolio->tech_stack) }}" placeholder="Laravel, Dell Server, MikroTik"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Ringkasan Proyek *</label>
            <textarea name="summary" rows="2" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">{{ old('summary', $portfolio->summary) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi Detail Implementasi</label>
            <textarea name="description" rows="4" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">{{ old('description', $portfolio->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Upload Foto Dokumentasi / Screenshot (maks 4MB)</label>
            <img id="portImgPreview" src="{{ $portfolio->image_path ? asset('storage/' . $portfolio->image_path) : '' }}"
                 alt="Preview" class="mb-3 max-h-48 rounded-xl border border-slate-200 object-cover {{ $portfolio->image_path ? '' : 'hidden' }}">
            <input type="file" name="image" accept="image/*" data-preview-target="portImgPreview"
                class="block text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-sky-50 file:px-4 file:py-2 file:text-xs file:font-bold file:text-sky-700 hover:file:bg-sky-100">
            @if ($portfolio->image_path)
                <label class="mt-2 inline-flex items-center gap-1.5 text-xs text-rose-600 cursor-pointer">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-slate-300">
                    Hapus foto saat ini
                </label>
            @endif
        </div>

        <div class="flex flex-wrap gap-6 pt-2">
            <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $portfolio->is_active ?? true)) class="rounded border-slate-300 text-sky-600">
                Aktif (Tampilkan di Website)
            </label>
            <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $portfolio->is_featured)) class="rounded border-slate-300 text-sky-600">
                Tampilkan di Beranda (Unggulan)
            </label>
        </div>

        <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
            <a href="{{ route('admin.portfolios.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="submit" class="rounded-xl bg-sky-600 px-6 py-2.5 text-sm font-bold text-white hover:bg-sky-500 transition cursor-pointer">
                {{ $portfolio->exists ? 'Simpan Perubahan' : 'Simpan Portofolio' }}
            </button>
        </div>
    </form>
</div>
@endsection
