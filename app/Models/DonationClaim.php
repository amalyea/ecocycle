<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonationClaim extends Model
{
    protected $fillable = ['item_id', 'phone', 'city', 'method', 'notes', 'status', 'completed_at'];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
        ];
    }

    public function item() { return $this->belongsTo(Item::class); }
}