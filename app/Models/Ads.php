<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ads extends Model
{
    use HasFactory;

    // Default Values for form
    protected $attributes = [
        'text' => '',
    ];

    // Fillable
    protected $fillable = [
        'text',
    ];

    public function adsEvents(): HasMany
    {
        return $this->hasMany(AdsEvents::class);
    }
}
