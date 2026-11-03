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
        if (Schema::hasColumn('products', 'barcode')) {
            try {
                Schema::table('products', function (Blueprint $table) {
                    $table->dropIndex(['barcode']);
                });
            } catch (Throwable $e) {
                // Index may not exist or already dropped
            }

            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('barcode');
            });
        }

        if (Schema::hasColumn('product_units', 'barcode')) {
            Schema::table('product_units', function (Blueprint $table) {
                $table->dropColumn('barcode');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('barcode', 100)->nullable()->index()->after('name');
        });

        Schema::table('product_units', function (Blueprint $table) {
            $table->string('barcode', 100)->nullable()->after('cost_price');
        });
    }
};
