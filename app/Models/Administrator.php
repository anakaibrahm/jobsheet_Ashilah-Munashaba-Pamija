<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Administrator extends Model
{
    protected $table = 'administrators';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_hp',
    ];

    protected $hidden = [
        'password',
    ];
}