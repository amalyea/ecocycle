<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImpactLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'item_id',
        'pathway',
        'water_saved',
        'co2_reduced',
    ];

    protected $casts = [
        'water_saved' => 'decimal:2',
        'co2_reduced' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}