<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Type extends Model
{
    protected $fillable = ['name'];
    public $timestamps = false;

    // Pokémon with this type as the first type
    public function pokemonsAsFirstType(): BelongsToMany
    {
        return $this->belongsToMany(Pokemon::class, 'poke_type', 'first_type_id', 'pokemon_id');
    }

    // Pokémon with this type as the second type
    public function pokemonsAsSecondType(): BelongsToMany
    {
        return $this->belongsToMany(Pokemon::class, 'poke_type', 'second_type_id', 'pokemon_id');
    }
}
