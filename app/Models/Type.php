<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Type extends Model
{
   
    protected $fillable = ['name'];
    public $timestamps = false;

    // Define the inverse relationship to PokeType
    public function pokeTypesAsFirst()
    {
        return $this->hasMany(PokeType::class, 'first_type_id');
    }

    public function pokeTypesAsSecond()
    {
        return $this->hasMany(PokeType::class, 'second_type_id');
    }
}
