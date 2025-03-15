<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = ['cart_id', 'pokemon_id', 'quantity', 'ability_id',];

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function pokemon()
    {
        return $this->belongsTo(Pokemon::class, 'pokemon_id');
    }
    public function ability()
    {
        return $this->belongsTo(Ability::class, 'ability_id');
    }
  
}
