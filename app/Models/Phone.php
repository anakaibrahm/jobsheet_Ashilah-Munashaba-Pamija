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
}
