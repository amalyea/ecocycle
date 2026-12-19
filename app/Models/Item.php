<?php

namespace App\Models;

use App\Support\StorageUrl;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'category',
        'material',
        'weight_kg',
        'photo_url',
        'ai_prediction',
        'ai_confidence',
        'status',
    ];

    protected $casts = [
        'weight_kg'     => 'decimal:2',
        'ai_confidence' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function impactLog()
    {
        return $this->hasOne(ImpactLog::class);
    }

    public function upcycleRequest()
    {
        return $this->hasOne(UpcycleRequest::class);
    }

    public function donationClaim()
    {
        return $this->hasOne(DonationClaim::class);
    }

    public function aiReviewLogs()
    {
        return $this->hasMany(AiReviewLog::class);
    }

    // Photo URL that works on any local address/port (see App\Support\StorageUrl)
    protected function photoUrl(): Attribute
    {
        return Attribute::get(fn (?string $value) => StorageUrl::resolve($value));
    }

    // Labels for the UI, taken from config/ecocycle.php
    public function getCategoryLabelAttribute(): string
    {
        return config("ecocycle.categories.{$this->category}") ?? ucfirst((string) $this->category);
    }

    public function getMaterialLabelAttribute(): ?string
    {
        if (! $this->material) {
            return null;
        }

        return config("ecocycle.materials.{$this->material}") ?? ucfirst($this->material);
    }

        /**
     * Progress of this item for the tracking list.
     * Returns ['steps' => [[label, done], ...], 'done' => int, 'total' => int, 'label' => current status text, 'completed' => bool]
     * Needs the donationClaim, upcycleRequest and impactLog relations (eager load them for lists).
     */
    public function progress(): array
    {
        $claim = $this->donationClaim;
        $upcycle = $this->upcycleRequest;
        $completed = $this->impactLog !== null;
        $in = fn (?string $status, array $statuses) => in_array($status, $statuses, true);

        if ($this->status === 'donation') {
            $steps = [
                ['Uploaded', true],
                ['Handover scheduled', $in($claim?->status, ['scheduled', 'completed']) || $completed],
                ['Donation received', $completed],
            ];
            $label = $completed ? 'Donation received' : ($claim?->status_label ?? 'Waiting for handover schedule');
        } elseif ($this->status === 'upcycle') {
            $steps = [
                ['Uploaded', true],
                ['Accepted by a craftsman', $in($upcycle?->status, ['accepted', 'in_progress', 'completed'])],
                ['Being upcycled', $in($upcycle?->status, ['in_progress', 'completed'])],
                ['New product finished', $upcycle?->status === 'completed'],
            ];
            $label = $upcycle?->status === 'completed'
                ? 'Became '.($upcycle->product_name ?: 'a new product')
                : ($upcycle?->status_label ?? 'Waiting for a craftsman');
        } else {
            $steps = [
                ['Uploaded', true],
                ['Admin checks the photo', false],
            ];
            $label = 'Waiting for admin review';
        }

        return [
            'steps'     => $steps,
            'done'      => count(array_filter($steps, fn ($step) => $step[1])),
            'total'     => count($steps),
            'label'     => $label,
            'completed' => $completed,
        ];
    }
}