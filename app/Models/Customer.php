<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customers';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_hp',
        'jenis_kelamin',
    ];

    protected $hidden = [
        'password',
    ];
    
    public function orders()
    {
        return $this->hasMany(Order::class, 'customer_id');
    }
}
