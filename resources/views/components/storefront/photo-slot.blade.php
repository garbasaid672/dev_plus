@props([
    'src' => null,
    'alt' => 'Sarahluxury ABAYA',
    'ratio' => 'aspect-[3/4]',
    'slotCode' => null,
    'caption' => null,
    'theme' => 'light',
    'eager' => false,
    'width' => 1200,
    'height' => 1600,
    'imgClass' => '',
])

@php
    $isDark = $theme === 'dark';
    $surfaceClass = $isDark
        ? 'bg-[#141311] text-[#F8F6F1]/75 border border-white/10'
        : 'bg-[#ECE7DD] text-[#0A0A0A]/70 border border-[#0A0A0A]/10';
    $lineColor = $isDark ? 'bg-[#D4AF7C]/50' : 'bg-[#0A0A0A]/25';
@endphp

<div {{ $attributes->merge(['class' => "photo-frame w-full {$ratio} " . ($src ? ($isDark ? 'bg-[#141311]' : 'bg-[#ECE7DD]') : $surfaceClass)]) }}>
    @if ($src)
        <img
            src="{{ $src }}"
            alt="{{ $alt }}"
            width="{{ $width }}"
            height="{{ $height }}"
            loading="{{ $eager ? 'eager' : 'lazy' }}"
            decoding="async"
            @if ($eager) fetchpriority="high" @endif
            class="h-full w-full object-cover {{ $imgClass }}"
        >
    @else
        <div class="relative flex h-full w-full flex-col justify-between p-5 sm:p-7 select-none">
            {{-- Subtle editorial registration hairlines --}}
            <span class="pointer-events-none absolute top-4 left-4 h-3 w-px {{ $lineColor }}"></span>
            <span class="pointer-events-none absolute top-4 left-4 h-px w-3 {{ $lineColor }}"></span>
            <span class="pointer-events-none absolute right-4 bottom-4 h-3 w-px {{ $lineColor }}"></span>
            <span class="pointer-events-none absolute right-4 bottom-4 h-px w-3 {{ $lineColor }}"></span>

            <div class="flex items-center justify-between gap-3">
                <span class="editorial-kicker text-[10px] {{ $isDark ? 'text-[#D4AF7C]' : 'text-[#6E685F]' }}">
                    {{ $slotCode ?? 'VISUEL ÉDITORIAL' }}
                </span>
                <span class="text-[10px] tracking-[0.2em] uppercase {{ $isDark ? 'text-white/35' : 'text-[#0A0A0A]/35' }}">
                    {{ str_replace(['aspect-[', ']'], '', $ratio) }}
                </span>
            </div>

            <div class="my-auto max-w-[26ch]">
                <p class="font-serif text-lg sm:text-xl italic leading-snug {{ $isDark ? 'text-[#F8F6F1]/85' : 'text-[#0A0A0A]/80' }}">
                    {{ $caption ?? $alt }}
                </p>
            </div>

            <div class="flex items-center justify-between border-t pt-3 {{ $isDark ? 'border-white/10 text-white/40' : 'border-[#0A0A0A]/10 text-[#0A0A0A]/45' }}">
                <span class="text-[10px] tracking-[0.18em] uppercase">Emplacement prêt pour shooting</span>
                <span class="h-1.5 w-1.5 rounded-full bg-[#D4AF7C]"></span>
            </div>
        </div>
    @endif
</div>
