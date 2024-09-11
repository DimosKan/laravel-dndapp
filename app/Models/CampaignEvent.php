<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Campaign;

class CampaignEvent extends Model
{
    use HasFactory;

    protected $table = 'campaignEvents';
    protected $fillable = ['EventDescription','campaignId','IsHidden'];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'campaignId', 'id'); 
    }

    
}
