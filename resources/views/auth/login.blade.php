@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
        <div class="order-2 lg:order-1 flex items-center justify-center">
            <x-auth-phone-animation />
        </div>

        <div class="order-1 lg:order-2 bg-white rounded-2xl border border-slate-900/10 shadow-sm p-6 sm:p-8">
        <div class="mb-6">
            <h1 class="font-display text-2xl font-semibold text-[#1E293B]">Masuk ke RedMate</h1>
            <p class="text-sm text-slate-600 mt-1">Gunakan email atau username terdaftar untuk mengakses akun Anda</p>
        </div>

        <form action="{{ route('login.store') }}" method="POST" class="space-y-5" novalidate>
            @csrf

            <div>
                <label for="login-email" class="block text-sm font-medium text-[#1E293B] mb-1.5">
                    Email atau username <span class="text-[#B71C1C]" aria-hidden="true">*</span>
                </label>
                <input
                    type="text"
                    id="login-email"
                    name="email"
                    value="{{ old('email') }}"
                    autocomplete="username"
                    autocorrect="off"
                    autocapitalize="none"
                    spellcheck="false"
                    enterkeyhint="next"
                    required
                    @error('email') aria-invalid="true" aria-describedby="login-email-error" @enderror
                    class="w-full min-h-12 px-3.5 rounded-xl border {{ $errors->has('email') ? 'border-[#D32F2F]' : 'border-slate-300' }} bg-white text-base text-[#1E293B] placeholder:text-slate-400"
                    placeholder="pelatih@redmate.sch.id"
                >
                @error('email')
                    <p id="login-email-error" class="mt-1.5 text-xs text-[#B71C1C]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="login-password" class="block text-sm font-medium text-[#1E293B] mb-1.5">
                    Kata sandi <span class="text-[#B71C1C]" aria-hidden="true">*</span>
                </label>
                <div class="relative">
                    <input
                        type="password"
                        id="login-password"
                        name="password"
                        autocomplete="current-password"
                        enterkeyhint="done"
                        required
                        @error('password') aria-invalid="true" aria-describedby="login-password-error" @enderror
                        class="w-full min-h-12 pl-3.5 pr-24 rounded-xl border {{ $errors->has('password') ? 'border-[#D32F2F]' : 'border-slate-300' }} bg-white text-base text-[#1E293B]"
                    >
                    <button
                        type="button"
                        data-toggle-password="login-password"
                        aria-pressed="false"
                        aria-label="Tampilkan kata sandi"
                        class="absolute right-2 top-1/2 -translate-y-1/2 min-h-9 px-2.5 rounded-lg text-xs font-medium text-slate-600 hover:bg-slate-100 rm-transition"
                    >
                        <span data-eye-open>Lihat</span>
                        <span data-eye-closed class="hidden">Tutup</span>
                    </button>
                </div>
                @error('password')
                    <p id="login-password-error" class="mt-1.5 text-xs text-[#B71C1C]">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" id="remember" name="remember" value="1" class="w-4 h-4 accent-[#D32F2F] rounded">
                <label for="remember" class="text-sm text-slate-700">Ingat sesi saya</label>
            </div>

            <button type="submit" class="w-full min-h-12 rounded-xl bg-[#D32F2F] hover:bg-[#B71C1C] text-white font-medium text-sm rm-transition rm-btn">
                Masuk
            </button>
        </form>

        <p class="text-sm text-slate-600 text-center mt-6 pt-5 border-t border-slate-900/10">
            Belum memiliki akun anggota?
            <a href="{{ route('register') }}" class="font-medium text-[#B71C1C] hover:underline">Daftar murid</a>
        </p>
        </div>
    </div>
</div>
@endsection
