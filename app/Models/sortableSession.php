<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sortableSession extends Model
{
    use HasFactory;

    protected $table = 'sortableSession';
    protected $fillable = [
        'sessionid',
        'sortablestring'
    ];
}
