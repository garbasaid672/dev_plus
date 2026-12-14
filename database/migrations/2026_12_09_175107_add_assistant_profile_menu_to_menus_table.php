<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::table('menus')->where('name', 'Paramètres')->exists()) {
            return;
        }

        DB::table('menus')->insert([
            'name' => 'Paramètres',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('menus')
            ->where('name', 'Paramètres')
            ->whereNotIn('id', DB::table('admin_assistant_menu_access')->select('menu_id'))
            ->delete();
    }
};
