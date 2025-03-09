<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Ability extends Model
{
    public $timestamps = false;
    protected $fillable = ['name', 'description'];

    public function pokemons(): BelongsToMany
    {
        return $this->belongsToMany(Pokemon::class, 'poke_ability');
    }

    public function userPokemons()
    {
        return $this->hasMany(UserPokemon::class);
    }
    
}
