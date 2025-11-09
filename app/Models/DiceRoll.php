<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiceRoll extends Model
{
    use HasFactory;

    protected $table = 'dice_rolls';

    protected $fillable = [
        'campaignId',
        'userId',
        'username',
        'dicetype',
        'dicenum',
        'result'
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
