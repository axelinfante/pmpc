<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            if (!Schema::hasColumn('items', 'secundario')) {
                $table->enum('secundario', ['Si', 'No'])
                      ->default('No')
                      ->after('importado');
            }

            if (!Schema::hasColumn('items', 'extra_datos')) {
                $table->json('extra_datos')
                      ->nullable()
                      ->after('item_name');
            }
        });
    
   }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            if (Schema::hasColumn('items', 'secundario')) {
                $table->dropColumn('secundario');
            }

            if (Schema::hasColumn('items', 'extra_datos')) {
                $table->dropColumn('extra_datos');
            }
        });
    }
};