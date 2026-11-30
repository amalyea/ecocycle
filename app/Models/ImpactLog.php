<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImpactLog extends Model
{
    protected $fillable = ['item_id','liter_air','kg_co2'];

    public function item() { return $this->belongsTo(Item::class); }
}
