<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataKematian extends Model
{
    use HasFactory;

    protected $table = 'data_kematian';

    protected $fillable = [
        'jemaat_id',
        'tanggal_meninggal',
        'alasan_kematian',
    ];

    public function jemaat()
    {
        return $this->belongsTo(DataJemaat::class, 'jemaat_id');
    }
}
