@props(['dark' => false])

<div class="flex items-center gap-3">
    <img src="{{ asset('images/cibedug-logo.jpeg') }}" width="42" height="42"
        alt="Logo PT Cibedug 3 Sejahtera"
        class="h-[42px] w-[42px] shrink-0 rounded-xl object-cover shadow-sm ring-1 ring-black/10">
    <div class="leading-none">
        <div class="font-display text-[15px] font-bold leading-[23px] {{ $dark ? 'text-white' : 'text-ink' }}">
            PT Cibedug 3 Sejahtera
        </div>
        <div class="mt-px text-[10px] font-medium leading-[12px] tracking-[0.18em] {{ $dark ? 'text-brand-soft' : 'text-muted' }}">
            AGRI • WEB • IT
        </div>
    </div>
</div>
