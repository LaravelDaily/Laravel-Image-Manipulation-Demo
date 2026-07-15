<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotoIntervention extends Model
{
    protected $fillable = [
        'original_path',
        'thumbnail_path',
    ];
}
