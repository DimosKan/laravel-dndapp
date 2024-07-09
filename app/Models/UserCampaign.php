<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserCampaign extends Model
{
    protected $table = 'usercampaigns';
    protected $fillable = [
        'userId',
        'campaignId',
        'last_active',
        'isMod'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userId');
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'campaignId');
    }
}