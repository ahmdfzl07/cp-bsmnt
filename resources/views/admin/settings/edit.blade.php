@extends('layouts.admin')

@section('page-title', 'Profil & Media Perusahaan')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6 max-w-5xl">
    @csrf
    @method('PUT')

    <!-- Identitas & Logo -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-5">
        <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Identitas &amp; Logo Perusahaan</h2>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Perusahaan *</label>
                <input type="text" name="company_name" value="{{ old('company_name', $setting->company_name) }}" required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tagline Singkat</label>
                <input type="text" name="tagline" value="{{ old('tagline', $setting->tagline) }}"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Upload Logo Perusahaan (PNG/JPG/WebP, maks 2MB)</label>
            <div class="flex flex-wrap items-center gap-4">
                <img id="logoPreview" src="{{ $setting->logo_path ? asset('storage/' . $setting->logo_path) : '' }}"
                     alt="Preview Logo" class="h-16 w-16 rounded-xl border border-slate-200 object-contain bg-slate-50 p-1 {{ $setting->logo_path ? '' : 'hidden' }}">
                <div class="space-y-2">
                    <input type="file" name="logo" accept="image/*" data-preview-target="logoPreview"
                        class="block text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-sky-50 file:px-4 file:py-2 file:text-xs file:font-bold file:text-sky-700 hover:file:bg-sky-100">
                    @if ($setting->logo_path)
                        <label class="inline-flex items-center gap-1.5 text-xs text-rose-600 cursor-pointer">
                            <input type="checkbox" name="remove_logo" value="1" class="rounded border-slate-300">
                            Hapus logo saat ini
                        </label>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Hero Section & Banner -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-5">
        <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Bagian Utama (Hero Banner)</h2>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Badge Hero</label>
                <input type="text" name="hero_badge" value="{{ old('hero_badge', $setting->hero_badge) }}"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Judul Utama Hero *</label>
                <input type="text" name="hero_title" value="{{ old('hero_title', $setting->hero_title) }}" required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Subjudul Hero</label>
            <textarea name="hero_subtitle" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">{{ old('hero_subtitle', $setting->hero_subtitle) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Upload Gambar Hero Banner (maks 4MB)</label>
            <div class="space-y-3">
                <img id="heroPreview" src="{{ $setting->hero_image_path ? asset('storage/' . $setting->hero_image_path) : '' }}"
                     alt="Preview Hero" class="max-h-48 rounded-xl border border-slate-200 object-cover {{ $setting->hero_image_path ? '' : 'hidden' }}">
                <input type="file" name="hero_image" accept="image/*" data-preview-target="heroPreview"
                    class="block text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-sky-50 file:px-4 file:py-2 file:text-xs file:font-bold file:text-sky-700 hover:file:bg-sky-100">
                @if ($setting->hero_image_path)
                    <label class="inline-flex items-center gap-1.5 text-xs text-rose-600 cursor-pointer">
                        <input type="checkbox" name="remove_hero_image" value="1" class="rounded border-slate-300">
                        Hapus gambar hero (kembali ke tampilan kartu stack default)
                    </label>
                @endif
            </div>
        </div>
    </div>

    <!-- Tentang Perusahaan & Statistik -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-5">
        <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Tentang Perusahaan, Visi Misi &amp; Statistik</h2>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Judul Tentang Kami</label>
            <input type="text" name="about_title" value="{{ old('about_title', $setting->about_title) }}"
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi Perusahaan</label>
            <textarea name="about_description" rows="4" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">{{ old('about_description', $setting->about_description) }}</textarea>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Visi</label>
                <textarea name="vision" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">{{ old('vision', $setting->vision) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Misi</label>
                <textarea name="mission" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">{{ old('mission', $setting->mission) }}</textarea>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Upload Foto Tentang Perusahaan / Kantor (maks 4MB)</label>
            <div class="space-y-3">
                <img id="aboutPreview" src="{{ $setting->about_image_path ? asset('storage/' . $setting->about_image_path) : '' }}"
                     alt="Preview About" class="max-h-48 rounded-xl border border-slate-200 object-cover {{ $setting->about_image_path ? '' : 'hidden' }}">
                <input type="file" name="about_image" accept="image/*" data-preview-target="aboutPreview"
                    class="block text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-sky-50 file:px-4 file:py-2 file:text-xs file:font-bold file:text-sky-700 hover:file:bg-sky-100">
                @if ($setting->about_image_path)
                    <label class="inline-flex items-center gap-1.5 text-xs text-rose-600 cursor-pointer">
                        <input type="checkbox" name="remove_about_image" value="1" class="rounded border-slate-300">
                        Hapus foto tentang perusahaan
                    </label>
                @endif
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-4 pt-2">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tahun Pengalaman</label>
                <input type="number" name="years_experience" value="{{ old('years_experience', $setting->years_experience) }}" min="0" required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Sistem Dirilis</label>
                <input type="number" name="projects_completed" value="{{ old('projects_completed', $setting->projects_completed) }}" min="0" required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Hardware Terjual</label>
                <input type="number" name="hardware_sold" value="{{ old('hardware_sold', $setting->hardware_sold) }}" min="0" required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jumlah Klien</label>
                <input type="number" name="clients_count" value="{{ old('clients_count', $setting->clients_count) }}" min="0" required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
        </div>
    </div>

    <!-- Kontak & Footer -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-5">
        <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Informasi Kontak &amp; Footer</h2>

        <div class="grid gap-5 sm:grid-cols-3">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $setting->phone) }}"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">No. WhatsApp (Format 628...)</label>
                <input type="text" name="whatsapp" value="{{ old('whatsapp', $setting->whatsapp) }}"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email Resmi</label>
                <input type="email" name="email" value="{{ old('email', $setting->email) }}"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Kantor</label>
                <textarea name="address" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">{{ old('address', $setting->address) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jam Operasional</label>
                <input type="text" name="business_hours" value="{{ old('business_hours', $setting->business_hours) }}"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Teks Singkat Footer</label>
            <input type="text" name="footer_text" value="{{ old('footer_text', $setting->footer_text) }}"
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
        </div>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="rounded-xl bg-sky-600 px-6 py-3 text-sm font-bold text-white shadow-sm hover:bg-sky-500 transition cursor-pointer">
            Simpan Perubahan Profil
        </button>
    </div>
</form>
@endsection
