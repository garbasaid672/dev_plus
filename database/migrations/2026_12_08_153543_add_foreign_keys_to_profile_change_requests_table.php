<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('profile_change_request')) {
            return;
        }

        $foreignKeys = Schema::getForeignKeys('profile_change_request');
        $hasAdminForeignKey = in_array(['admin_id'], array_column($foreignKeys, 'columns'), true);

        if (! $hasAdminForeignKey) {
            Schema::table('profile_change_request', function (Blueprint $table) {
                $table->foreign('admin_id')->references('id')->on('users')->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('profile_change_request')) {
            return;
        }

        $foreignKeys = Schema::getForeignKeys('profile_change_request');
        $hasAdminForeignKey = in_array(['admin_id'], array_column($foreignKeys, 'columns'), true);

        if ($hasAdminForeignKey) {
            Schema::table('profile_change_request', function (Blueprint $table) {
                $table->dropForeign(['admin_id']);
            });
        }
    }
};
