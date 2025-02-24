<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Pokemon extends Model
{
    protected $table = 'pokemons';
    public $timestamps = false;
    protected $fillable = ['name', 'weight', 'height', 'image'];

    // Fetch types from the pivot table
    // Relationship to fetch the first type
    public function firstType()
    {
        return $this->belongsTo(Type::class, 'first_type_id');
    }

    public function secondType()
    {
        return $this->belongsTo(Type::class, 'second_type_id');
    }




    // Relationship for abilities
    public function abilities()
    {
        return $this->belongsToMany(Ability::class, 'poke_ability');
    }
}