<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Operator extends Model
{
    protected $table = 'operators';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_hp',
        'shift_kerja',
    ];

    protected $hidden = [
        'password',
    ];

    public function orders()
{
    return $this->hasMany(Order::class, 'operator_id');
}
}