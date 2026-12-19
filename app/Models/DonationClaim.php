<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonationClaim extends Model
{
    // Status flow: pending_review (admin) -> pending -> scheduled -> completed   (or cancelled)
    public const STATUS_LABELS = [
        'pending_review' => 'Waiting for admin review',
        'pending'        => 'Waiting for handover schedule',
        'scheduled'      => 'Handover scheduled',
        'completed'      => 'Completed',
        'cancelled'      => 'Cancelled',
    ];

    protected $fillable = ['item_id', 'phone', 'city', 'method', 'notes', 'status', 'completed_at'];

    protected $casts = [
        'completed_at' => 'datetime',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }
}