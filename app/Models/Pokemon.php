<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pokemon extends Model
{
    protected $table = 'pokemons';
    public $timestamps = false;
    protected $fillable = ['name', 'weight', 'height', 'image', 'price', 'quantity_available', 'local_sprite',];

    // Fetch types from the pivot table
    // Relationship to fetch the first type
    // Define relationship with PokeType
    public function pokeType()
    {
        return $this->hasOne(PokeType::class, 'pokemon_id');
    }

    // To access first and second types through PokeType
    public function firstType()
    {
        return $this->hasOneThrough(Type::class, PokeType::class, 'pokemon_id', 'id', 'id', 'first_type_id');
    }

    public function secondType()
    {
        return $this->hasOneThrough(Type::class, PokeType::class, 'pokemon_id', 'id', 'id', 'second_type_id');
    }


    // Relationship for abilities
    public function abilities()
    {
        return $this->belongsToMany(Ability::class, 'poke_ability');
    }
    // In Pokemon.php (Pokemon Model)
    public function stats()
    {
        return $this->hasOne(PokemonStat::class, 'pokemon_id');
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function users()
    {
        return $this->hasMany(UserPokemon::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function specialPokemon(): HasOne
    {
        return $this->hasOne(SpecialPokemon::class, 'pokemon_id');
    }
}