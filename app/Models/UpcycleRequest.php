<?php

namespace App\Models;

use App\Support\StorageUrl;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UpcycleRequest extends Model
{
    use HasFactory;

    // Status flow: pending_review (admin) -> pending (waiting for a craftsman)
    //              -> accepted -> in_progress -> completed   (or cancelled)
    public const STATUS_LABELS = [
        'pending_review' => 'Waiting for admin review',
        'pending'        => 'Waiting for a craftsman',
        'accepted'       => 'Accepted by a craftsman',
        'in_progress'    => 'Being upcycled',
        'completed'      => 'Completed',
        'cancelled'      => 'Cancelled',
    ];

    protected $fillable = [
        'item_id',
        'craftsman_id',
        'status',
        'notes',
        'product_name',
        'product_photo_url',
        'completed_at',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function craftsman()
    {
        return $this->belongsTo(Craftsman::class);
    }

    protected function productPhotoUrl(): Attribute
    {
        return Attribute::get(fn (?string $value) => StorageUrl::resolve($value));
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }
}