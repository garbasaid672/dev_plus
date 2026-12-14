<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Menu extends Model
{
    private const NAVIGATION_MENU_NAMES = [
        'home' => 'Accueil',
        'shop' => 'Tableau de bord boutique',
        'hr' => 'Tableau de bord RH',
        'wallet' => 'Wallet',
        'accounts' => 'Comptes',
        'orders' => 'Commandes',
        'articles' => 'Articles',
        'categories' => 'Catégories',
        'messages' => 'Messages',
        'ai_rules' => 'Réponses IA',
        'withdrawals' => 'Retraits',
        'appearance' => 'Personnalisation',
        'public_home' => 'Page d’accueil',
        'assistant_profile' => 'Paramètres',
    ];

    public function administrators(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'admin_assistant_menu_access', 'menu_id', 'admin_id')
            ->where('role', User::ROLE_ADMIN)
            ->withTimestamps();
    }

    public static function isGrantedToAssistants(string $navigationKey): bool
    {
        $menuName = self::NAVIGATION_MENU_NAMES[$navigationKey] ?? null;

        return $menuName !== null
            && self::query()
                ->where('name', $menuName)
                ->whereHas('administrators')
                ->exists();
    }
}
