<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('poke_type', function (Blueprint $table) {

            $table->foreignId('pokemon_id')->constrained('pokemons')->onDelete('cascade');
            $table->foreignId('first_type_id')->constrained('types')->onDelete('cascade');
            $table->foreignId('second_type_id')->nullable()->constrained('types')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poke_type');
    }
};

