<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['user_id','category','material','weight_kg','photo_url','ai_prediction','ai_confidence','status'];

    public function user() { return $this->belongsTo(User::class); }
    public function impactLog() { return $this->hasOne(ImpactLog::class); }
        public function donationClaim() { return $this->hasOne(DonationClaim::class); }
}
