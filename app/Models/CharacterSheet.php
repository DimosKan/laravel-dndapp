<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CharacterSheet extends Model
{
    use HasFactory;

    protected $fillable = [
        "campaignId",
        "userId",
        "Title",
        "username",
        "jsondirectory",
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'campaignId');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userId');
    }


}
