<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\PublicHomePage;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublicHomeController extends Controller
{
    public function __invoke(): View
    {
        $publishedContent = PublicHomePage::query()->find(1)?->published_content;

        if ($publishedContent === null) {
            return view('welcome');
        }

        return $this->renderPage($publishedContent);
    }

    public function preview(): View|RedirectResponse
    {
        $user = auth()->user();

        abort_unless(
            $user instanceof User
            && ($user->isAdmin() || ($user->isAssistant() && Menu::isGrantedToAssistants('public_home'))),
            403,
        );

        $page = PublicHomePage::query()->find(1);
        $draftContent = $page?->draft_content;
        $publishedContent = $page?->published_content;

        // Aucun brouillon distinct du contenu publié : montrer la page d’accueil actuelle.
        if ($draftContent === null || $draftContent == $publishedContent) {
            return redirect()->route('home');
        }

        // Brouillon modifié : afficher la vraie page d’accueil avec les images et
        // les articles du brouillon, exactement comme les visiteurs la verront après publication.
        return app(StorefrontController::class)->home($draftContent, isPreview: true);
    }

    /**
     * @param  array<string, mixed>  $content
     */
    private function renderPage(array $content, bool $isPreview = false): View
    {
        $defaults = PublicHomePage::defaultContent();
        $theme = is_array($content['theme'] ?? null) ? $content['theme'] : [];

        foreach ($defaults['theme'] as $key => $defaultColor) {
            $color = $theme[$key] ?? null;
            $theme[$key] = is_string($color) && preg_match('/^#[0-9A-Fa-f]{6}$/', $color)
                ? $color
                : $defaultColor;
        }

        $blocks = array_values(array_filter(
            is_array($content['blocks'] ?? null) ? $content['blocks'] : [],
            fn (mixed $block): bool => is_array($block)
                && in_array($block['type'] ?? null, ['text', 'image', 'video', 'button'], true),
        ));

        $menuLinks = [];

        foreach (is_array($content['menu_links'] ?? null)
            ? $content['menu_links']
            : $defaults['menu_links'] as $menuLink) {
            if (! is_array($menuLink)
                || ! is_string($menuLink['label'] ?? null)
                || blank($menuLink['label'])
                || ! in_array($menuLink['location'] ?? null, ['header', 'footer'], true)
                || ! $this->isSafeLink($menuLink['url'] ?? null)) {
                continue;
            }

            $url = $menuLink['url'];
            $menuLinks[] = [
                'label' => $menuLink['label'],
                'url' => $url,
                'location' => $menuLink['location'],
                'is_external' => filter_var($url, FILTER_VALIDATE_URL) !== false,
            ];
        }

        foreach ($blocks as &$block) {
            if ($block['type'] === 'button') {
                $buttonUrl = $block['button_url'] ?? '';
                $block['button_url'] = $this->isSafeLink($buttonUrl) ? $buttonUrl : '';
                $block['button_is_external'] = is_string($block['button_url'])
                    && filter_var($block['button_url'], FILTER_VALIDATE_URL) !== false;

                continue;
            }

            if (! in_array($block['type'], ['image', 'video'], true)) {
                continue;
            }

            $directory = $block['type'] === 'image' ? 'public-home/images/' : 'public-home/videos/';
            $path = $block['media_path'] ?? null;

            $block['media_url'] = is_string($path)
                && Str::startsWith($path, $directory)
                && ! Str::contains($path, '..')
                && Storage::disk('public')->exists($path)
                    ? Storage::disk('public')->url($path)
                    : null;

            if ($block['type'] === 'video') {
                $block['media_mime'] = is_string($path) && Str::endsWith($path, '.webm')
                    ? 'video/webm'
                    : 'video/mp4';
            }
        }
        unset($block);

        $buttonUrl = $content['button_url'] ?? '';
        $content['button_url'] = $this->isSafeLink($buttonUrl) ? $buttonUrl : '';
        $content['title'] = is_string($content['title'] ?? null)
            ? $content['title']
            : $defaults['title'];
        $content['description'] = is_string($content['description'] ?? null)
            ? $content['description']
            : '';
        $content['button_label'] = is_string($content['button_label'] ?? null)
            ? $content['button_label']
            : '';
        $content['button_is_external'] = is_string($content['button_url'])
            && filter_var($content['button_url'], FILTER_VALIDATE_URL) !== false;

        $images = [];

        foreach (array_keys($defaults['images']) as $imageKey) {
            $path = $content['images'][$imageKey] ?? null;
            $images[$imageKey] = is_string($path)
                && Str::startsWith($path, 'public-home/images/')
                && Storage::disk('public')->exists($path)
                ? Storage::disk('public')->url($path)
                : null;
        }

        return view('public-home', [
            'content' => [
                ...$defaults,
                ...$content,
                'theme' => $theme,
                'images' => $images,
                'menu_links' => $menuLinks,
                'blocks' => $blocks,
            ],
            'isPreview' => $isPreview,
        ]);
    }

    private function isSafeLink(mixed $url): bool
    {
        if (! is_string($url) || $url === '') {
            return false;
        }

        $isInternalPath = Str::startsWith($url, '/') && ! Str::startsWith($url, '//');
        $isExternalUrl = filter_var($url, FILTER_VALIDATE_URL) !== false
            && in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true);

        return $isInternalPath || $isExternalUrl;
    }
}
