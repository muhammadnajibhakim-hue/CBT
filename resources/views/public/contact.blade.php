@extends('layouts.app')

@section('title', 'Kontak | PT Cibedug 3 Sejahtera')

@section('navbar')
    @include('components.navbar')
@endsection

@section('content')
    <x-public-hero
        mark="Kontak"
        title="Mari mulai percakapan"
        description="Siap memulai proyek bersama kami? Hubungi tim kami melalui formulir kontak untuk konsultasi dan diskusi kebutuhan Anda."
    />

    <section class="section-pad bg-white">
        <div class="page-shell">
            <div class="grid min-w-0 gap-8 lg:grid-cols-[minmax(0,400px)_minmax(0,1fr)] lg:gap-12">
                <div>
                    <span class="section-kicker">Kontak Kami</span>
                    <h2 class="section-title">Informasi Kontak</h2>
                    <p class="section-subtitle">
                        Kami siap membantu Anda melalui informasi kontak di bawah ini.
                    </p>

                    <div class="mt-8 space-y-5 sm:mt-[60px]">
                        @php
                            $contactDetails = [
                                [
                                    'label' => 'Alamat',
                                    'value' => 'Cibedug, Ciawi, Bogor, Jawa Barat',
                                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>',
                                ],
                                [
                                    'label' => 'Telepon',
                                    'value' => '+62 802-0000-0090',
                                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 011 .784l.64 3.24a2 2 0 01-.547 1.81l-.64.54a13 13 0 005.394 5.394l.54-.64a2 2 0 011.81-.547l3.24.64a1 1 0 01.784 1V18a2 2 0 01-2 2h-1.5C9.42 20 4 14.58 4 7.5V6a2 2 0 01-1-2z"></path>',
                                ],
                                [
                                    'label' => 'Email',
                                    'value' => 'info@cibedug3sejahtera',
                                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>',
                                ],
                            ];
                        @endphp

                        @foreach ($contactDetails as $detail)
                            <div class="flex items-start gap-4">
                                <svg class="h-5 w-5 shrink-0 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    {!! $detail['icon'] !!}
                                </svg>
                                <div>
                                    <div class="text-[11px] font-semibold leading-[15px] text-forest">
                                        {{ $detail['label'] }}
                                    </div>
                                    <div class="mt-[3px] text-[12px] leading-4 text-muted">
                                        {{ $detail['value'] }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="card min-w-0 p-4 sm:p-6 lg:p-[30px]">
                    @if (session('success'))
                        <div class="status-success mb-6" role="status">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    @else
                        <div class="status-success">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>Pesan Anda akan kami balas dalam 1x24 jam kerja.</span>
                        </div>
                    @endif

                    <h3 class="mt-[36px] font-display text-[18px] font-semibold leading-8 text-ink">
                        Kirim Pesan
                    </h3>

                    <form action="{{ route('contact.store') }}" method="POST" class="mt-[16px] space-y-[20px]">
                        @csrf

                        <div>
                            <label for="contact-name" class="field-label">Nama Lengkap</label>
                            <input id="contact-name" type="text" name="nama" value="{{ old('nama') }}"
                                class="input @error('nama') border-danger @enderror"
                                placeholder="Masukkan nama Anda" required>
                            @error('nama')
                                <p class="mt-1 text-[11px] text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="contact-email" class="field-label">Email</label>
                                <input id="contact-email" type="email" name="email" value="{{ old('email') }}"
                                    class="input @error('email') border-danger @enderror"
                                    placeholder="nama@email.com" required>
                                @error('email')
                                    <p class="mt-1 text-[11px] text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="contact-phone" class="field-label">No. HP / WhatsApp (Opsional)</label>
                                <input id="contact-phone" type="text" name="no_hp" value="{{ old('no_hp') }}"
                                    class="input @error('no_hp') border-danger @enderror"
                                    placeholder="0812xxxxxxxx">
                                @error('no_hp')
                                    <p class="mt-1 text-[11px] text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="contact-subject" class="field-label">Subjek</label>
                            <input id="contact-subject" type="text" name="subjek"
                                value="{{ old('subjek', request('subjek')) }}"
                                class="input @error('subjek') border-danger @enderror"
                                placeholder="Subjek pesan" required>
                            @error('subjek')
                                <p class="mt-1 text-[11px] text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="contact-message" class="field-label">Pesan</label>
                            <textarea id="contact-message" name="pesan" rows="4"
                                class="input h-[112px] py-3 @error('pesan') border-danger @enderror"
                                placeholder="Tulis pesan Anda di sini" required>{{ old('pesan') }}</textarea>
                            @error('pesan')
                                <p class="mt-1 text-[11px] text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn-primary w-full px-0 sm:w-[152px]">
                            Kirim Pesan
                            <svg class="h-[17px] w-[17px]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>

            <div class="map-panel mt-8">
                <div class="flex flex-col items-center px-4">
                    <svg class="h-[30px] w-[30px] text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                    </svg>
                    <p class="mt-[9px] font-display text-[14px] font-semibold text-ink">Peta Lokasi PT Cibedug 3 Sejahtera</p>
                    <p class="mt-1 text-[12px] text-muted">Cibedug, Kabupaten Cirebon, Jawa Barat</p>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('footer')
    @include('components.footer')
@endsection
