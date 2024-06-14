<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    use HasFactory;
    protected $table = 'campaigns';
    protected $fillable = [
        'CampaignName',
        'CampaignOwner',
        'owner_id'
    ];

    public function time()
{
    return $this->hasOne(Time::class);
}

public function users()
{
    return $this->belongsToMany(User::class, 'userCampaign');
}

public function invitations()
{
    return $this->hasMany(Invitation::class, 'campaignId');
}


}
