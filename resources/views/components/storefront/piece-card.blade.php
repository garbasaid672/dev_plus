@props([
    'article',
    'ratio' => 'aspect-[3/4]',
    'eager' => false,
    'theme' => 'light',
])

@php
    $isDark = $theme === 'dark';
    $startingPrice = $article->startingPrice();
    $formattedPrice = \App\Models\Article::formatAmount($startingPrice);
    $variantCount = count($article->normalizedVariants());
@endphp

<article class="group flex flex-col">
    <a href="{{ route('product.show', $article->slug) }}" class="block focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#D4AF7C]">
        <x-storefront.photo-slot
            :src="$article->coverUrl()"
            :alt="$article->title"
            :ratio="$ratio"
            :slot-code="$article->category?->name ?? 'PIÈCE'"
            :caption="$article->title"
            :theme="$theme"
            :eager="$eager"
        />

        <div class="mt-4 flex items-baseline justify-between gap-4">
            <div class="min-w-0">
                @if ($article->category)
                    <p class="editorial-kicker text-[10px] {{ $isDark ? 'text-[#D4AF7C]' : 'text-[#6E685F]' }}">
                        {{ $article->category->name }}
                    </p>
                @endif
                <h3 class="mt-1 font-serif text-xl sm:text-2xl leading-tight tracking-[-0.01em] transition-colors duration-300 {{ $isDark ? 'text-[#F8F6F1] group-hover:text-[#D4AF7C]' : 'text-[#0A0A0A] group-hover:text-[#6E685F]' }}">
                    {{ $article->title }}
                </h3>
            </div>

            <div class="shrink-0 text-right">
                <p class="text-xs sm:text-sm font-medium tracking-wide {{ $isDark ? 'text-[#F8F6F1]/90' : 'text-[#0A0A0A]' }}">
                    @if ($formattedPrice)
                        @if ($variantCount > 1)
                            <span class="text-[11px] font-normal {{ $isDark ? 'text-white/50' : 'text-[#6E685F]' }}">Dès</span>
                        @endif
                        {{ $formattedPrice }}
                    @else
                        <span class="text-xs font-normal {{ $isDark ? 'text-white/55' : 'text-[#6E685F]' }}">Sur demande</span>
                    @endif
                </p>
            </div>
        </div>

        @if ($article->excerpt)
            <p class="mt-2 line-clamp-2 text-xs sm:text-sm leading-relaxed {{ $isDark ? 'text-white/60' : 'text-[#6E685F]' }}">
                {{ $article->excerpt }}
            </p>
        @endif
    </a>
</article>
