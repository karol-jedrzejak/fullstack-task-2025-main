<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class AdsEvents extends Model
{
    use HasFactory;

    // Default Values for form
    protected $attributes = [
        'ads_id' => '',
        'event_type' => 'click',
    ];

    // Fillable
    protected $fillable = [
        'ads_id',
        'event_type',
    ];

    public function ads(): BelongsTo
    {
        return $this->belongsTo(Ads::class);
    }
}
