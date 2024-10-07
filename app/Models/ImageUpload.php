<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImageUpload extends Model
{
    use HasFactory;

    protected $fillable = ['campaignId', 'image', 'alias', 'storagelocation'];


    public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'campaignId', 'id'); 
    }
}
