<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\UsesDashboardNavigationSettings;
use App\Models\User;
use App\Services\DashboardCustomization;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class DashboardAppearance extends Page
{
    use UsesDashboardNavigationSettings;

    protected static string $customNavigationKey = 'appearance';

    protected static ?string $title = 'Personnalisation du tableau de bord';

    protected static ?string $navigationLabel = 'Personnalisation';

    protected static string|\UnitEnum|null $navigationGroup = 'Gestion';

    protected static ?int $navigationSort = 3;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedPaintBrush;

    protected string $view = 'filament.pages.dashboard-appearance';

    /**
     * @var array<string, mixed>
     */
    public array $data = [];

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->isAdmin();
    }

    public function mount(DashboardCustomization $customization): void
    {
        abort_unless(
            DashboardCustomization::isAvailable(),
            503,
            'Exécutez php artisan migrate avant d’utiliser les paramètres de personnalisation.',
        );

        $this->data = $customization->all();
    }

    public function save(DashboardCustomization $customization): void
    {
        abort_unless(static::canAccess(), 403);

        $validated = $this->validate([
            'data' => ['required', 'array:brand_name,navigation_position,theme,groups,menus,dashboards'],
            'data.brand_name' => ['required', 'string', 'max:80'],
            'data.navigation_position' => ['required', 'in:sidebar,top'],
            'data.theme' => ['required', 'array:primary_color,sidebar_color,sidebar_accent_color,content_background_color'],
            'data.theme.primary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'data.theme.sidebar_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'data.theme.sidebar_accent_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'data.theme.content_background_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'data.groups' => ['required', 'array'],
            'data.groups.*' => ['required', 'string', 'max:80'],
            'data.menus' => ['required', 'array'],
            'data.menus.*' => ['required', 'array:label,visible,sort'],
            'data.menus.*.label' => ['required', 'string', 'max:60'],
            'data.menus.*.visible' => ['present', 'boolean'],
            'data.menus.*.sort' => ['required', 'integer', 'min:0', 'max:999'],
            'data.dashboards' => ['required', 'array'],
            'data.dashboards.*.sections' => ['required', 'array'],
            'data.dashboards.*.sections.*' => ['required', 'array:label,title,description,visible,sort'],
            'data.dashboards.*.sections.*.label' => ['required', 'string', 'max:60'],
            'data.dashboards.*.sections.*.title' => ['required', 'string', 'max:120'],
            'data.dashboards.*.sections.*.description' => ['nullable', 'string', 'max:255'],
            'data.dashboards.*.sections.*.visible' => ['present', 'boolean'],
            'data.dashboards.*.sections.*.sort' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $customization->save($validated['data']);
        $this->data = $customization->all();

        Notification::make()
            ->title('Personnalisation enregistrée')
            ->success()
            ->send();
    }

    public function resetToDefaults(DashboardCustomization $customization): void
    {
        abort_unless(static::canAccess(), 403);

        $customization->save(DashboardCustomization::defaults());
        $this->data = $customization->all();

        Notification::make()
            ->title('Présentation par défaut restaurée')
            ->success()
            ->send();
    }
}
