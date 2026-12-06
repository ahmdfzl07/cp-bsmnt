@extends('layouts.admin')

@section('page-title', $service->exists ? 'Edit Jasa Sistem' : 'Tambah Jasa Sistem')

@section('content')
<div class="max-w-4xl">
    <a href="{{ route('admin.services.index') }}" class="text-xs font-semibold text-sky-600 hover:underline">&larr; Kembali ke Daftar Jasa</a>

    <form method="POST"
          action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}"
          enctype="multipart/form-data"
          class="mt-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-5">
        @csrf
        @if ($service->exists)
            @method('PUT')
        @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Layanan / Sistem *</label>
                <input type="text" name="title" value="{{ old('title', $service->title) }}" required
                    placeholder="Contoh: Pengembangan Sistem ERP & Inventory"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kategori *</label>
                <input type="text" name="category" value="{{ old('category', $service->category ?: 'Custom System') }}" required
                    placeholder="Enterprise System / Web Application / Mobile"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-3">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Harga Mulai</label>
                <input type="text" name="starting_price" value="{{ old('starting_price', $service->starting_price) }}"
                    placeholder="Mulai Rp 15.000.000"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Estimasi Durasi</label>
                <input type="text" name="estimated_duration" value="{{ old('estimated_duration', $service->estimated_duration) }}"
                    placeholder="4 - 8 Minggu"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Urutan Tampil</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}" min="0"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Ringkasan Singkat *</label>
            <textarea name="short_description" rows="2" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">{{ old('short_description', $service->short_description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi Lengkap</label>
            <textarea name="description" rows="5" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">{{ old('description', $service->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Daftar Fitur Utama (1 baris per fitur)</label>
            <textarea name="features_text" rows="4" placeholder="Manajemen Multi-Gudang&#10;Integrasi Barcode Scanner&#10;Laporan Keuangan Real-Time"
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-mono focus:border-sky-500 focus:outline-none">{{ old('features_text', implode("\n", $service->features ?? [])) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Upload Gambar Ilustrasi / Mockup (maks 4MB)</label>
            <img id="serviceImgPreview" src="{{ $service->image_path ? asset('storage/' . $service->image_path) : '' }}"
                 alt="Preview" class="mb-3 max-h-48 rounded-xl border border-slate-200 object-cover {{ $service->image_path ? '' : 'hidden' }}">
            <input type="file" name="image" accept="image/*" data-preview-target="serviceImgPreview"
                class="block text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-sky-50 file:px-4 file:py-2 file:text-xs file:font-bold file:text-sky-700 hover:file:bg-sky-100">
            @if ($service->image_path)
                <label class="mt-2 inline-flex items-center gap-1.5 text-xs text-rose-600 cursor-pointer">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-slate-300">
                    Hapus gambar saat ini
                </label>
            @endif
        </div>

        <div class="flex flex-wrap gap-6 pt-2">
            <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active ?? true)) class="rounded border-slate-300 text-sky-600">
                Aktif (Tampilkan di Website)
            </label>
            <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $service->is_featured)) class="rounded border-slate-300 text-sky-600">
                Jadikan Layanan Unggulan (Beranda)
            </label>
        </div>

        <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
            <a href="{{ route('admin.services.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="submit" class="rounded-xl bg-sky-600 px-6 py-2.5 text-sm font-bold text-white hover:bg-sky-500 transition cursor-pointer">
                {{ $service->exists ? 'Simpan Perubahan' : 'Simpan Layanan' }}
            </button>
        </div>
    </form>
</div>
@endsection
