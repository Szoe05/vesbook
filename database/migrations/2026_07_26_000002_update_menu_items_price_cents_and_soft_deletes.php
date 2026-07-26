<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            if (! Schema::hasColumn('menu_items', 'price_cents')) {
                $table->unsignedBigInteger('price_cents')->default(0)->after('price');
            }
            if (! Schema::hasColumn('menu_items', 'deleted_at')) {
                $table->softDeletes();
            }
            $table->index('is_available');
            $table->index('price_cents');
        });

        // Convert existing decimal price values to integer cents.
        if (Schema::hasColumn('menu_items', 'price')) {
            DB::table('menu_items')->update([
                'price_cents' => DB::raw('ROUND(price * 100)'),
            ]);
        }

        Schema::table('menu_items', function (Blueprint $table) {
            if (Schema::hasColumn('menu_items', 'price')) {
                $table->dropColumn('price');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            if (! Schema::hasColumn('menu_items', 'price')) {
                $table->decimal('price', 10, 2)->default(0)->after('description');
            }
        });

        if (Schema::hasColumn('menu_items', 'price_cents')) {
            DB::table('menu_items')->update([
                'price' => DB::raw('price_cents / 100.0'),
            ]);
        }

        Schema::table('menu_items', function (Blueprint $table) {
            if (Schema::hasColumn('menu_items', 'price_cents')) {
                $table->dropColumn('price_cents');
            }
            if (Schema::hasColumn('menu_items', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};
