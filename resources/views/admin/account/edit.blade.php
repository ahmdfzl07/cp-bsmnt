@extends('layouts.admin')

@section('page-title', 'Pengaturan Akun Admin')

@section('content')
<div class="max-w-2xl">
    <form method="POST" action="{{ route('admin.account.update') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Admin *</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email Login *</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
        </div>

        <div class="border-t border-slate-100 pt-4">
            <h3 class="text-sm font-bold text-slate-900">Ubah Kata Sandi (Opsional)</h3>
            <p class="text-xs text-slate-500 mb-4">Kosongkan kolom di bawah jika tidak ingin mengubah kata sandi.</p>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi Saat Ini</label>
                    <input type="password" name="current_password"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi Baru</label>
                        <input type="password" name="new_password"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" name="new_password_confirmation"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-sky-500 focus:outline-none">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end border-t border-slate-100 pt-4">
            <button type="submit" class="rounded-xl bg-sky-600 px-6 py-2.5 text-sm font-bold text-white hover:bg-sky-500 transition cursor-pointer">
                Simpan Pengaturan Akun
            </button>
        </div>
    </form>
</div>
@endsection
