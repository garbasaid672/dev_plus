<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $content['title'] }} - DEV_PLUS</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body
        class="flex min-h-screen flex-col"
        style="background-color: {{ $content['theme']['background_color'] }}; color: {{ $content['theme']['text_color'] }};"
    >
        @if ($isPreview)
            <div class="bg-amber-100 px-4 py-3 text-center text-sm font-medium text-amber-950">
                Aperçu du brouillon — cette version n’est pas encore visible aux visiteurs.
            </div>
        @endif

        <header class="mx-auto flex w-full max-w-6xl flex-wrap items-center justify-between gap-4 px-5 py-6">
            <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight">DEV_PLUS</a>
            <nav aria-label="Navigation principale" class="flex flex-wrap items-center gap-4">
                @foreach ($content['menu_links'] as $menuLink)
                    @if ($menuLink['location'] === 'header')
                        <a
                            href="{{ $menuLink['url'] }}"
                            @if ($menuLink['is_external'])
                                target="_blank"
                                rel="noopener noreferrer"
                            @endif
                            class="text-sm font-medium underline underline-offset-4"
                        >
                            {{ $menuLink['label'] }}
                        </a>
                    @endif
                @endforeach
            </nav>
        </header>

        <main class="mx-auto flex w-full max-w-6xl flex-1 flex-col gap-10 px-5 pb-16">
            <section class="rounded-3xl px-6 py-16 text-center shadow-sm sm:px-12 sm:py-24">
                <div class="mx-auto flex max-w-3xl flex-col items-center gap-6">
                    <h1 class="text-4xl font-bold tracking-tight sm:text-6xl">{{ $content['title'] }}</h1>
                    @if (filled($content['description']))
                        <p class="max-w-2xl whitespace-pre-line text-lg opacity-80 sm:text-xl">{{ $content['description'] }}</p>
                    @endif
                    @if (filled($content['button_label']) && filled($content['button_url']))
                        <a
                            href="{{ $content['button_url'] }}"
                            @if ($content['button_is_external'] ?? false)
                                target="_blank"
                                rel="noopener noreferrer"
                            @endif
                            class="rounded-xl px-6 py-3 font-semibold text-white shadow-sm transition hover:opacity-90"
                            style="background-color: {{ $content['theme']['accent_color'] }};"
                        >
                            {{ $content['button_label'] }}
                        </a>
                    @endif
                </div>
            </section>

            @if (collect($content['images'] ?? [])->contains(fn ($url): bool => filled($url)))
                <section class="grid gap-6 sm:grid-cols-2">
                    @foreach ([
                        'hero_image' => 'Image principale',
                        'abaya_image' => 'Image abaya',
                        'fabric_image' => 'Image tissu',
                        'perfume_image' => 'Image parfum',
                        'scent_image' => 'Image ambiance parfum',
                    ] as $imageKey => $imageLabel)
                        @if (! empty($content['images'][$imageKey] ?? null))
                            <figure>
                                <img
                                    src="{{ $content['images'][$imageKey] }}"
                                    alt="{{ $imageLabel }}"
                                    loading="lazy"
                                    class="max-h-[28rem] w-full rounded-2xl object-cover"
                                >
                                <figcaption class="mt-2 text-center text-sm opacity-70">{{ $imageLabel }}</figcaption>
                            </figure>
                        @endif
                    @endforeach
                </section>
            @endif

            @foreach ($content['blocks'] as $block)
                <section class="rounded-3xl bg-white/80 p-6 shadow-sm sm:p-10">
                    @if (filled($block['title'] ?? null))
                        <h2 class="mb-5 text-2xl font-semibold">{{ $block['title'] }}</h2>
                    @endif

                    @if (($block['type'] ?? null) === 'text')
                        @if (filled($block['text'] ?? null))
                            <p class="whitespace-pre-line leading-8">{{ $block['text'] }}</p>
                        @endif
                    @elseif (($block['type'] ?? null) === 'button' && filled($block['button_url'] ?? null))
                        <a
                            href="{{ $block['button_url'] }}"
                            @if ($block['button_is_external'] ?? false)
                                target="_blank"
                                rel="noopener noreferrer"
                            @endif
                            class="inline-flex rounded-xl px-6 py-3 font-semibold text-white shadow-sm transition hover:opacity-90"
                            style="background-color: {{ $content['theme']['accent_color'] }};"
                        >
                            {{ $block['title'] }}
                        </a>
                    @elseif (($block['type'] ?? null) === 'image' && filled($block['media_url'] ?? null))
                        <img
                            src="{{ $block['media_url'] }}"
                            alt="{{ $block['title'] ?? '' }}"
                            loading="lazy"
                            class="mx-auto max-h-[42rem] w-full rounded-2xl object-cover"
                        >
                    @elseif (($block['type'] ?? null) === 'video' && filled($block['media_url'] ?? null))
                        <video controls preload="metadata" class="mx-auto max-h-[42rem] w-full rounded-2xl">
                            <source src="{{ $block['media_url'] }}" type="{{ $block['media_mime'] }}">
                            Votre navigateur ne prend pas en charge la lecture vidéo.
                        </video>
                    @endif
                </section>
            @endforeach
        </main>

        <footer class="mt-auto border-t border-current/15">
            <div class="mx-auto flex w-full max-w-6xl flex-wrap items-center justify-between gap-4 px-5 py-6">
                <span class="text-sm opacity-70">© {{ now()->year }} DEV_PLUS</span>
                <nav aria-label="Navigation de pied de page" class="flex flex-wrap items-center gap-4">
                    @foreach ($content['menu_links'] as $menuLink)
                        @if ($menuLink['location'] === 'footer')
                            <a
                                href="{{ $menuLink['url'] }}"
                                @if ($menuLink['is_external'])
                                    target="_blank"
                                    rel="noopener noreferrer"
                                @endif
                                class="text-sm font-medium underline underline-offset-4"
                            >
                                {{ $menuLink['label'] }}
                            </a>
                        @endif
                    @endforeach
                </nav>
            </div>
        </footer>
    </body>
</html>
