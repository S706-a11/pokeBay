<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        // Rename columns
        Schema::table('special_pokemons', function (Blueprint $table) {
            $table->id()->first();
            $table->renameColumn('has_gigantamax', 'is_gigantamax');
            $table->renameColumn('has_mega_evolution', 'is_mega');
        });
    }

    public function down()
    {
        // Revert the column names
        Schema::table('special_pokemons', function (Blueprint $table) {
            $table->dropColumn('id');
            $table->renameColumn('is_gigantamax', 'has_gigantamax');
            $table->renameColumn('is_mega', 'has_mega_evolution');
        });
    }
};