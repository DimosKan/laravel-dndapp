<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Time extends Model
{
    protected $table = 'times';
    protected $fillable = ['year', 'month', 'day', 'hour', 'minute', 'second'];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }
}