<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const MENU_NAMES = [
        'Accueil',
        'Tableau de bord boutique',
        'Tableau de bord RH',
        'Wallet',
        'Retraits',
        'Commandes',
        'Articles',
        'Catégories',
        'Messages',
        'Réponses IA',
        'Personnalisation',
        'Page d’accueil',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach (self::MENU_NAMES as $name) {
            if (DB::table('menus')->where('name', $name)->exists()) {
                continue;
            }

            DB::table('menus')->insert([
                'name' => $name,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('menus')
            ->whereIn('name', self::MENU_NAMES)
            ->whereNotIn('id', DB::table('admin_assistant_menu_access')->select('menu_id'))
            ->delete();
    }
};
