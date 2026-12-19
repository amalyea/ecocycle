<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Craftsman extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'workshop_name',
        'specialty',
        'accepted_materials',
        'city',
        'phone',
    ];

    protected $casts = [
        'accepted_materials' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function upcycleRequests()
    {
        return $this->hasMany(UpcycleRequest::class);
    }

    // Does this craftsman work with the given material key? No list = accepts everything.
    public function accepts(?string $material): bool
    {
        $materials = $this->accepted_materials ?? [];

        return $materials === [] || in_array($material, $materials, true);
    }

    // Labels for the UI, e.g. ['Cotton', 'Denim']
    public function getAcceptedMaterialLabelsAttribute(): array
    {
        return collect($this->accepted_materials ?? [])
            ->map(fn ($key) => config("ecocycle.materials.$key", ucfirst($key)))
            ->all();
    }
}