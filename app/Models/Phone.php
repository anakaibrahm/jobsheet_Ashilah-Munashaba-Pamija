<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Phone extends Model
{
    protected $table = 'phones';
    
    protected $fillable = [
        'nama',
        'harga',
        'cpu',
        'ram',
        'rom',
        'baterai',
        'stok',
        'os',
        'tahun',
        'deskripsi',
        ];
        
        public function orders()
        {
            return $this->hasMany(Order::class, 'phone_id');
        }
}
