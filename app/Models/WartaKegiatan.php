<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WartaKegiatan extends Model
{
    use HasFactory;

    protected $table = 'warta_kegiatan';

    protected $fillable = [
        'nama_kegiatan',
        'blok',
        'tempat',
        'alamat',
        'tanggal',
        'jam',
        'keterangan'
    ];
}