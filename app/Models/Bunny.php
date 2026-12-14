<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bunny extends Model
{
    protected $fillable = [
        'name',
        'color',
        'age',
    ];
}
