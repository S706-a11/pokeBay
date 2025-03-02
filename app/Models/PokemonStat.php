<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PokemonStat extends Model
{
    use HasFactory;

    // Define the table name if different from the default
    protected $table = 'pokemon_stats';
    public $timestamps = false;

    // Define the fillable attributes
    protected $fillable = [
        'pokemon_id',
        'hp',
        'attack',
        'defense',
        'special_attack',
        'special_defense',
        'speed',
    ];

    // Define the relationship with the Pokemon model
    public function pokemon()
    {
        return $this->belongsTo(Pokemon::class);
    }
    public function stats()
    {
        return $this->hasOne(PokemonStat::class, 'pokemon_id');
    }

}
