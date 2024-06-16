<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Time extends Model
{
    protected $table = 'times';
    protected $fillable = ['sessionid','year', 'month', 'day', 'hour', 'minute', 'second'];

    public function time()
    {
        return $this->hasOne(Time::class, 'campaign_id', 'id');
    }
}