<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataInv extends Model
{
    use HasFactory;

    protected $table = 'data_inventaris';

    protected $fillable = [
        'nama_barang',
        'nomor_barang',
        'kepemilikan',
        'jumlah',  
    ];
}