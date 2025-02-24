<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pokemons', function (Blueprint $table) {
            if (!Schema::hasColumn('pokemons', 'primary_type_id')) {
                $table->foreignId('primary_type_id')->default(1)->constrained('types')->onDelete('cascade');
            }
            if (!Schema::hasColumn('pokemons', 'secondary_type_id')) {
                $table->foreignId('secondary_type_id')->nullable()->constrained('types')->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pokemons', function (Blueprint $table) {
            // Get foreign key constraints from the database
            $foreignKeys = DB::select("
                SELECT CONSTRAINT_NAME 
                FROM information_schema.KEY_COLUMN_USAGE 
                WHERE TABLE_NAME = 'pokemons' 
                AND COLUMN_NAME IN ('primary_type_id', 'secondary_type_id')
            ");

            foreach ($foreignKeys as $foreignKey) {
                $table->dropForeign($foreignKey->CONSTRAINT_NAME);
            }

            if (Schema::hasColumn('pokemons', 'primary_type_id')) {
                $table->dropColumn('primary_type_id');
            }
            if (Schema::hasColumn('pokemons', 'secondary_type_id')) {
                $table->dropColumn('secondary_type_id');
            }
        
        });
    }
};


