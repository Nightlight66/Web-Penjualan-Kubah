<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class transaksi extends Model
{
    protected $fillable = ['nama','alamat','jmlh_ps','total_pm'];
    
    protected $table='transaksi';
}
