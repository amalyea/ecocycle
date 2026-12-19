<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// One row per admin decision on an item flagged by the AI (Stage 7: auditable).
class AiReviewLog extends Model
{
    protected $fillable = ['item_id', 'prediksi_ai', 'confidence', 'keputusan_admin', 'alasan'];

    protected $casts = [
        'confidence' => 'decimal:2',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
