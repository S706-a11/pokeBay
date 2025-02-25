<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpecialPokemon extends Model
{
    use HasFactory;
    protected $table = 'special_pokemons'; // Explicitly set correct table name

    protected $fillable = ['pokemon_id', 'is_legendary', 'is_mythical', 'has_gigantamax', 'has_mega_evolution'];

    public $timestamps = false; // Remove timestamps if not needed

    public function pokemon()
    {
        return $this->belongsTo(Pokemon::class);
    }
}

