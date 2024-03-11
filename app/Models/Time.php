<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Time extends Model
{
    protected $table = 'times';
    protected $fillable = ['year', 'month', 'day', 'hour', 'minute', 'second'];
}