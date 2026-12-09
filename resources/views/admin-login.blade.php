@extends('layouts.admin')

@section('title', 'Masuk | PT Cibedug 3 Sejahtera')

@section('body')
    <div class="grid min-h-screen lg:grid-cols-2">
        {{-- Sisi Kiri: Visual Perusahaan --}}
        <div class="relative hidden overflow-hidden bg-sidebar lg:flex lg:flex-col lg:justify-between lg:p-12">
            <img src="{{ asset('https://i.pinimg.com/1200x/70/5d/1c/705d1c692630f6f9847b3cc6b5e73a17.jpg') }}"
                alt="Aktivitas Pertanian PT Cibedug 3 Sejahtera"
                class="absolute inset-0 h-full w-full object-cover opacity-30">

            <div class="relative z-10">
                <x-brand dark />
            </div>

            <div class="relative z-10 max-w-[460px] text-white">
                <span class="inline-flex rounded-full bg-white/15 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-brand-soft">
                    Portal Akun
                </span>
                <h2 class="mt-4 font-display text-[32px] font-bold leading-[1.2]">
                    Akses informasi dan layanan PT Cibedug 3 Sejahtera
                </h2>
                <p class="mt-4 text-[13px] leading-6 text-brand-soft">
                    Masuk atau buat akun untuk melanjutkan ke website PT Cibedug 3 Sejahtera.
                </p>
            </div>

            <div class="relative z-10 text-[11px] text-brand-soft">
                &copy; {{ date('Y') }} PT Cibedug 3 Sejahtera &bull; Agri &bull; Web &bull; IT
            </div>
        </div>

        {{-- Sisi Kanan: Form Masuk --}}
        <div class="flex items-center justify-center bg-mist px-5 py-10 sm:px-10">
            <div class="w-full max-w-[430px]">
                <div class="mb-8 flex justify-center lg:hidden">
                    <x-brand />
                </div>

                <div class="card p-7 sm:p-8">
                    <span class="section-kicker">Portal Akun</span>
                    <h1 class="mt-2 font-display text-[26px] font-bold leading-tight text-ink">
                        Masuk ke Akun
                    </h1>
                    <p class="mt-2 text-[13px] leading-5 text-muted">
                        Masukkan email dan password untuk melanjutkan.
                    </p>

                    @if (session('success'))
                        <div class="mt-6 flex items-start gap-3 rounded-xl border border-brand/20 bg-success-bg px-4 py-3 text-[12px] leading-5 text-brand-dark" role="status">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6"></path>
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-6 rounded-lg bg-danger-bg px-4 py-3 text-[12px] text-danger" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST" class="mt-6 space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="field-label">Email</label>
                            <input id="email" name="email" type="email" autocomplete="username"
                                value="{{ old('email') }}"
                                class="input @error('email') border-danger @enderror"
                                placeholder="nama@email.com" required autofocus>
                            @error('email')
                                <p class="mt-1 text-[11px] text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="field-label">Password</label>
                            <div class="relative">
                                <input id="password" name="password" type="password" autocomplete="current-password"
                                    class="input pr-11 @error('password') border-danger @enderror"
                                    placeholder="Masukkan password" required>
                                <button type="button"
                                    data-toggle-password="password"
                                    aria-label="Tampilkan atau sembunyikan password"
                                    aria-pressed="false"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-muted hover:text-brand">
                                    <svg data-eye-open class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    <svg data-eye-closed class="hidden h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1 text-[11px] text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <label class="flex items-center gap-2 text-[12px] text-muted">
                            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-line text-brand focus:ring-brand" @checked(old('remember'))>
                            Ingat saya
                        </label>

                        <button type="submit" class="btn-primary w-full">
                            Masuk
                            <img src="{{ asset('images/figma/arrow-right.svg') }}" width="17" height="17" alt="">
                        </button>
                    </form>

                    <p class="mt-5 text-center text-[12px] text-muted">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="font-semibold text-brand hover:text-brand-dark">Daftar sekarang</a>
                    </p>
                </div>

                <div class="mt-6 flex justify-center text-[11px] text-muted">
                    <span>&copy; {{ date('Y') }} PT Cibedug 3 Sejahtera</span>
                </div>
            </div>
        </div>
    </div>
@endsection
