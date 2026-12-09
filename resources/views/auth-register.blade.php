@extends('layouts.admin')

@section('title', 'Daftar Akun | PT Cibedug 3 Sejahtera')

@section('body')
    <div class="grid min-h-screen lg:grid-cols-2">
        <div class="relative hidden overflow-hidden bg-sidebar lg:flex lg:flex-col lg:justify-between lg:p-12">
            <img src="{{ asset('images/figma/hero.png') }}"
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
                    Kenali Produk, Layanan &amp; Informasi Kami
                </h2>
                <p class="mt-4 text-[13px] leading-6 text-brand-soft">
                    Buat akun untuk melanjutkan ke website PT Cibedug 3 Sejahtera.
                </p>
            </div>

            <div class="relative z-10 text-[11px] text-brand-soft">
                &copy; {{ date('Y') }} PT Cibedug 3 Sejahtera &bull; Agri &bull; Web &bull; IT
            </div>
        </div>

        <div class="flex items-center justify-center bg-mist px-5 py-10 sm:px-10">
            <div class="w-full max-w-[430px]">
                <div class="mb-8 flex justify-center lg:hidden">
                    <x-brand />
                </div>

                <div class="card p-7 sm:p-8">
                    <span class="section-kicker">Buat Akun</span>
                    <h1 class="mt-2 font-display text-[26px] font-bold leading-tight text-ink">
                        Daftar Akun Baru
                    </h1>
                    <p class="mt-2 text-[13px] leading-5 text-muted">
                        Isi data berikut untuk membuat akun. Setelah berhasil, masuk untuk melanjutkan.
                    </p>

                    @if ($errors->any())
                        <div class="mt-6 rounded-lg bg-danger-bg px-4 py-3 text-[12px] text-danger" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('register.post') }}" method="POST" class="mt-6 space-y-5">
                        @csrf

                        <div>
                            <label for="name" class="field-label">Nama</label>
                            <input id="name" name="name" type="text" autocomplete="name"
                                value="{{ old('name') }}"
                                class="input @error('name') border-danger @enderror"
                                placeholder="Nama lengkap" required autofocus>
                            @error('name')
                                <p class="mt-1 text-[11px] text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="field-label">Email</label>
                            <input id="email" name="email" type="email" autocomplete="email"
                                value="{{ old('email') }}"
                                class="input @error('email') border-danger @enderror"
                                placeholder="nama@email.com" required>
                            @error('email')
                                <p class="mt-1 text-[11px] text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="field-label">Password</label>
                            <input id="password" name="password" type="password" autocomplete="new-password"
                                class="input @error('password') border-danger @enderror"
                                placeholder="Minimal 8 karakter" required>
                            @error('password')
                                <p class="mt-1 text-[11px] text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="field-label">Konfirmasi Password</label>
                            <input id="password_confirmation" name="password_confirmation" type="password"
                                autocomplete="new-password" class="input"
                                placeholder="Ulangi password" required>
                        </div>

                        <button type="submit" class="btn-primary w-full">
                            Daftar
                            <img src="{{ asset('images/figma/arrow-right.svg') }}" width="17" height="17" alt="">
                        </button>
                    </form>

                    <p class="mt-5 text-center text-[12px] text-muted">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="font-semibold text-brand hover:text-brand-dark">Masuk</a>
                    </p>
                </div>

                <div class="mt-6 flex justify-center text-[11px] text-muted">
                    <span>&copy; {{ date('Y') }} PT Cibedug 3 Sejahtera</span>
                </div>
            </div>
        </div>
    </div>
@endsection
