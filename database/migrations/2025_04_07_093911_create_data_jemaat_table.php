<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('data_jemaat', function (Blueprint $table) {
            $table->id();
            $table->integer('nomor_induk'); 
            $table->string('nama_kepala_keluarga', 35);
            $table->string('nama', 35);
            $table->date('tanggal_lahir');
            $table->string('warga_blok', 1);
            $table->string('alamat', 100);
            $table->string('ayah', 35)->nullable();
            $table->string('ibu', 35)->nullable();
            $table->string('status', 15);
            $table->string('suami', 35)->nullable();
            $table->string('istri', 35)->nullable();
            $table->string('jenis_kelamin', 20);
            $table->date('tanggal_baptis_anak')->nullable();
            $table->date('tanggal_baptis_sidi')->nullable();
            $table->date('tanggal_baptis_dewasa')->nullable();
            $table->string('tempat_baptis_anak', 35)->nullable();
            $table->string('tempat_baptis_sidi', 35)->nullable();
            $table->string('tempat_baptis_dewasa', 35)->nullable();
            $table->string('anak_dibaptis_oleh', 35)->nullable();
            $table->string('sidi_dibaptis_oleh', 35)->nullable();
            $table->string('dewasa_dibaptis_oleh', 35)->nullable();
            $table->date('tanggal_pemberkatan_nikah')->nullable();
            $table->string('tempat_pemberkatan_nikah', 35)->nullable();
            $table->string('pemberkatan_oleh', 35)->nullable();
            $table->string('dari', 35)->nullable();
            $table->string('ke', 35)->nullable();
            $table->string('status_hidup', 10);
            $table->string('nomor', 15)->nullable();
            $table->string('keterangan', 200)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_jemaat');
    }
};
