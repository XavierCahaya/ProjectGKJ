<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataJemaat extends Model
{
    use HasFactory;

    protected $table = 'data_jemaat';

    protected $fillable = [
        'nomor_induk',
        'nama_kepala_keluarga',
        'nama',
        'tanggal_lahir',
        'warga_blok',
        'alamat',
        'ayah',
        'ibu',
        'status',
        'suami',
        'istri',
        'jenis_kelamin',
        'tanggal_baptis_anak',
        'tanggal_baptis_sidi',
        'tanggal_baptis_dewasa',
        'tempat_baptis_anak',
        'tempat_baptis_sidi',
        'tempat_baptis_dewasa',
        'anak_dibaptis_oleh',
        'sidi_dibaptis_oleh',
        'dewasa_dibaptis_oleh',
        'tanggal_pemberkatan_nikah',
        'tempat_pemberkatan_nikah',
        'pemberkatan_oleh',
        'dari',
        'ke',
        'status_hidup',
        'nomor',
        'keterangan',
    ];
}
