<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = [
        'img',
        'name',
        'description',
        'price',
    ];
}
//Mass Assigment zorgen dat we merdere velden kunnen invullen db via gamecontroller
