<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WartaTerkini extends Model
{
    use HasFactory;

    protected $table = 'warta_terkini';

    protected $fillable = [
        'nama_terkini',
        'nama',
        'blok',
        'tempat',
        'alamat',
        'tanggal',
        'jam',
        'keterangan'
    ];
}

