<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $table = 'drivers';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_hp',
        'plat_kendaraan',
        'jenis_kendaraan',
    ];

    protected $hidden = [
        'password',
    ];
    
    public function orders()
    {
        return $this->hasMany(Order::class, 'driver_id');
    }
}