<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Initiatechars extends Model
{
    protected $table = 'Initiatechars';
    protected $fillable = ['sessionid','nickname','hp','initiateroll'];
}