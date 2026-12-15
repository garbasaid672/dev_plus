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
        Schema::table('articles', function (Blueprint $table): void {
            if (! Schema::hasColumn('articles', 'gallery')) {
                $table->json('gallery')->nullable()->after('photo');
            }

            if (! Schema::hasColumn('articles', 'price')) {
                $table->decimal('price', 12, 2)->nullable()->after('excerpt');
            }

            if (! Schema::hasColumn('articles', 'variants')) {
                $table->json('variants')->nullable()->after('price');
            }

            if (! Schema::hasColumn('articles', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table): void {
            $columns = array_values(array_filter(
                ['gallery', 'price', 'variants', 'is_featured'],
                fn (string $column): bool => Schema::hasColumn('articles', $column),
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
