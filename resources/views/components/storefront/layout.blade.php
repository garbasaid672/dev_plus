@props([
    'title' => null,
    'description' => 'Sarahluxury ABAYA — Maison contemporaine de mode orientale féminine et de haute parfumerie.',
    'darkHeader' => false,
    'categories' => collect(),
])

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ $description }}">

        <title>{{ $title ? $title.' — '.config('shop.brand_name') : config('shop.brand_name').' — '.config('shop.tagline') }}</title>

        <script>
            (function () {
                try {
                    var theme = localStorage.getItem('filament:theme:mode');
                    if (!theme) {
                        var cookie = document.cookie.match(/(?:^|; )theme=(dark|light)(?:;|$)/);
                        theme = cookie ? cookie[1] : null;
                    }
                    if (theme === 'dark' || (theme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                        document.documentElement.classList.add('dark');
                    }
                } catch (e) { /* thème par défaut : clair */ }
            })();
            window.toggleTheme = function () {
                var next = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
                try { localStorage.setItem('filament:theme:mode', next); } catch (e) {}
                document.cookie = 'theme=' + next + '; path=/; max-age=31536000; SameSite=Lax';
                document.documentElement.classList.toggle('dark', next === 'dark');
                window.dispatchEvent(new CustomEvent('theme-changed', { detail: next }));
            };
        </script>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen flex flex-col bg-[#F8F6F1] text-[#0A0A0A] dark:bg-[#0A0A0A] dark:text-[#F8F6F1] antialiased">
        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:bg-[#0A0A0A] focus:px-4 focus:py-2 focus:text-xs focus:uppercase focus:tracking-widest focus:text-[#F8F6F1]"
        >
            Aller au contenu principal
        </a>

        <x-storefront.header :dark="$darkHeader" :categories="$categories" />

        <main id="main-content" class="flex-1">
            {{ $slot }}
        </main>

        <x-storefront.footer :categories="$categories" />
    </body>
</html>
