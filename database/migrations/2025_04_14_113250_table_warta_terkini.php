<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('warta_terkini', function (Blueprint $table) {
        $table->id();
        $table->string('nama_terkini', 30);
        $table->string('nama', 30)->nullable();
        $table->string('blok', 12)->nullable();
        $table->string('tempat', 30)->nullable();
        $table->string('alamat', 100)->nullable();
        $table->date('tanggal')->nullable();
        $table->time('jam')->nullable();
        $table->string('keterangan', 200);
        $table->timestamps();
        });
    }



    // public function down(): void
    // {
    //     Schema::dropIfExists('kunjungan');
    // }
};
