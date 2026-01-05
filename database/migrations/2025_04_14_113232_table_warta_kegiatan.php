<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('warta_kegiatan', function (Blueprint $table) {
        $table->id();
        $table->string('nama_kegiatan', 30);
        $table->string('blok', 12);
        $table->string('tempat', 30);
        $table->string('alamat', 100);
        $table->date('tanggal');
        $table->time('jam');
        $table->string('keterangan', 200)->nullable();
        $table->timestamps();
    });
}




    // public function down(): void
    // {
    //     Schema::dropIfExists('kunjungan');
    // }
};
