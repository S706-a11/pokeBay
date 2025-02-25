<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('special_pokemons', function (Blueprint $table) {
            $table->foreignId('pokemon_id')->constrained('pokemons')->onDelete('cascade');
            $table->boolean('is_legendary')->default(false);
            $table->boolean('is_mythical')->default(false);
            $table->boolean('has_gigantamax')->default(false);
            $table->boolean('has_mega_evolution')->default(false);
        });
    }

    public function down()
    {
        Schema::dropIfExists('special_pokemons');
    }
};

