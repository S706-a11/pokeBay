<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PokeType extends Model
{
    use HasFactory;

    protected $table = 'poke_type'; // Specify the table name if it doesn't follow Laravel's naming conventions

    protected $fillable = [
        'pokemon_id',      // Foreign key referencing the Pokémon
        'first_type_id',   // The first type
        'second_type_id',  // The second type (if applicable)
    ];

    // Define relationships

    public function pokemon()
    {
        return $this->belongsTo(Pokemon::class, 'pokemon_id');
    }

    public function firstType()
    {
        return $this->belongsTo(Type::class, 'first_type_id');
    }

    public function secondType()
    {
        return $this->belongsTo(Type::class, 'second_type_id');
    }
}
