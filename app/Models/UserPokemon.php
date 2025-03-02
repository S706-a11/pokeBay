<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class UserPokemon extends Model
{
    protected $fillable = ['user_id', 'pokemon_id', 'ability_id', 'quantity'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pokemon()
    {
        return $this->belongsTo(Pokemon::class);
    }

    public function ability()
    {
        return $this->belongsTo(Ability::class);
    }
}
