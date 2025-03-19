<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'description',
        'discount_type',
        'discount_value',
        'starts_at',
        'expires_at',
        'active',
        'usage_limit',
        'times_used',
    ];

    public function conditions()
    {
        return $this->hasMany(PromotionCondition::class);
    }

    public function usages()
    {
        return $this->hasMany(PromotionUsage::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_promotions');
    }
}
