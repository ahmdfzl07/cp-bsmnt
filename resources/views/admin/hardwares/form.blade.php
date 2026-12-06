@extends('layouts.admin')

@section('page-title', $hardware->exists ? 'Edit Produk Hardware' : 'Tambah Produk Hardware')

@section('content')
<div class="max-w-4xl">
    <a href="{{ route('admin.hardwares.index') }}" class="text-xs font-semibold text-sky-600 hover:underline">&larr; Kembali ke Katalog Hardware</a>

    <form method="POST"
          action="{{ $hardware->exists ? route('admin.hardwares.update', $hardware) : route('admin.hardwares.store') }}"
          enctype="multipart/form-data"
          class="mt-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-5">
        @csrf
        @if ($hardware->exists)
            @method('PUT')
        @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Produk Hardware *</label>
                <input type="text" name="name" value="{{ old('name', $hardware->name) }}" required
                    placeholder="Contoh: Dell PowerEdge R250 Rack Server"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kategori *</label>
                <input type="text" name="category" value="{{ old('category', $hardware->category ?: 'Server & Storage') }}" required
                    placeholder="Server & Storage / POS & Kasir / Networking"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Merek / Brand</label>
                <input type="text" name="brand" value="{{ old('brand', $hardware->brand) }}" placeholder="Dell / MikroTik"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">SKU / Kode</label>
                <input type="text" name="sku" value="{{ old('sku', $hardware->sku) }}" placeholder="SRV-DL-01"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-mono focus:border-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Harga (Rp) *</label>
                <input type="number" name="price" value="{{ old('price', $hardware->price ?? 0) }}" min="0" required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Status Stok *</label>
                <select name="stock_status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
                    <option value="in_stock" @selected(old('stock_status', $hardware->stock_status) === 'in_stock')>Tersedia</option>
                    <option value="pre_order" @selected(old('stock_status', $hardware->stock_status) === 'pre_order')>Pre-Order</option>
                    <option value="out_of_stock" @selected(old('stock_status', $hardware->stock_status) === 'out_of_stock')>Stok Habis</option>
                </select>
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Informasi Garansi</label>
                <input type="text" name="warranty" value="{{ old('warranty', $hardware->warranty) }}" placeholder="3 Tahun Garansi Resmi"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Urutan Tampil</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $hardware->sort_order ?? 0) }}" min="0"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Ringkasan Singkat *</label>
            <textarea name="short_description" rows="2" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">{{ old('short_description', $hardware->short_description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi Lengkap</label>
            <textarea name="description" rows="4" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">{{ old('description', $hardware->description) }}</textarea>
        </div>

        @php
            $specLines = [];
            foreach (($hardware->specifications ?? []) as $k => $v) {
                $specLines[] = "{$k}: {$v}";
            }
        @endphp
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Spesifikasi Teknis (Format: <code class="bg-slate-100 px-1 rounded">Kunci: Nilai</code> per baris)</label>
            <textarea name="specifications_text" rows="5" placeholder="Processor: Intel Xeon E-2336&#10;Memory: 32GB DDR4 ECC&#10;Storage: 2x 960GB SSD"
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-mono focus:border-sky-500 focus:outline-none">{{ old('specifications_text', implode("\n", $specLines)) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Upload Foto Produk Hardware (maks 4MB)</label>
            <img id="hwImgPreview" src="{{ $hardware->image_path ? asset('storage/' . $hardware->image_path) : '' }}"
                 alt="Preview" class="mb-3 max-h-48 rounded-xl border border-slate-200 object-cover {{ $hardware->image_path ? '' : 'hidden' }}">
            <input type="file" name="image" accept="image/*" data-preview-target="hwImgPreview"
                class="block text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-sky-50 file:px-4 file:py-2 file:text-xs file:font-bold file:text-sky-700 hover:file:bg-sky-100">
            @if ($hardware->image_path)
                <label class="mt-2 inline-flex items-center gap-1.5 text-xs text-rose-600 cursor-pointer">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-slate-300">
                    Hapus foto saat ini
                </label>
            @endif
        </div>

        <div class="flex flex-wrap gap-6 pt-2">
            <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $hardware->is_active ?? true)) class="rounded border-slate-300 text-sky-600">
                Aktif (Tampilkan di Katalog)
            </label>
            <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $hardware->is_featured)) class="rounded border-slate-300 text-sky-600">
                Tampilkan di Beranda (Unggulan)
            </label>
        </div>

        <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
            <a href="{{ route('admin.hardwares.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="submit" class="rounded-xl bg-sky-600 px-6 py-2.5 text-sm font-bold text-white hover:bg-sky-500 transition cursor-pointer">
                {{ $hardware->exists ? 'Simpan Perubahan' : 'Simpan Produk' }}
            </button>
        </div>
    </form>
</div>
@endsection
