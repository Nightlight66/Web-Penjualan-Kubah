<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class card extends Model
{
    protected $fillable = [
        'nama',
        'harga',
        'gambar',
        'deskripsi',
    ];
    
    protected $table='cards';
}
