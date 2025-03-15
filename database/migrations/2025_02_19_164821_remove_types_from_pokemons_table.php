<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pokemons', function (Blueprint $table) {
            // Check and drop foreign keys before dropping columns
            if (DB::getSchemaBuilder()->hasColumn('pokemons', 'primary_type_id')) {
                $table->dropForeign(['primary_type_id']);
                $table->dropColumn('primary_type_id');
            }

            if (DB::getSchemaBuilder()->hasColumn('pokemons', 'secondary_type_id')) {
                $table->dropForeign(['secondary_type_id']);
                $table->dropColumn('secondary_type_id');
            }
        });
        
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });
        
    }

    public function down(): void
    {
        Schema::table('pokemons', function (Blueprint $table) {
            $table->foreignId('primary_type_id')->nullable()->constrained('types')->onDelete('cascade');
            $table->foreignId('secondary_type_id')->nullable()->constrained('types')->onDelete('cascade');
        });
    }
};



